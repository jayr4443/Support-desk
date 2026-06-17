<?php

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

require '../vendor/autoload.php';
require '../service/dbcon.php';

// Clean output buffer
if (ob_get_length()) ob_end_clean();
ob_start();

// Handle headers
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

function formatDateTime($value, $timeOnly = false)
{
    if (empty($value) || $value == '0000-00-00 00:00:00') return '';
    $timestamp = strtotime($value);
    if (!$timestamp) return $value;

    if ($timeOnly) {
        return date('h:i A', $timestamp);
    }

    return date('Y-m-d h:i A', $timestamp);
}

function formatTime($value)
{
    if (empty($value)) return '';
    // If it's already in time format (HH:MM:SS or HH:MM)
    if (preg_match('/^\d{1,2}:\d{2}(:\d{2})?$/', $value)) {
        $parts = explode(':', $value);
        $hours = (int)$parts[0];
        $minutes = (int)$parts[1];
        $period = $hours >= 12 ? 'PM' : 'AM';
        $hours = $hours % 12;
        if ($hours == 0) $hours = 12;
        return sprintf('%02d:%02d %s', $hours, $minutes, $period);
    }
    // If it's a timestamp or datetime
    $timestamp = strtotime($value);
    if ($timestamp) {
        return date('h:i A', $timestamp);
    }
    return $value;
}

// Decode incoming JSON
$data = json_decode($_POST['dashboardData'] ?? '{}', true);
$data = array_merge([
    'stats'    => [],
    'priority' => [],
    'charts'   => [],
    'tickets'  => [],
], $data);

// ✅ FIXED: Fetch detailed tickets with proper column names
if (empty($data['tickets'])) {
    $sql = "
    SELECT 
        vt.ticket_id,
        vt.ticket_no,
        CONCAT(u.firstname, ' ', u.lastname) AS fullname,
        u.empid,
        u.department,
        vt.support_category,
        vt.content,
        vt.additional_information,
        vt.current_status,
        vt.priority,
        vt.date_created,
        vt.last_status_change,
        vt.sla_start,
        vt.sla_due,
        vt.sla_met,
        vt.sla_status_text,
        vt.date_inprogress,
        vt.date_pending,
        vt.pending_remarks,
        vt.date_resolved,
        vt.resolved_remarks,
        vt.action_notes,
        vt.action_by,
        vt.attachment,
        vt.overdue_time,
        vt.escalated_to_fullname
    FROM vw_transaction vt
    LEFT JOIN vw_employee u ON vt.empid = u.empid
    ORDER BY vt.ticket_id, vt.date_created ASC
    ";

    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data['tickets'][] = $row;
        }
    }
}

$fromDate = $data['fromDate'] ?? 'All';
$toDate = $data['toDate'] ?? 'All';

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Dashboard Report');

// === Common Styles ===
$headerStyle = [
    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
    'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => '1E3A8A']],
];
$subHeaderStyle = [
    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
    'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
    'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => '2563EB']],
];
$borderStyle = [
    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
];

// ======================================================
// HEADER SECTION
// ======================================================
$sheet->mergeCells('A1:H1');
$sheet->setCellValue('A1', 'IT Ticketing - Dashboard Report');
$sheet->getStyle('A1')->applyFromArray($headerStyle);
$sheet->getStyle('A1')->getFont()->setSize(18);

$sheet->setCellValue('A3', 'Generated At:');
$sheet->setCellValue('B3', date('Y-m-d H:i:s'));
$sheet->setCellValue('A4', 'Filter From:');
$sheet->setCellValue('B4', $fromDate);
$sheet->setCellValue('A5', 'Filter To:');
$sheet->setCellValue('B5', $toDate);

$row = 7;

// ======================================================
// STATS SUMMARY
// ======================================================
$sheet->setCellValue("A{$row}", "📊 Stats Summary");
$sheet->getStyle("A{$row}")->applyFromArray($subHeaderStyle);

$row++;
$sheet->setCellValue("A{$row}", "Metric");
$sheet->setCellValue("B{$row}", "Value");
$sheet->getStyle("A{$row}:B{$row}")->applyFromArray([
    'font' => ['bold' => true],
    'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => '93C5FD']],
]);
$sheet->getStyle("A{$row}:B{$row}")->applyFromArray($borderStyle);

$row++;
foreach ($data['stats'] as $metric => $value) {
    $sheet->setCellValue("A{$row}", $metric);
    $sheet->setCellValue("B{$row}", $value);
    $row++;
}
$sheet->getStyle("A8:B" . ($row - 1))->applyFromArray($borderStyle);
$row++;

// ======================================================
// PRIORITY SUMMARY
// ======================================================
$sheet->setCellValue("A{$row}", "🚦 Priority Summary");
$sheet->getStyle("A{$row}")->applyFromArray($subHeaderStyle);

$row++;
$sheet->setCellValue("A{$row}", "Priority");
$sheet->setCellValue("B{$row}", "Count");
$sheet->getStyle("A{$row}:B{$row}")->applyFromArray([
    'font' => ['bold' => true],
    'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => 'F87171']],
]);
$row++;

foreach ($data['priority'] as $priority => $count) {
    $sheet->setCellValue("A{$row}", ucfirst($priority));
    $sheet->setCellValue("B{$row}", $count);
    $row++;
}
$sheet->getStyle("A" . ($row - count($data['priority'])) . ":B" . ($row - 1))
    ->applyFromArray($borderStyle);
$row++;

// ======================================================
// CHART DATA
// ======================================================
foreach ($data['charts'] as $title => $chart) {
    if (empty($chart['labels']) || empty($chart['datasets'])) continue;

    $sheet->setCellValue("A{$row}", "📈 " . $title);
    $sheet->getStyle("A{$row}")->applyFromArray($subHeaderStyle);
    $row++;

    $sheet->setCellValue("A{$row}", "Label");
    $col = 'B';
    foreach ($chart['datasets'] as $ds) {
        $sheet->setCellValue("{$col}{$row}", $ds['label']);
        $col++;
    }

    $sheet->getStyle("A{$row}:" . chr(ord('A') + count($chart['datasets'])) . "{$row}")
        ->applyFromArray([
            'font' => ['bold' => true],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => 'A7F3D0']],
        ]);

    $row++;
    foreach ($chart['labels'] as $i => $label) {
        $sheet->setCellValue("A{$row}", $label);
        $col = 'B';
        foreach ($chart['datasets'] as $ds) {
            $sheet->setCellValue("{$col}{$row}", $ds['data'][$i] ?? '');
            $col++;
        }
        $row++;
    }

    $sheet->getStyle("A" . ($row - count($chart['labels']) - 1) . ":" . chr(ord('A') + count($chart['datasets'])) . ($row - 1))
        ->applyFromArray($borderStyle);

    $row++;
}

// ======================================================
// DETAILED TICKETS
// ======================================================
$sheet->setCellValue("A{$row}", "🎫 Detailed Tickets");
$sheet->getStyle("A{$row}")->applyFromArray($subHeaderStyle);
$row++;

// ✅ FIXED: Accurate header array matching all columns
$headers = [
    'Ticket No',
    'Employee',
    'Employee ID',
    'Department',
    'Category',
    'Content',
    'Additional Info',
    'Status',
    'Priority',
    'Date Created',
    'Last Status Change',
    'SLA Start',
    'SLA Due',
    'SLA Met',
    'SLA Status',
    'Date In Progress',
    'Date Pending',
    'Pending Remarks',
    'Date Resolved',
    'Resolved Remarks',
    'Action Notes',
    'Action By',
    'Attachment',
    'Escalated To'
];

$sheet->fromArray([$headers], null, "A{$row}");
$sheet->getStyle("A{$row}:" . chr(ord('A') + count($headers) - 1) . "{$row}")
    ->applyFromArray([
        'font' => ['bold' => true],
        'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => 'E5E7EB']],
    ]);

$row++;

// ✅ FIXED: Accurate data array matching all header columns
foreach ($data['tickets'] as $t) {
    $sheet->fromArray([[
        $t['ticket_no'] ?? '',
        trim($t['fullname'] ?? '') !== '' ? $t['fullname'] : 'No Action',
        $t['empid'] ?? '',
        $t['department'] ?? '',
        $t['support_category'] ?? '',
        $t['content'] ?? '',
        $t['additional_information'] ?? '',
        $t['current_status'] ?? '',
        $t['priority'] ?? '',
        formatDateTime($t['date_created'] ?? ''),
        formatDateTime($t['last_status_change'] ?? ''),
        formatDateTime($t['sla_start'] ?? ''),
        formatDateTime($t['sla_due'] ?? ''),
        formatTime($t['sla_met'] ?? ''),
        $t['sla_status_text'] ?? '',
        formatDateTime($t['date_inprogress'] ?? ''),
        formatDateTime($t['date_pending'] ?? ''),
        $t['pending_remarks'] ?? '',
        formatDateTime($t['date_resolved'] ?? ''),
        $t['resolved_remarks'] ?? '',
        $t['action_notes'] ?? '',
        $t['action_by'] ?? '',
        $t['attachment'] ?? '',
        $t['escalated_to_fullname'] ?? ''
    ]], null, "A{$row}");

    $row++;
}

$lastCol = chr(ord('A') + count($headers) - 1);
$sheet->getStyle("A" . ($row - count($data['tickets']) - 1) . ":{$lastCol}" . ($row - 1))
    ->applyFromArray($borderStyle);

// Auto column size
foreach (range('A', $lastCol) as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// ======================================================
// OVERDUE TICKETS SHEET
// ======================================================
$overdueSheet = $spreadsheet->createSheet();
$overdueSheet->setTitle('Overdue Tickets');

$overdueRow = 1;

// === HEADER ===
$overdueSheet->mergeCells("A{$overdueRow}:H{$overdueRow}");
$overdueSheet->setCellValue("A{$overdueRow}", "IT Ticketing - Overdue Tickets Report");
$overdueSheet->getStyle("A{$overdueRow}")->applyFromArray($headerStyle);
$overdueSheet->getStyle("A{$overdueRow}")->getFont()->setSize(18);
$overdueRow++;

$overdueSheet->setCellValue("A{$overdueRow}", "Generated At:");
$overdueSheet->setCellValue("B{$overdueRow}", date('Y-m-d H:i:s'));
$overdueRow++;

$overdueSheet->setCellValue("A{$overdueRow}", "Filter From:");
$overdueSheet->setCellValue("B{$overdueRow}", $fromDate);
$overdueRow++;

$overdueSheet->setCellValue("A{$overdueRow}", "Filter To:");
$overdueSheet->setCellValue("B{$overdueRow}", $toDate);
$overdueRow += 2;

// ✅ FIXED: Accurate overdue headers
$overdueHeaders = [
    'Ticket No',
    'Employee',
    'Employee ID',
    'Department',
    'Category',
    'Content',
    'Additional Info',
    'Status',
    'Priority',
    'Date Created',
    'Last Status Change',
    'SLA Start',
    'SLA Due',
    'SLA Met',
    'SLA Status',
    'Action Notes',
    'Action By',
    'Attachment',
    'Overdue Time'
];

$overdueSheet->fromArray([$overdueHeaders], null, "A{$overdueRow}");
$overdueSheet->getStyle("A{$overdueRow}:" . chr(ord('A') + count($overdueHeaders) - 1) . "{$overdueRow}")
    ->applyFromArray([
        'font' => ['bold' => true],
        'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => 'FCA5A5']],
    ]);
$overdueRow++;

// === OVERDUE TICKETS DATA ===
$overdueTickets = array_filter($data['tickets'], function ($t) {
    return !empty($t['overdue_time']);
});

// ✅ FIXED: Accurate data matching overdue headers
foreach ($overdueTickets as $t) {
    $rowData = [
        $t['ticket_no'] ?? '',
        trim($t['fullname'] ?? '') !== '' ? $t['fullname'] : 'No Action',
        $t['empid'] ?? '',
        $t['department'] ?? '',
        $t['support_category'] ?? '',
        $t['content'] ?? '',
        $t['additional_information'] ?? '',
        $t['current_status'] ?? '',
        $t['priority'] ?? '',
        formatDateTime($t['date_created'] ?? ''),
        formatDateTime($t['last_status_change'] ?? ''),
        formatDateTime($t['sla_start'] ?? ''),
        formatDateTime($t['sla_due'] ?? ''),
        formatTime($t['sla_met'] ?? ''),
        $t['sla_status_text'] ?? '',
        $t['action_notes'] ?? '',
        $t['action_by'] ?? '',
        $t['attachment'] ?? '',
        $t['overdue_time'] ?? ''
    ];
    $overdueSheet->fromArray([$rowData], null, "A{$overdueRow}");
    $overdueRow++;
}

// === STYLES & AUTO-SIZE ===
$lastOverdueCol = chr(ord('A') + count($overdueHeaders) - 1);
$overdueSheet->getStyle("A6:{$lastOverdueCol}" . ($overdueRow - 1))
    ->applyFromArray($borderStyle);

foreach (range('A', $lastOverdueCol) as $col) {
    $overdueSheet->getColumnDimension($col)->setAutoSize(true);
}

// === TOTAL ROW ===
$overdueSheet->setCellValue("A{$overdueRow}", "Total Overdue Tickets:");
$overdueSheet->setCellValue("B{$overdueRow}", count($overdueTickets));
$overdueSheet->getStyle("A{$overdueRow}:B{$overdueRow}")->applyFromArray([
    'font' => ['bold' => true],
    'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => 'FCD34D']],
]);

// Freeze header
$overdueSheet->freezePane('A7');

// ======================================================
// RESOLVED TICKETS SHEET
// ======================================================
$resolvedSheet = $spreadsheet->createSheet();
$resolvedSheet->setTitle('Resolved Tickets');

$resolvedRow = 1;

// === HEADER ===
$resolvedSheet->mergeCells("A{$resolvedRow}:H{$resolvedRow}");
$resolvedSheet->setCellValue("A{$resolvedRow}", "IT Ticketing - Resolved Tickets Report");
$resolvedSheet->getStyle("A{$resolvedRow}")->applyFromArray($headerStyle);
$resolvedSheet->getStyle("A{$resolvedRow}")->getFont()->setSize(18);
$resolvedRow++;

$resolvedSheet->setCellValue("A{$resolvedRow}", "Generated At:");
$resolvedSheet->setCellValue("B{$resolvedRow}", date('Y-m-d H:i:s'));
$resolvedRow++;

$resolvedSheet->setCellValue("A{$resolvedRow}", "Filter From:");
$resolvedSheet->setCellValue("B{$resolvedRow}", $fromDate);
$resolvedRow++;

$resolvedSheet->setCellValue("A{$resolvedRow}", "Filter To:");
$resolvedSheet->setCellValue("B{$resolvedRow}", $toDate);
$resolvedRow += 2;

// ✅ FIXED: Accurate resolved headers
$resolvedHeaders = [
    'Ticket No',
    'Employee',
    'Employee ID',
    'Department',
    'Category',
    'Content',
    'Additional Info',
    'Status',
    'Priority',
    'Date Created',
    'Last Status Change',
    'SLA Start',
    'SLA Due',
    'SLA Met',
    'SLA Status',
    'Date Resolved',
    'Resolved Remarks',
    'Action Notes',
    'Action By',
    'Attachment'
];

$resolvedSheet->fromArray([$resolvedHeaders], null, "A{$resolvedRow}");
$resolvedSheet->getStyle("A{$resolvedRow}:" . chr(ord('A') + count($resolvedHeaders) - 1) . "{$resolvedRow}")
    ->applyFromArray([
        'font' => ['bold' => true],
        'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => 'A5F3FC']],
    ]);
$resolvedRow++;

// === RESOLVED TICKETS DATA ===
$resolvedTickets = array_filter($data['tickets'], function ($t) {
    return isset($t['current_status']) && strtolower($t['current_status']) === 'resolved';
});

// ✅ FIXED: Accurate data matching resolved headers
foreach ($resolvedTickets as $t) {
    $rowData = [
        $t['ticket_no'] ?? '',
        trim($t['fullname'] ?? '') !== '' ? $t['fullname'] : 'No Action',
        $t['empid'] ?? '',
        $t['department'] ?? '',
        $t['support_category'] ?? '',
        $t['content'] ?? '',
        $t['additional_information'] ?? '',
        $t['current_status'] ?? '',
        $t['priority'] ?? '',
        formatDateTime($t['date_created'] ?? ''),
        formatDateTime($t['last_status_change'] ?? ''),
        formatDateTime($t['sla_start'] ?? ''),
        formatDateTime($t['sla_due'] ?? ''),
        formatTime($t['sla_met'] ?? ''),
        $t['sla_status_text'] ?? '',
        formatDateTime($t['date_resolved'] ?? ''),
        $t['resolved_remarks'] ?? '',
        $t['action_notes'] ?? '',
        $t['action_by'] ?? '',
        $t['attachment'] ?? ''
    ];
    $resolvedSheet->fromArray([$rowData], null, "A{$resolvedRow}");
    $resolvedRow++;
}

// === STYLES & AUTO-SIZE ===
$lastResolvedCol = chr(ord('A') + count($resolvedHeaders) - 1);
$resolvedSheet->getStyle("A6:{$lastResolvedCol}" . ($resolvedRow - 1))
    ->applyFromArray($borderStyle);

foreach (range('A', $lastResolvedCol) as $col) {
    $resolvedSheet->getColumnDimension($col)->setAutoSize(true);
}

// === TOTAL ROW ===
$resolvedSheet->setCellValue("A{$resolvedRow}", "Total Resolved Tickets:");
$resolvedSheet->setCellValue("B{$resolvedRow}", count($resolvedTickets));
$resolvedSheet->getStyle("A{$resolvedRow}:B{$resolvedRow}")->applyFromArray([
    'font' => ['bold' => true],
    'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => 'A7F3D0']],
]);

// Freeze header
$resolvedSheet->freezePane('A7');

// ======================================================
// OUTPUT FILE
// ======================================================
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="dashboard_report_full.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;