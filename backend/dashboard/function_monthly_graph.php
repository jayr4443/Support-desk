<?php
include '../../service/action_handle.php';

function getMonthlySupport($conn)
{
    $fromDate = $_POST['fromDate'] ?? null;
    $toDate   = $_POST['toDate'] ?? null;

    $where = "";
    if ($fromDate && $toDate) {
        $where = "WHERE DATE(date_created) BETWEEN '$fromDate' AND '$toDate'";
    }

    // Prepare full months array (Jan to Dec)
    $allMonths = [
        'Jan' => 0,
        'Feb' => 0,
        'Mar' => 0,
        'Apr' => 0,
        'May' => 0,
        'Jun' => 0,
        'Jul' => 0,
        'Aug' => 0,
        'Sep' => 0,
        'Oct' => 0,
        'Nov' => 0,
        'Dec' => 0
    ];

    // Prepare empty data for each status
    $resolvedData   = $allMonths;
    $inProgressData = $allMonths;
    $pendingData    = $allMonths;
    $openData       = $allMonths;

    // Fetch actual data from DB
    $sql = "
        SELECT 
            DATE_FORMAT(date_created, '%b') AS month,
            SUM(CASE WHEN current_status = 'Resolved' THEN 1 ELSE 0 END) AS Resolved,
            SUM(CASE WHEN current_status = 'In Progress' THEN 1 ELSE 0 END) AS InProgress,
            SUM(CASE WHEN current_status = 'Pending' THEN 1 ELSE 0 END) AS Pending,
            SUM(CASE WHEN current_status = 'Open' THEN 1 ELSE 0 END) AS Open
        FROM vw_transaction
        $where
        GROUP BY MONTH(date_created)
        ORDER BY MONTH(date_created)
    ";

    $result = $conn->query($sql);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $month = $row['month'];
            $resolvedData[$month]   = (int)$row['Resolved'];
            $inProgressData[$month] = (int)$row['InProgress'];
            $pendingData[$month]    = (int)$row['Pending'];
            $openData[$month]       = (int)$row['Open'];
        }
    }

    // Output full 12 months with actual values or 0s
    $labels = array_keys($allMonths);

    header('Content-Type: application/json');
    echo json_encode([
        "status_code" => 200,
        "data" => [
            "labels"     => $labels,
            "Resolved"   => array_values($resolvedData),
            "InProgress" => array_values($inProgressData),
            "Pending"    => array_values($pendingData),
            "Open"       => array_values($openData)
        ]
    ]);
}
