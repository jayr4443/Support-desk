<?php
include '../../service/action_handle.php';

function getKnowledgeFilter($conn)
{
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
        vt.fullname,
        vt.department,
        vt.support_category,
        vt.content,
        vt.support_issue,
        vt.additional_information,
        vt.current_status,
        vt.priority,
        CASE
            WHEN UPPER(COALESCE(vt.current_status, '')) = 'RESOLVED' THEN
                SEC_TO_TIME(
                    GREATEST(
                        0,
                        TIMESTAMPDIFF(
                            SECOND,
                            vt.date_created,
                            COALESCE(vt.date_resolved, vt.last_status_change, NOW())
                        )
                    )
                )
            ELSE vt.duration_time
        END AS duration_time,
        vt.date_created,
        vt.last_status_change,
        vt.overdue_time,
        vt.sla_status_text,
        vt.attachment,
        vt.sla_start,
        vt.sla_due,
        vt.action_notes,
        vt.action_by,
        vt.sla_met,
        vt.date_resolved,
        vt.resolved_remarks,
        vt.escalated_at,
        vt.escalated_remarks,
        vt.response_time,
        vt.response_status
    FROM vw_transaction vt
    WHERE 1=1 ";

    /* --------------------------------------
       USER ACCESS: Restrict by empid only
    -------------------------------------- */
    if ($tier_upper === 'USER') {
        if ($empid) {
            $e = mysqli_real_escape_string($conn, $empid);
            $sql .= " AND vt.empid = '$e'";
        } else {
            // Prevent USER from seeing ANY records if empid is missing
            $sql .= " AND 1=0";
        }
    }

    /* --------------------------------------
       TIER 1 / TIER 2 ACCESS:
       Show only tickets escalated/assigned to this employee
    -------------------------------------- */
    if ($tier_upper === 'TIER 1' || $tier_upper === 'TIER 2') {
        if ($empid) {
            $e = mysqli_real_escape_string($conn, $empid);
            $sql .= " AND vt.escalated_empid = '$e'";
        } else {
            $sql .= " AND 1=0";
        }
    }

    /* --------------------------------------
       DATE FILTER
    -------------------------------------- */
    if ($fromDate && $toDate) {
        $from = mysqli_real_escape_string($conn, $fromDate);
        $to = mysqli_real_escape_string($conn, $toDate);
        $sql .= " AND vt.date_created BETWEEN '$from' AND '$to'";
    }

    /* --------------------------------------
       SEARCH FILTER (Fixed + OR operator)
    -------------------------------------- */
    if ($search) {
        $s = mysqli_real_escape_string($conn, $search);
        $sql .= " AND (
                    vt.ticket_no LIKE '%$s%' OR 
                    vt.fullname LIKE '%$s%' OR 
                    vt.department LIKE '%$s%' OR 
                    vt.support_category LIKE '%$s%' OR 
                    vt.content LIKE '%$s%' OR 
                    vt.support_issue LIKE '%$s%' OR 
                    vt.current_status LIKE '%$s%' OR 
                    vt.priority LIKE '%$s%'
                  )";
    }

     /* --------------------------------------
         STATUS FILTER
     -------------------------------------- */
     if ($statusFilter) {
          $status = mysqli_real_escape_string($conn, $statusFilter);
          $sql .= " AND UPPER(TRIM(vt.current_status)) = UPPER(TRIM('$status'))";
     }

     /* --------------------------------------
         PRIORITY FILTER
     -------------------------------------- */
     if ($priorityFilter) {
          $priority = mysqli_real_escape_string($conn, $priorityFilter);
          $sql .= " AND UPPER(TRIM(vt.priority)) = UPPER(TRIM('$priority'))";
     }

    /* --------------------------------------
       ORDERING
    -------------------------------------- */
    $sql .= " ORDER BY vt.date_created DESC";

    $result = mysqli_query($conn, $sql);

    if (!$result) {
        Response::error([], mysqli_error($conn));
    }

    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }

    $signatureRows = array_map(function ($row) {
        return [
            'ticket_id' => $row['ticket_id'] ?? '',
            'ticket_no' => $row['ticket_no'] ?? '',
            'current_status' => $row['current_status'] ?? '',
            'priority' => $row['priority'] ?? '',
            'last_status_change' => $row['last_status_change'] ?? '',
            'date_created' => $row['date_created'] ?? '',
            'date_resolved' => $row['date_resolved'] ?? '',
            'escalated_at' => $row['escalated_at'] ?? '',
            'resolved_remarks' => $row['resolved_remarks'] ?? '',
            'action_notes' => $row['action_notes'] ?? '',
        ];
    }, $data);

    $dataSignature = md5(json_encode($signatureRows));

    Response::done($data, "Filter fetched successfully", [
        'data_signature' => $dataSignature,
    ]);
}

function getTicketDetails($conn)
{
    $ticket_id = $_POST['ticket_id'] ?? null;

    if (empty($ticket_id)) {
        Response::error([], "Missing ticket number");
        return;
    }

    $stmt = $conn->prepare("CALL sp_get_ticket_details(?)");
    if (!$stmt) {
        Response::error([], "Failed to prepare statement: " . $conn->error);
        return;
    }

    $stmt->bind_param("i", $ticket_id);

    if ($stmt->execute()) {
        $result = $stmt->get_result();
        $ticketDetails = $result->fetch_assoc();

        $result->free();
        while ($stmt->more_results() && $stmt->next_result()) {
        }
        $stmt->close();

        if ($ticketDetails) {
            Response::done($ticketDetails, "Ticket details retrieved successfully");
        } else {
            Response::error([], "Ticket not found");
        }
    } else {
        Response::error([], "Failed to execute stored procedure: " . $stmt->error);
    }
}
