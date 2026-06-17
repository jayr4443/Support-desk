<?php
include '../../service/action_handle.php';

function getActionLogColumns($conn)
{
    static $columns = null;

    if ($columns !== null) {
        return $columns;
    }

    $columns = [];
    $result = $conn->query("SHOW TABLES LIKE 'tbl_action_logs'");
    if (!($result instanceof mysqli_result) || $result->num_rows === 0) {
        if ($result instanceof mysqli_result) {
            $result->free();
        }

        return $columns;
    }
    $result->free();

    $colResult = $conn->query("SHOW COLUMNS FROM tbl_action_logs");
    if (!($colResult instanceof mysqli_result)) {
        return [];
    }

    while ($row = $colResult->fetch_assoc()) {
        $name = (string)($row['Field'] ?? '');
        if ($name !== '') {
            $columns[] = $name;
        }
    }
    $colResult->free();

    return $columns;
}

function findFirstExistingActionLogColumn($columns, $candidates)
{
    foreach ($candidates as $candidate) {
        if (in_array($candidate, $columns, true)) {
            return $candidate;
        }
    }

    return null;
}

function appendActionLogEntry($conn, $ticketId, $actionBy, $actionType, $details)
{
    $columns = getActionLogColumns($conn);
    if (empty($columns)) {
        return false;
    }

    $ticketColumn = findFirstExistingActionLogColumn($columns, ['ticket_id', 'ticket_id_it', 'ticket_id_client']);
    if (!$ticketColumn) {
        return false;
    }

    $insertMap = [
        $ticketColumn => (string)$ticketId,
    ];

    $columnValueCandidates = [
        'action_type' => $actionType,
        'action_notes' => $details,
        'action_by' => $actionBy,
        'changed_by' => $actionBy,
        'actor' => $actionBy,
        'employee_name' => $actionBy,
        'remarks' => $details,
        'details' => $details,
        'description' => $details,
        'message' => $details,
        'old_value' => null,
        'new_value' => $details,
        'created_at' => date('Y-m-d H:i:s'),
        'logged_at' => date('Y-m-d H:i:s'),
        'action_time' => date('Y-m-d H:i:s'),
        'date_created' => date('Y-m-d H:i:s'),
    ];

    foreach ($columnValueCandidates as $column => $value) {
        if (!in_array($column, $columns, true)) {
            continue;
        }

        if (array_key_exists($column, $insertMap)) {
            continue;
        }

        $insertMap[$column] = $value;
    }

    if (count($insertMap) <= 1) {
        return false;
    }

    $insertColumns = array_keys($insertMap);
    $placeholders = implode(', ', array_fill(0, count($insertColumns), '?'));
    $sql = 'INSERT INTO tbl_action_logs (' . implode(', ', $insertColumns) . ') VALUES (' . $placeholders . ')';

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return false;
    }

    $types = '';
    $values = [];
    foreach ($insertColumns as $column) {
        $types .= 's';
        $values[] = (string)($insertMap[$column] ?? '');
    }

    $stmt->bind_param($types, ...$values);
    $ok = $stmt->execute();
    $stmt->close();

    return $ok;
}

// function escalateTicket($conn)
// {
//     $ticketId = $_POST['ticket_id'] ?? null;
//     $empid    = $_POST['empid'] ?? null;
//     $remarks  = $_POST['remarks'] ?? null;
//     $tierRaw  = $_POST['tier'] ?? null;

//     if (!$ticketId || !$empid) {
//         Response::error([], "Missing ticket ID or employee ID");
//     }

//     try {
//         $conn->begin_transaction();

//         $currentTicketStmt = $conn->prepare("SELECT ticket_id, ticket_no, tier_level FROM tbl_new_ticket WHERE ticket_id = ? LIMIT 1");
//         if (!$currentTicketStmt) {
//             throw new Exception("Prepare failed (ticket lookup): " . $conn->error);
//         }

//         $currentTicketStmt->bind_param("i", $ticketId);
//         $currentTicketStmt->execute();
//         $ticketResult = $currentTicketStmt->get_result();
//         $ticketRow = $ticketResult ? $ticketResult->fetch_assoc() : null;
//         $currentTicketStmt->close();

//         if (!$ticketRow) {
//             $conn->rollback();
//             Response::error([], "Ticket not found.");
//         }

//         $latestStatus = getLatestTicketStatus($conn, intval($ticketId));
//         if (normalizeStatus($latestStatus) === 'in progress') {
//             $conn->rollback();
//             Response::error([], "Ticket must be set to Pending before escalation.");
//         }

//         $normalizedTier = resolveEscalationTier($conn, $tierRaw, $empid, intval($ticketRow['tier_level'] ?? 0));

//         $updateTicketStmt = $conn->prepare("UPDATE tbl_new_ticket SET tier_level = ? WHERE ticket_id = ?");
//         if (!$updateTicketStmt) {
//             throw new Exception("Prepare failed (ticket update): " . $conn->error);
//         }

//         $updateTicketStmt->bind_param("ii", $normalizedTier, $ticketId);
//         if (!$updateTicketStmt->execute()) {
//             throw new Exception("Ticket update failed: " . $updateTicketStmt->error);
//         }
//         $updateTicketStmt->close();

//         $deleteEscalationStmt = $conn->prepare("DELETE FROM tbl_escalated WHERE ticket_id = ?");
//         if (!$deleteEscalationStmt) {
//             throw new Exception("Prepare failed (escalation delete): " . $conn->error);
//         }

//         $deleteEscalationStmt->bind_param("i", $ticketId);
//         if (!$deleteEscalationStmt->execute()) {
//             throw new Exception("Escalation delete failed: " . $deleteEscalationStmt->error);
//         }
//         $deleteEscalationStmt->close();

//         $insertEscalationStmt = $conn->prepare("INSERT INTO tbl_escalated (ticket_id, escalated_to, escalated_remarks, escalated_at) VALUES (?, ?, ?, NOW())");
//         if (!$insertEscalationStmt) {
//             throw new Exception("Prepare failed (escalation insert): " . $conn->error);
//         }

//         $insertEscalationStmt->bind_param("iss", $ticketId, $empid, $remarks);
//         if (!$insertEscalationStmt->execute()) {
//             throw new Exception("Escalation insert failed: " . $insertEscalationStmt->error);
//         }
//         $insertEscalationStmt->close();

//         $conn->commit();

//         Response::done([
//             "ticket_id" => $ticketRow['ticket_id'],
//             "ticket_no" => $ticketRow['ticket_no'],
//             "escalated_to" => $empid,
//             "tier_level" => $normalizedTier
//         ], "Ticket escalated successfully");
//     } catch (Exception $e) {
//         $conn->rollback();
//         Response::error([], "Execution failed: " . $e->getMessage());
//     }
// }

// function resolveEscalationTier($conn, $tierRaw, $empid, $fallbackTier)
// {
//     $normalized = normalizeTierToInt($tierRaw);
//     if ($normalized !== null) {
//         return $normalized;
//     }

//     $lookup = $conn->prepare("SELECT tier_level FROM db_appraisal.v_emplist_with_tier WHERE empid = ? LIMIT 1");
//     if ($lookup) {
//         $lookup->bind_param("s", $empid);
//         $lookup->execute();
//         $result = $lookup->get_result();
//         $row = $result ? $result->fetch_assoc() : null;
//         $lookup->close();

//         $fromLookup = normalizeTierToInt($row['tier_level'] ?? null);
//         if ($fromLookup !== null) {
//             return $fromLookup;
//         }
//     }

//     return intval($fallbackTier);
// }

// function normalizeTierToInt($tierValue)
// {
//     if ($tierValue === null) {
//         return null;
//     }

//     $raw = trim((string)$tierValue);
//     if ($raw === '') {
//         return null;
//     }

//     if (preg_match('/(\d+)/', $raw, $matches) === 1) {
//         return intval($matches[1]);
//     }

//     return null;
// }

// function getLatestTicketStatus($conn, $ticketId)
// {
//     $stmt = $conn->prepare("SELECT status_change FROM tbl_ticket_updates WHERE ticket_id = ? ORDER BY date_updated DESC LIMIT 1");
//     if (!$stmt) {
//         throw new Exception("Prepare failed (status lookup): " . $conn->error);
//     }

//     $stmt->bind_param("i", $ticketId);
//     $stmt->execute();
//     $result = $stmt->get_result();
//     $row = $result ? $result->fetch_assoc() : null;
//     $stmt->close();

//     return $row['status_change'] ?? '';
// }

// function normalizeStatus($status)
// {
//     return strtolower(trim((string)$status));
// }

function escalateTicket($conn)
{
    $ticketId = $_POST['ticket_id'] ?? null;
    $empid    = $_POST['empid'] ?? null;
    $empName  = trim((string)($_POST['emp_name'] ?? $empid));
    $remarks  = $_POST['remarks'] ?? null;
    $tier     = $_POST['tier'] ?? null; // should be numeric only (e.g., 4)
    $actionBy = trim((string)($_POST['action_by'] ?? 'System'));

    if (!$ticketId || !$empid) {
        Response::error([], "Missing ticket ID or employee ID");
        return;
    }

    $conn->begin_transaction();

    // ✅ Update tier level
    $sqlUpdate = "UPDATE tbl_new_ticket 
                  SET tier_level = ? 
                  WHERE ticket_id = ?";
    $stmtUpdate = $conn->prepare($sqlUpdate);
    if (!$stmtUpdate) {
        $conn->rollback();
        Response::error([], "Prepare failed (update): " . $conn->error);
        return;
    }

    $stmtUpdate->bind_param("si", $tier, $ticketId);
    if (!$stmtUpdate->execute()) {
        $stmtUpdate->close();
        $conn->rollback();
        Response::error([], "Update failed: " . $stmtUpdate->error);
        return;
    }
    $stmtUpdate->close();

    // Replace any previous escalation so the latest assignee is always the one displayed.
    $deleteEscalation = $conn->prepare("DELETE FROM tbl_escalated WHERE ticket_id = ?");
    if (!$deleteEscalation) {
        $conn->rollback();
        Response::error([], "Prepare failed (delete): " . $conn->error);
        return;
    }

    $deleteEscalation->bind_param("i", $ticketId);
    if (!$deleteEscalation->execute()) {
        $deleteEscalation->close();
        $conn->rollback();
        Response::error([], "Delete failed: " . $deleteEscalation->error);
        return;
    }
    $deleteEscalation->close();

    // ✅ Insert escalation history
    $sqlInsert = "INSERT INTO tbl_escalated (ticket_id, escalated_to, escalated_remarks, escalated_at) 
                  VALUES (?, ?, ?, NOW())";
    $stmt = $conn->prepare($sqlInsert);
    if (!$stmt) {
        $conn->rollback();
        Response::error([], "Prepare failed (insert): " . $conn->error);
        return;
    }

    $stmt->bind_param("iss", $ticketId, $empid, $remarks);
    if ($stmt->execute()) {
        $logDetails = sprintf(
            'Escalated to %s.',
            $empName !== '' ? $empName : $empid
        );

        if (!appendActionLogEntry($conn, $ticketId, $actionBy, 'Escalate', $logDetails)) {
            $stmt->close();
            $conn->rollback();
            Response::error([], "Failed to record audit log entry.");
            return;
        }

        $stmt->close();
        $conn->commit();
        Response::done([], "Ticket escalated successfully with remarks");
    } else {
        $stmt->close();
        $conn->rollback();
        Response::error([], "Execute failed: " . $stmt->error);
        return;
    }
}
