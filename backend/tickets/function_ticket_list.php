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

// function getTransactions($conn)
// {
//     $deptid = $_POST['deptid'] ?? null;
//     $tier_level = $_POST['tier_level'] ?? 'Tier 0';
//     $action_by = $_POST['action_by'] ?? 'System';
//     $empid = $_POST['empid'] ?? '';
//     $fromDate = $_POST['fromDate'] ?? null;
//     $toDate = $_POST['toDate'] ?? null;
//     $search = $_POST['search'] ?? null;
//     $page = isset($_POST['page']) ? (int)$_POST['page'] : 1;
//     $limit = isset($_POST['limit']) ? (int)$_POST['limit'] : 10;
//     $offset = ($page - 1) * $limit;

//     $paramDeptid = ($deptid == 22) ? null : $deptid;

//     // ✅ Step 1: Get total records count
//     $countQuery = $conn->prepare("CALL sp_get_transactions_count(?, ?, ?, ?, ?, ?, ?)");
//     if (!$countQuery) {
//         Response::error([], "Failed to prepare count statement: " . $conn->error);
//         return;
//     }
//     $countQuery->bind_param("issssss", $paramDeptid, $tier_level, $action_by, $empid, $fromDate, $toDate, $search);
//     $countQuery->execute();
//     $countResult = $countQuery->get_result();
//     $totalRecords = $countResult->fetch_assoc()['total'] ?? 0;
//     $countResult->free();
//     while ($countQuery->more_results() && $countQuery->next_result()) {
//     }
//     $countQuery->close();

//     // ✅ Step 2: Get paginated results
//     $stmt = $conn->prepare("CALL sp_get_transactions_paginated(?, ?, ?, ?, ?, ?, ?, ?, ?)");
//     if (!$stmt) {
//         Response::error([], "Failed to prepare statement: " . $conn->error);
//         return;
//     }

//     // Add offset and limit as extra params
//     $stmt->bind_param("issssssis", $paramDeptid, $tier_level, $action_by, $empid, $fromDate, $toDate, $search, $offset, $limit);

//     if ($stmt->execute()) {
//         $result = $stmt->get_result();
//         $transactions = $result->fetch_all(MYSQLI_ASSOC);
//         $result->free();
//         while ($stmt->more_results() && $stmt->next_result()) {
//         }
//         $stmt->close();

//         $totalPages = ceil($totalRecords / $limit);

//         Response::done([
//             "data" => $transactions,
//             "total_records" => $totalRecords,
//             "total_pages" => $totalPages,
//             "page" => $page,
//         ], "Transactions retrieved successfully");
//     } else {
//         Response::error([], "Failed to execute stored procedure: " . $stmt->error);
//     }
// }

function getTransactions($conn) {
    $deptid = $_POST['deptid'] ?? null;
    $tier_level = $_POST['tier_level'] ?? 'Tier 0';
    $action_by = $_POST['action_by'] ?? 'System';
    $empid = $_POST['empid'] ?? '';
    $fromDate = $_POST['fromDate'] ?? null;
    $toDate = $_POST['toDate'] ?? null;
    $search = $_POST['search'] ?? null;

    $paramDeptid = ($deptid == 22) ? null : $deptid;

    $stmt = $conn->prepare("CALL sp_get_transactions(?, ?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        Response::error([], "Failed to prepare statement: " . $conn->error);
        return;
    }

    // Bind parameters (i = int, s = string)
    $stmt->bind_param("issssss", $paramDeptid, $tier_level, $action_by, $empid, $fromDate, $toDate, $search);

    if ($stmt->execute()) {
        $result = $stmt->get_result();
        $transactions = $result->fetch_all(MYSQLI_ASSOC);
        $result->free();

        // flush remaining results
        while ($stmt->more_results() && $stmt->next_result()) {}

        $signatureRows = array_map(function ($row) {
            return [
                'ticket_id' => $row['ticket_id'] ?? '',
                'ticket_no' => $row['ticket_no'] ?? '',
                'current_status' => $row['current_status'] ?? '',
                'priority' => $row['priority'] ?? '',
                'last_status_change' => $row['last_status_change'] ?? '',
                'date_created' => $row['date_created'] ?? '',
                'solved_by' => $row['solved_by'] ?? '',
                'escalated_to_fullname' => $row['escalated_to_fullname'] ?? '',
                'escalated_to_empid' => $row['escalated_to_empid'] ?? '',
                'escalated_to_email' => $row['escalated_to_email'] ?? '',
            ];
        }, $transactions);

        $dataSignature = md5(json_encode($signatureRows));

        $stmt->close();
        Response::done($transactions, "Transactions retrieved successfully", [
            'data_signature' => $dataSignature,
        ]);
    } else {
        Response::error([], "Failed to execute stored procedure: " . $stmt->error);
    }
}



function updateStatusTicket($conn)
{
    $ticketId = $_POST['ticketId'];
    $status = $_POST['status'];
    $remark = $_POST['remark'];
    $action_by = $_POST['action_by'] ?? 'System';

    if (empty($ticketId) || empty($status)) {
        Response::error([], "Missing required fields");
        return;
    }

    $stmt = $conn->prepare("CALL sp_update_ticket_status(?, ?, ?, ?)");
    if (!$stmt) {
        Response::error([], "Failed to prepare statement: " . $conn->error);
        return;
    }

    $stmt->bind_param("isss", $ticketId, $status, $action_by, $remark);

    if ($stmt->execute()) {
        $result = $stmt->get_result();
        $row = $result ? $result->fetch_assoc() : [];

        if ($result) {
            $result->free();
        }

        while ($stmt->more_results() && $stmt->next_result()) {
            $extra = $stmt->store_result();
            if ($extra instanceof mysqli_result) {
                $extra->free();
            }
        }

        $ticketNo = $row['ticket_no'] ?? $ticketId;
        $updatedStatus = $row['status'] ?? $status;

        if (($row['result'] ?? '') !== 'NO_CHANGE') {
            appendActionLogEntry(
                $conn,
                $ticketId,
                $action_by,
                'Status Change',
                'Status changed to ' . $updatedStatus
            );
        }

        Response::done($row, "Ticket # {$ticketNo} status updated to {$updatedStatus}");
    } else {
        Response::error([], "Failed to update ticket status: " . $stmt->error);
    }

    $stmt->close();
}


function updatePriority($conn)
{
    $ticketId = $_POST['ticketId'];
    $priority = $_POST['priority'];
    $action_by = $_POST['action_by'] ?? 'System';
    $tier_level = $_POST['tier_level'] ?? '';

    if (empty($ticketId)) {
        Response::error([], "Missing ticket number");
        return;
    }

    if (!isPrivilegedTierForVoid($tier_level)) {
        Response::error([], "You are not authorized to update priority.");
        return;
    }

    $stmt = $conn->prepare("CALL sp_update_priority(?, ?)");
    if (!$stmt) {
        Response::error([], "Failed to prepare statement: " . $conn->error);
        return;
    }

    $stmt->bind_param("is", $ticketId, $priority);

    if ($stmt->execute()) {
        $result = $stmt->get_result();
        $rows = [];

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
            $result->free();
        }

        while ($stmt->more_results() && $stmt->next_result()) {
            $extra = $stmt->store_result();
            if ($extra instanceof mysqli_result) {
                $extra->free();
            }
        }

        if (!empty($rows)) {
            $firstRow = $rows[0] ?? [];
            if (($firstRow['result'] ?? '') !== 'NO_CHANGE') {
                appendActionLogEntry(
                    $conn,
                    $ticketId,
                    $action_by,
                    'Priority Change',
                    'Priority changed to ' . ($firstRow['current_priority'] ?? $priority)
                );
            }

            Response::done($rows, "Priority check completed");
        } else {
            Response::done([], "No data returned from procedure");
        }
    } else {
        Response::error([], "Failed to update ticket priority: " . $stmt->error);
    }

    $stmt->close();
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

function getEmployeeEscalate($conn)
{
    $stmt = $conn->prepare("CALL sp_get_employee_escalate(22)");
    if (!$stmt) {
        Response::error([], "Failed to prepare statement: " . $conn->error);
        return;
    }

    if ($stmt->execute()) {
        $result = $stmt->get_result();
        $employees = [];

        while ($row = $result->fetch_assoc()) {
            $employees[] = $row; // collect all employees
        }

        $result->free();
        while ($stmt->more_results() && $stmt->next_result()) {
        }
        $stmt->close();

        if (!empty($employees)) {
            Response::done($employees, "Employees retrieved successfully");
        } else {
            Response::error([], "No employees found");
        }
    } else {
        Response::error([], "Failed to execute stored procedure: " . $stmt->error);
    }
}

function getContentOptions($conn)
{
    $category = $_POST['category'] ?? '';
    $category = $conn->real_escape_string($category);

    $sql = "CALL sp_get_content_options('$category')";
    $result = $conn->query($sql);

    if (!$result) {
        Response::error([], "SQL Error: " . $conn->error);
        return;
    }

    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = [
            "id" => $row['id'],
            "name" => $row['name'],
            "level" => $row['level']   // <<< Added
        ];
    }

    $result->free();
    while ($conn->more_results() && $conn->next_result()) {
        $extra = $conn->store_result();
        if ($extra) $extra->free();
    }

    Response::done($data);
}


function updateTicketDetails($conn)
{
    $ticketId = mysqli_real_escape_string($conn, $_POST['ticket_id']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $issue = mysqli_real_escape_string($conn, $_POST['issue']);
    $information = mysqli_real_escape_string($conn, $_POST['information']);
    $actionBy = trim((string)($_POST['action_by'] ?? 'System'));

    $content = isset($_POST['content']) && trim($_POST['content']) !== ''
        ? mysqli_real_escape_string($conn, $_POST['content'])
        : '';

    // Get current data
    $checkSql = "SELECT support_category, content, support_issue, additional_information 
                 FROM tbl_new_ticket 
                 WHERE ticket_id = '$ticketId' 
                 LIMIT 1";
    $current = $conn->query($checkSql);

    if (!$current || $current->num_rows === 0) {
        Response::error([], "Ticket not found.");
    }

    $old = $current->fetch_assoc();

    // Compare old vs new
    if (
        $old['support_category'] === $category &&
        $old['content'] === $content &&
        $old['support_issue'] === $issue &&
        $old['additional_information'] === $information
    ) {
        Response::done([], "No changes were made to this ticket.");
    }

    // Perform update
    $sql = "
        UPDATE tbl_new_ticket 
        SET 
            support_category = '$category',
            content = '$content',
            support_issue = '$issue',
            additional_information = '$information'
        WHERE ticket_id = '$ticketId'
    ";

    if (!$conn->query($sql)) {
        Response::error([], "SQL Error: " . $conn->error);
    }

    $changes = [];

    if ($old['support_category'] !== $category) {
        $changes[] = [
            'field' => 'Support Category',
            'before' => $old['support_category'],
            'after' => $category,
        ];
    }

    if ($old['content'] !== $content) {
        $changes[] = [
            'field' => 'Content',
            'before' => $old['content'],
            'after' => $content,
        ];
    }

    if ($old['support_issue'] !== $issue) {
        $changes[] = [
            'field' => 'Support Issue',
            'before' => $old['support_issue'],
            'after' => $issue,
        ];
    }

    if ($old['additional_information'] !== $information) {
        $changes[] = [
            'field' => 'Additional Information',
            'before' => $old['additional_information'],
            'after' => $information,
        ];
    }

    foreach ($changes as $change) {
        appendActionLogEntry(
            $conn,
            $ticketId,
            $actionBy,
            'Ticket Update',
            sprintf(
                '%s changed from "%s" to "%s"',
                $change['field'],
                $change['before'],
                $change['after']
            )
        );
    }

    Response::done([], "Ticket updated successfully!");
}

function isPrivilegedTierForVoid($tierLevel)
{
    $normalized = strtoupper(trim((string)$tierLevel));
    return in_array($normalized, ['TIER 0', 'TIER 3', 'TIER 4'], true);
}

function deleteTicket($conn)
{
    $ticket_id = intval($_POST['ticket_id'] ?? 0);
    $tier_level = $_POST['tier_level'] ?? '';

    if ($ticket_id <= 0) {
        Response::error([], "Missing or invalid ticket_id.");
        return;
    }

    if (!isPrivilegedTierForVoid($tier_level)) {
        Response::error([], "You are not authorized to void this ticket.");
        return;
    }

    $lookup = $conn->prepare("SELECT ticket_no FROM tbl_new_ticket WHERE ticket_id = ? LIMIT 1");
    if (!$lookup) {
        Response::error([], "Failed to prepare lookup statement: " . $conn->error);
        return;
    }

    $lookup->bind_param("i", $ticket_id);
    if (!$lookup->execute()) {
        $lookup->close();
        Response::error([], "Failed to check ticket: " . $lookup->error);
        return;
    }

    $ticketRow = $lookup->get_result()->fetch_assoc();
    $lookup->close();

    if (!$ticketRow) {
        Response::error([], "Ticket not found.");
        return;
    }

    $ticketNo = $ticketRow['ticket_no'];

    $collectAttachmentNames = function ($table, $attachmentColumn, $ticketColumn, $splitCsv = true) use ($conn, $ticket_id) {
        $stmt = $conn->prepare("SELECT {$attachmentColumn} AS attachment_name FROM {$table} WHERE {$ticketColumn} = ?");
        if (!$stmt) {
            throw new Exception("Failed to prepare attachment lookup from {$table}: " . $conn->error);
        }

        $stmt->bind_param("i", $ticket_id);
        if (!$stmt->execute()) {
            $stmt->close();
            throw new Exception("Failed to fetch attachments from {$table}: " . $stmt->error);
        }

        $rows = $stmt->get_result();
        $names = [];
        while ($row = $rows->fetch_assoc()) {
            $raw = trim((string)($row['attachment_name'] ?? ''));
            if ($raw === '') {
                continue;
            }

            if ($splitCsv) {
                foreach (explode(',', $raw) as $name) {
                    $name = trim($name);
                    if ($name !== '') {
                        $names[] = $name;
                    }
                }
            } else {
                $names[] = $raw;
            }
        }

        $stmt->close();
        return array_values(array_unique($names));
    };

    $deleteRowsByTicket = function ($table, $ticketColumn, $label) use ($conn, $ticket_id) {
        $stmt = $conn->prepare("DELETE FROM {$table} WHERE {$ticketColumn} = ?");
        if (!$stmt) {
            throw new Exception("Failed to prepare {$label} delete: " . $conn->error);
        }

        $stmt->bind_param("i", $ticket_id);
        if (!$stmt->execute()) {
            $stmt->close();
            throw new Exception("Failed to delete {$label}: " . $stmt->error);
        }

        $stmt->close();
    };

    $deleteAttachmentFiles = function ($basePath, $fileNames, $errorLabel) {
        if (empty($fileNames)) {
            return;
        }

        $baseDir = realpath($basePath);
        if ($baseDir === false) {
            return;
        }

        foreach ($fileNames as $fileName) {
            $safeName = basename($fileName);
            $fullPath = $baseDir . DIRECTORY_SEPARATOR . $safeName;
            if (is_file($fullPath) && file_exists($fullPath) && !@unlink($fullPath)) {
                throw new Exception("Failed to delete {$errorLabel}: " . $safeName);
            }
        }
    };

    try {
        $attachmentFiles = array_values(array_unique(array_merge(
            $collectAttachmentNames('tbl_action_client', 'attachment_client', 'ticket_id_client', true),
            $collectAttachmentNames('tbl_action_it', 'attachment_it', 'ticket_id_it', true)
        )));

        $ticketUpdateFiles = $collectAttachmentNames('tbl_ticket_updates', 'attachment_path', 'ticket_id', false);
    } catch (Throwable $e) {
        Response::error([], $e->getMessage());
        return;
    }

    $conn->begin_transaction();
    try {
        $deleteTargets = [
            ['table' => 'tbl_action_client', 'column' => 'ticket_id_client', 'label' => 'client remarks'],
            ['table' => 'tbl_action_it', 'column' => 'ticket_id_it', 'label' => 'IT remarks'],
            ['table' => 'tbl_escalated', 'column' => 'ticket_id', 'label' => 'escalated records'],
            ['table' => 'tbl_ticket_updates', 'column' => 'ticket_id', 'label' => 'ticket update records'],
        ];

        $actionLogsTableExists = false;
        $checkActionLogsTable = $conn->query("SHOW TABLES LIKE 'tbl_action_logs'");
        if ($checkActionLogsTable instanceof mysqli_result) {
            $actionLogsTableExists = $checkActionLogsTable->num_rows > 0;
            $checkActionLogsTable->free();
        }

        if ($actionLogsTableExists) {
            $logTicketColumn = null;
            $findTicketColumnSql = "
                SELECT COLUMN_NAME
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = 'tbl_action_logs'
                  AND COLUMN_NAME IN ('ticket_id', 'ticket_id_it', 'ticket_id_client')
                ORDER BY FIELD(COLUMN_NAME, 'ticket_id', 'ticket_id_it', 'ticket_id_client')
                LIMIT 1
            ";

            $ticketColumnResult = $conn->query($findTicketColumnSql);
            if ($ticketColumnResult instanceof mysqli_result) {
                $colRow = $ticketColumnResult->fetch_assoc();
                $logTicketColumn = $colRow['COLUMN_NAME'] ?? null;
                $ticketColumnResult->free();
            }

            if ($logTicketColumn) {
                $deleteTargets[] = ['table' => 'tbl_action_logs', 'column' => $logTicketColumn, 'label' => 'action logs records'];
            }
        }

        foreach ($deleteTargets as $target) {
            $deleteRowsByTicket($target['table'], $target['column'], $target['label']);
        }

        $deleteTicket = $conn->prepare("DELETE FROM tbl_new_ticket WHERE ticket_id = ?");
        if (!$deleteTicket) {
            throw new Exception("Failed to prepare ticket delete: " . $conn->error);
        }
        $deleteTicket->bind_param("i", $ticket_id);
        if (!$deleteTicket->execute()) {
            $deleteTicket->close();
            throw new Exception("Failed to delete ticket: " . $deleteTicket->error);
        }

        if ($deleteTicket->affected_rows < 1) {
            $deleteTicket->close();
            throw new Exception("Ticket was not deleted.");
        }
        $deleteTicket->close();

        $deleteAttachmentFiles(__DIR__ . '/../../frontend/assets/ticket_attachments', $attachmentFiles, 'attachment file');
        $deleteAttachmentFiles(__DIR__ . '/../../frontend/assets/attach', $ticketUpdateFiles, 'ticket update file');

        $conn->commit();

        Response::done([
            "ticket_id" => $ticket_id,
            "ticket_no" => $ticketNo
        ], "Ticket successfully voided.");
    } catch (Throwable $e) {
        $conn->rollback();
        Response::error([], $e->getMessage());
    }
}


// function uploadTicketAttachment($conn)
// {
//     $ticket_id = $_POST['ticket_id'];
//     $upload_dir = '../frontend/assets/attach/';

//     if (!empty($_FILES['attachment']['name'])) {
//         $file_name = time() . '_' . basename($_FILES['attachment']['name']);
//         $target_path = $upload_dir . $file_name;

//         if (move_uploaded_file($_FILES['attachment']['tmp_name'], $target_path)) {
//             $count = 0;
//             // Check if record exists
//             $stmt = $conn->prepare("SELECT COUNT(*) FROM tbl_ticket_updates WHERE ticket_id = ?");
//             if (!$stmt) {
//                 echo json_encode([
//                     "status_code" => 500,
//                     "status_msg" => "Failed to prepare select statement."
//                 ]);
//                 return;
//             }
//             $stmt->bind_param("i", $ticket_id);
//             $stmt->execute();
//             $stmt->bind_result($count);
//             $stmt->fetch();
//             $stmt->close();

//             if ($count > 0) {
//                 // Update existing record
//                 $stmt = $conn->prepare("UPDATE tbl_ticket_updates SET attachment_path = ? WHERE ticket_id = ?");
//                 if (!$stmt) {
//                     echo json_encode([
//                         "status_code" => 500,
//                         "status_msg" => "Failed to prepare update statement."
//                     ]);
//                     return;
//                 }
//                 $stmt->bind_param("si", $file_name, $ticket_id);
//                 $stmt->execute();
//                 $stmt->close();
//             } else {
//                 // Insert new record
//                 $stmt = $conn->prepare("INSERT INTO tbl_ticket_updates (ticket_id, attachment_path) VALUES (?, ?)");
//                 if (!$stmt) {
//                     echo json_encode([
//                         "status_code" => 500,
//                         "status_msg" => "Failed to prepare insert statement."
//                     ]);
//                     return;
//                 }
//                 $stmt->bind_param("is", $ticket_id, $file_name);
//                 $stmt->execute();
//                 $stmt->close();
//             }

//             echo json_encode([
//                 "status_code" => 200,
//                 "filename" => $file_name,
//                 "status_msg" => "File uploaded successfully."
//             ]);
//         } else {
//             echo json_encode([
//                 "status_code" => 500,
//                 "status_msg" => "Failed to move uploaded file."
//             ]);
//         }
//     } else {
//         echo json_encode([
//             "status_code" => 400,
//             "status_msg" => "No file uploaded."
//         ]);
//     }
// }

function solvedBy($conn)
{
    $ticket_id = intval($_POST['ticket_id'] ?? 0);
    $solverName = trim($_POST['solverName'] ?? '');
    $solvedByName = trim($_POST['solved_by_name'] ?? '');
    $actualSolverName = trim($_POST['actual_solver_name'] ?? $solverName);
    $actionBy = trim($_POST['action_by'] ?? '');
    $solvedByUser = trim($_POST['solved_by_user'] ?? '');

    if ($solvedByName === '') {
        // Fallback so solved_by_name is still populated for non-escalated tickets.
        $solvedByName = $actualSolverName;
    }

    if ($actualSolverName === '') {
        $actualSolverName = $solverName !== ''
            ? $solverName
            : ($solvedByName !== '' ? $solvedByName : $actionBy);
    }

    if ($solvedByName === '') {
        $solvedByName = $actualSolverName;
    }

    if ($solvedByUser === '') {
        $solvedByUser = 'Unknown';
    }

    if ($ticket_id <= 0 || empty($actualSolverName)) {
        Response::error([], "Missing ticket number or solver name");
        return;
    }

    // Discover available columns so we can avoid unknown-column fatals.
    $availableColumns = [];
    $colResult = $conn->query("SHOW COLUMNS FROM tbl_new_ticket");
    if ($colResult instanceof mysqli_result) {
        while ($col = $colResult->fetch_assoc()) {
            $name = (string)($col['Field'] ?? '');
            if ($name !== '') {
                $availableColumns[$name] = true;
            }
        }
        $colResult->free();
    }

    // Ensure required columns exist so selected solver can be persisted properly.
    if (!isset($availableColumns['actual_solver_name'])) {
        $conn->query("ALTER TABLE tbl_new_ticket ADD COLUMN actual_solver_name VARCHAR(255) NULL");
    }
    if (!isset($availableColumns['solved_by_name'])) {
        $conn->query("ALTER TABLE tbl_new_ticket ADD COLUMN solved_by_name VARCHAR(255) NULL");
    }
    if (!isset($availableColumns['solved_by_user'])) {
        $conn->query("ALTER TABLE tbl_new_ticket ADD COLUMN solved_by_user VARCHAR(255) NULL");
    }

    // Refresh column map after possible ALTER TABLE operations.
    $availableColumns = [];
    $colResult = $conn->query("SHOW COLUMNS FROM tbl_new_ticket");
    if ($colResult instanceof mysqli_result) {
        while ($col = $colResult->fetch_assoc()) {
            $name = (string)($col['Field'] ?? '');
            if ($name !== '') {
                $availableColumns[$name] = true;
            }
        }
        $colResult->free();
    }

    $setParts = [];
    $types = '';
    $values = [];

    // Store the selected dropdown value if this column exists.
    if (isset($availableColumns['actual_solver_name'])) {
        $setParts[] = "actual_solver_name = ?";
        $types .= 's';
        $values[] = $actualSolverName;
    }

    if (isset($availableColumns['solved_by_name'])) {
        $setParts[] = "solved_by_name = ?";
        $types .= 's';
        $values[] = $solvedByName;
    }

    if (isset($availableColumns['solved_by_user'])) {
        $setParts[] = "solved_by_user = ?";
        $types .= 's';
        $values[] = $solvedByUser;
    }

    if (isset($availableColumns['solved_by'])) {
        $setParts[] = "solved_by = 1";
    }

    if (isset($availableColumns['solved_by_date'])) {
        $setParts[] = "solved_by_date = NOW()";
    }

    if (empty($setParts)) {
        Response::error([], "No compatible solved-by columns found in tbl_new_ticket.");
        return;
    }

    $sql = "UPDATE tbl_new_ticket SET " . implode(", ", $setParts) . " WHERE ticket_id = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        Response::error([], "Failed to prepare statement: " . $conn->error);
        return;
    }

    $types .= 'i';
    $values[] = $ticket_id;
    $stmt->bind_param($types, ...$values);

    if ($stmt->execute()) {
        $stmt->close();

        // Fetch the updated info to return
        $selectColumns = ['ticket_no'];
        foreach (['solved_by_name', 'actual_solver_name', 'solved_by_user', 'solved_by', 'solved_by_date'] as $colName) {
            if (isset($availableColumns[$colName])) {
                $selectColumns[] = $colName;
            }
        }

        $query = $conn->prepare("SELECT " . implode(', ', $selectColumns) . " FROM tbl_new_ticket WHERE ticket_id = ?");
        if (!$query) {
            Response::error([], "Failed to fetch updated ticket data: " . $conn->error);
            return;
        }

        $query->bind_param("i", $ticket_id);
        if (!$query->execute()) {
            $query->close();
            Response::error([], "Failed to fetch updated ticket data: " . $query->error);
            return;
        }

        $result = $query->get_result()->fetch_assoc();
        $query->close();

        Response::done($result, "Solved by updated successfully");
    } else {
        Response::error([], "Failed to execute query: " . $stmt->error);
    }
}

function getEmployeeEmail($conn)
{
    $ticket_id = $_POST['ticket_id'] ?? '';
    $ticket_no = $_POST['ticket_no'] ?? '';

    if (empty($ticket_id) || empty($ticket_no)) {
        Response::error([], "Missing ticket details.");
    }

    $stmt = $conn->prepare("SELECT emp_email, escalated_to_email FROM vw_transaction WHERE ticket_id = ? AND ticket_no = ?");
    $stmt->bind_param("is", $ticket_id, $ticket_no);

    if (!$stmt->execute()) {
        Response::error([], "Failed to execute query.");
    }

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();

    Response::done([
        "email" => $row['emp_email'] ?? '',
        "escalated_to_email" => $row['escalated_to_email'] ?? ''
    ], "Employee email retrieved successfully.");
}





