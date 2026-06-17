<?php
include '../../service/action_handle.php';

function getClientCount($conn)
{
    $fromDate = isset($_POST['fromDate']) ? $_POST['fromDate'] : date("Y-m-d 00:00:00");
    $toDate   = isset($_POST['toDate']) ? $_POST['toDate'] : date("Y-m-d 23:59:59");

    $stmt = $conn->prepare("CALL sp_get_client_count(?, ?)");
    $stmt->bind_param("ss", $fromDate, $toDate);
    $stmt->execute();
    $result = $stmt->get_result();

    $tickets = [];
    while ($row = $result->fetch_assoc()) {
        $tickets[] = $row['fullname'];
    }

    $stmt->close();
    $conn->next_result();

    $counts = array_count_values($tickets);

    $data = [];
    foreach ($counts as $employee => $count) {
        $data[] = [
            "display_name" => $employee,
            "ticket_count" => $count
        ];
    }

    usort($data, function ($a, $b) {
        return $b['ticket_count'] <=> $a['ticket_count'];
    });

    header('Content-Type: application/json');
    echo json_encode([
        "status_code" => 200,
        "fromDate" => $fromDate,
        "toDate" => $toDate,
        "data" => $data
    ]);
}
