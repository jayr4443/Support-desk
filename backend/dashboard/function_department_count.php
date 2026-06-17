<?php
include '../../service/action_handle.php';

function getDepartmentCount($conn)
{
    // Read filter dates (fallback to today)
    $fromDate = isset($_POST['fromDate']) && $_POST['fromDate'] !== "" ? $_POST['fromDate'] : null;
    $toDate   = isset($_POST['toDate']) && $_POST['toDate'] !== "" ? $_POST['toDate'] : null;

    // Call stored procedure
    if ($stmt = $conn->prepare("CALL sp_get_department_count(?, ?)")) {
        $stmt->bind_param("ss", $fromDate, $toDate);
        $stmt->execute();
        $result = $stmt->get_result();

        $labels = [];
        $longNames = [];
        $values = [];

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $labels[] = $row['short_department'];
                $longNames[] = $row['department'];
                $values[] = (int)$row['ticket_count'];
            }
        }

        $stmt->close();
        $conn->next_result(); // clear extra results

        $data = [
            "labels" => $labels,
            "longNames" => $longNames,
            "values" => $values
        ];

        Response::done($data, "Department counts retrieved successfully");
    } else {
        Response::error([], "No department data found");
    }
}
