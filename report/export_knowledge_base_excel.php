<?php

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

require '../vendor/autoload.php';
require '../service/dbcon.php';

// Clean output buffer
if (ob_get_length()) ob_end_clean();
ob_start();

// Handle headers
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

function fmtDate($v)
{
    if (empty($v) || $v == '0000-00-00 00:00:00') return '';
    $ts = strtotime($v);
    return $ts ? date('Y-m-d h:i A', $ts) : $v;
}

// Read filters from POST
$fromDate = $_POST['fromDate'] ?? '';
$toDate = $_POST['toDate'] ?? '';
$search = $_POST['search'] ?? '';
$statusFilter = $_POST['statusFilter'] ?? '';
$priorityFilter = $_POST['priorityFilter'] ?? '';
$empid = $_POST['empid'] ?? '';
$tier_level = $_POST['tier_level'] ?? '';
$tier_upper = strtoupper(trim((string)$tier_level));

$sql = "SELECT
    vt.ticket_id,
    vt.ticket_no,
    CONCAT_WS(' ', u.firstname, u.lastname) AS fullname,
    vt.empid,
    COALESCE(u.department, vt.department) AS department,
    vt.support_category,
    vt.content,
    vt.additional_information,
    vt.current_status,
    vt.priority,
    vt.date_created,
    vt.last_status_change,
    vt.escalated_at,
    vt.escalated_remarks,
    vt.attachment,
    vt.overdue_time,
    vt.sla_status_text
FROM vw_transaction vt
LEFT JOIN vw_employee u ON vt.empid = u.empid
WHERE 1=1";

// Access restrictions
if ($tier_upper === 'USER') {
    if ($empid) {
        $e = mysqli_real_escape_string($conn, $empid);
        $sql .= " AND vt.empid = '$e'";
    } else {
        $sql .= " AND 1=0";
    }
}

if ($tier_upper === 'TIER 1' || $tier_upper === 'TIER 2') {
    if ($empid) {
        $e = mysqli_real_escape_string($conn, $empid);
        $sql .= " AND vt.escalated_empid = '$e'";
    } else {
        $sql .= " AND 1=0";
    }
}

// Date filter
if ($fromDate && $toDate) {
    $f = mysqli_real_escape_string($conn, $fromDate);
    $t = mysqli_real_escape_string($conn, $toDate);
    $sql .= " AND vt.date_created BETWEEN '$f' AND '$t'";
}

// Search
if ($search) {
    $s = mysqli_real_escape_string($conn, $search);
    $sql .= " AND (vt.ticket_no LIKE '%$s%' OR vt.fullname LIKE '%$s%' OR vt.department LIKE '%$s%' OR vt.support_category LIKE '%$s%' OR vt.content LIKE '%$s%' OR vt.support_issue LIKE '%$s%' OR vt.current_status LIKE '%$s%' OR vt.priority LIKE '%$s%')";
}

// Status and Priority filters (exact, case-insensitive)
if ($statusFilter) {
    $st = mysqli_real_escape_string($conn, $statusFilter);
    $sql .= " AND UPPER(TRIM(vt.current_status)) = UPPER(TRIM('$st'))";
}

if ($priorityFilter) {
    $pr = mysqli_real_escape_string($conn, $priorityFilter);
    $sql .= " AND UPPER(TRIM(vt.priority)) = UPPER(TRIM('$pr'))";
}

$sql .= " ORDER BY vt.date_created DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    http_response_code(500);
    echo "Database error: " . mysqli_error($conn);
    exit;
}

$rows = [];
while ($r = mysqli_fetch_assoc($result)) {
    $rows[] = $r;
}

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Knowledge Base');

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

$sheet->mergeCells('A1:H1');
$sheet->setCellValue('A1', 'IT Ticketing - Knowledge Base Report');
$sheet->getStyle('A1')->applyFromArray($headerStyle);
$sheet->getStyle('A1')->getFont()->setSize(16);

$sheet->setCellValue('A3', 'Generated At:');
$sheet->setCellValue('B3', date('Y-m-d H:i:s'));
$sheet->setCellValue('A4', 'Filter From:');
$sheet->setCellValue('B4', $fromDate ?: 'All');
$sheet->setCellValue('A5', 'Filter To:');
$sheet->setCellValue('B5', $toDate ?: 'All');

$row = 7;

$sheet->setCellValue("A{$row}", "🎫 Knowledge Base Entries");
$sheet->getStyle("A{$row}")->applyFromArray($subHeaderStyle);
$row++;

$headers = [
    'Ticket No', 'Employee', 'Employee ID', 'Department', 'Category', 'Content', 'Additional Info', 'Status', 'Priority', 'Date Created', 'Last Status Change', 'Escalated At', 'Escalated Remarks', 'Attachment', 'Overdue Time', 'SLA Status'
];

$sheet->fromArray([$headers], null, "A{$row}");
$sheet->getStyle("A{$row}:" . chr(ord('A') + count($headers) - 1) . "{$row}")
    ->applyFromArray(['font' => ['bold' => true], 'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => 'E5E7EB']]]);
$row++;

foreach ($rows as $r) {
    $sheet->fromArray([[
        $r['ticket_no'] ?? '',
        $r['fullname'] ?? '',
        $r['empid'] ?? '',
        $r['department'] ?? '',
        $r['support_category'] ?? '',
        $r['content'] ?? '',
        $r['additional_information'] ?? '',
        $r['current_status'] ?? '',
        $r['priority'] ?? '',
        fmtDate($r['date_created'] ?? ''),
        fmtDate($r['last_status_change'] ?? ''),
        fmtDate($r['escalated_at'] ?? ''),
        $r['escalated_remarks'] ?? '',
        $r['attachment'] ?? '',
        $r['overdue_time'] ?? '',
        $r['sla_status_text'] ?? ''
    ]], null, "A{$row}");
    $row++;
}

$lastCol = chr(ord('A') + count($headers) - 1);
$sheet->getStyle("A7:{$lastCol}" . ($row - 1))->applyFromArray($borderStyle);

foreach (range('A', $lastCol) as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// ========== AUDIT LOG SHEET ==========
$auditSheet = $spreadsheet->createSheet();
$auditSheet->setTitle('Audit Log');

// Header
$auditSheet->mergeCells('A1:E1');
$auditSheet->setCellValue('A1', 'IT Ticketing - Audit Log');
$auditSheet->getStyle('A1')->applyFromArray($headerStyle);
$auditSheet->getStyle('A1')->getFont()->setSize(16);

$auditSheet->setCellValue('A3', 'Generated At:');
$auditSheet->setCellValue('B3', date('Y-m-d H:i:s'));

$auditRow = 5;

$auditSheet->setCellValue("A{$auditRow}", "📋 Audit Log Entries");
$auditSheet->getStyle("A{$auditRow}")->applyFromArray($subHeaderStyle);
$auditRow++;

$auditHeaders = ['Ticket No', 'Date', 'Action By', 'Action', 'Details'];
$auditSheet->fromArray([$auditHeaders], null, "A{$auditRow}");
$auditSheet->getStyle("A{$auditRow}:" . chr(ord('A') + count($auditHeaders) - 1) . "{$auditRow}")
    ->applyFromArray(['font' => ['bold' => true], 'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => 'E5E7EB']]]);
$auditRow++;

// Fetch audit logs for all tickets
$ticketIds = array_column($rows, 'ticket_id');
$auditLogs = [];

if (!empty($ticketIds)) {
    // Check if table exists
    $tableCheckResult = mysqli_query($conn, "SHOW TABLES LIKE 'tbl_action_logs'");
    
    if ($tableCheckResult && mysqli_num_rows($tableCheckResult) > 0) {
        // Get actual column names from the table
        $colResult = mysqli_query($conn, "SHOW COLUMNS FROM tbl_action_logs");
        $foundColumns = [];
        
        if ($colResult) {
            while ($col = mysqli_fetch_assoc($colResult)) {
                $foundColumns[] = $col['Field'];
            }
            mysqli_free_result($colResult);
        }
        
        // Find matching columns using priority order
        $ticketCol = null;
        foreach (['ticket_id', 'ticket_id_it', 'ticket_id_client'] as $candidate) {
            if (in_array($candidate, $foundColumns)) {
                $ticketCol = $candidate;
                break;
            }
        }
        
        $dateCol = null;
        foreach (['date_logged', 'created_at', 'logged_at', 'action_time', 'date_created', 'date_inprogress', 'date_pending', 'date_resolved'] as $candidate) {
            if (in_array($candidate, $foundColumns)) {
                $dateCol = $candidate;
                break;
            }
        }
        
        $actorCol = null;
        foreach (['action_by', 'changed_by', 'actor', 'employee_name', 'created_by'] as $candidate) {
            if (in_array($candidate, $foundColumns)) {
                $actorCol = $candidate;
                break;
            }
        }
        
        $actionCol = null;
        foreach (['action_type', 'action', 'event_type', 'activity'] as $candidate) {
            if (in_array($candidate, $foundColumns)) {
                $actionCol = $candidate;
                break;
            }
        }
        
        $detailCol = null;
        foreach (['action_notes', 'details', 'description', 'remarks', 'message'] as $candidate) {
            if (in_array($candidate, $foundColumns)) {
                $detailCol = $candidate;
                break;
            }
        }
        
        // Build query if columns found
        if ($ticketCol && $dateCol && $actorCol && $actionCol && $detailCol) {
            // Use IN clause with quoted ticket IDs (handling them as strings or whatever they are)
            $ticketIdList = implode(',', array_map(function($id) use ($conn) {
                return "'" . mysqli_real_escape_string($conn, $id) . "'";
            }, $ticketIds));
            
            $auditSql = "SELECT `{$ticketCol}` AS ticket_id, 
                                `{$dateCol}` AS logged_at,
                                COALESCE(`{$actorCol}`, 'System') AS actor,
                                COALESCE(`{$actionCol}`, 'Update') AS action,
                                COALESCE(`{$detailCol}`, '') AS details
                         FROM tbl_action_logs
                         WHERE `{$ticketCol}` IN ({$ticketIdList})
                         ORDER BY `{$dateCol}` DESC";
            
            $auditResult = mysqli_query($conn, $auditSql);
            
            if ($auditResult) {
                while ($auditRow_data = mysqli_fetch_assoc($auditResult)) {
                    $auditLogs[] = $auditRow_data;
                }
                mysqli_free_result($auditResult);
            }
        }
    }
}

// Map ticket_id to ticket_no for display
$ticketMap = [];
foreach ($rows as $r) {
    $ticketMap[$r['ticket_id']] = $r['ticket_no'];
}

// Add audit log data to sheet
foreach ($auditLogs as $log) {
    $ticketNo = $ticketMap[$log['ticket_id']] ?? 'N/A';
    $auditSheet->fromArray([[
        $ticketNo,
        fmtDate($log['logged_at'] ?? ''),
        $log['actor'] ?? 'System',
        $log['action'] ?? 'Update',
        $log['details'] ?? ''
    ]], null, "A{$auditRow}");
    $auditRow++;
}

// If no audit logs, show message
if (empty($auditLogs)) {
    $auditSheet->setCellValue("A{$auditRow}", "No audit log entries found.");
    $auditRow++;
}

$auditLastCol = chr(ord('A') + count($auditHeaders) - 1);
$auditSheet->getStyle("A5:{$auditLastCol}" . ($auditRow - 1))->applyFromArray($borderStyle);

foreach (range('A', $auditLastCol) as $col) {
    $auditSheet->getColumnDimension($col)->setAutoSize(true);
}

// Output
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="knowledge_base_report.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;

?>
