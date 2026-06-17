<?php
include '../../service/action_handle.php';

function getSupportNameCount($conn)
{
    $fromDate = $_POST['fromDate'] ?? null;
    $toDate   = $_POST['toDate'] ?? null;

    if (!empty($fromDate) && !empty($toDate)) {
        $sql = "CALL sp_get_support_count(?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $fromDate, $toDate);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        // default → no params = today only
        $sql = "CALL sp_get_support_count(NULL, NULL)";
        $result = $conn->query($sql);
    }

    if (!$result) {
        Response::error([], "Failed to execute procedure: " . $conn->error);
        return;
    }

    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = [
            "display_name" => $row["display_name"],
            "ticket_count" => (int) $row["ticket_count"]
        ];
    }

    // cleanup
    mysqli_free_result($result);
    while ($conn->more_results() && $conn->next_result()) {
        $dummy = $conn->store_result();
        if ($dummy instanceof mysqli_result) {
            mysqli_free_result($dummy);
        }
    }

    Response::done($data, "Support ticket count fetched successfully");
}
