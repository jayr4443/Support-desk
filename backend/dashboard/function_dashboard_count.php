<?php
include '../../service/action_handle.php';

function getDashboardCount($conn)
{
    $fromDate = $_POST['fromDate'] ?? null;
    $toDate   = $_POST['toDate'] ?? null;

    if (!empty($fromDate) && !empty($toDate)) {
        $sql = "CALL sp_get_dashboard_count('$fromDate', '$toDate')";
    } else {
        $sql = "CALL sp_get_dashboard_count(NULL, NULL)";
    }

    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);

        // Free result set to allow next queries
        mysqli_free_result($result);
        while (mysqli_more_results($conn) && mysqli_next_result($conn)) {
            $dummy = mysqli_use_result($conn);
            if ($dummy instanceof mysqli_result) {
                mysqli_free_result($dummy);
            }
        }

        Response::done($data, "Dashboard data retrieved successfully");
    } else {
        Response::error([], "Failed to retrieve dashboard data");
    }
}
