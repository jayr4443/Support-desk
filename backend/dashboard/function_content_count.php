<?php
include '../../service/action_handle.php';

function getContent($conn)
{
    $fromDate = isset($_POST['fromDate']) && $_POST['fromDate'] !== "" ? $_POST['fromDate'] : null;
    $toDate   = isset($_POST['toDate']) && $_POST['toDate'] !== "" ? $_POST['toDate'] : null;

    if ($stmt = $conn->prepare("CALL sp_get_content_count(?, ?)")) {
        $stmt->bind_param("ss", $fromDate, $toDate);
        $stmt->execute();
        $result = $stmt->get_result();

        $labels = [];
        $values = [];

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $labels[] = $row['content_name'];
                $values[] = (int)$row['total_tickets'];
            }
        }

        $stmt->close();
        $conn->next_result();

        header('Content-Type: application/json');
        echo json_encode([
            "status_code" => 200,
            "data" => [
                "labels" => $labels,
                "values" => $values,
                "longNames" => $labels
            ]
        ]);
    }
}
