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

function appendActionLogEntry($conn, $ticketId, $actionBy, $action, $details)
{
    $columns = getActionLogColumns($conn);
    if (empty($columns)) {
        return;
    }

    $ticketColumn = findFirstExistingActionLogColumn($columns, ['ticket_id', 'ticket_id_it', 'ticket_id_client']);
    if (!$ticketColumn) {
        return;
    }

    $insertMap = [
        $ticketColumn => (string)$ticketId,
    ];

    $columnValueCandidates = [
        'action_by' => $actionBy,
        'changed_by' => $actionBy,
        'actor' => $actionBy,
        'employee_name' => $actionBy,
        'action_type' => $action,
        'action' => $action,
        'event_type' => $action,
        'activity' => $action,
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
        return;
    }

    $insertColumns = array_keys($insertMap);
    $placeholders = implode(', ', array_fill(0, count($insertColumns), '?'));
    $sql = 'INSERT INTO tbl_action_logs (' . implode(', ', $insertColumns) . ') VALUES (' . $placeholders . ')';

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return;
    }

    $types = '';
    $values = [];
    foreach ($insertColumns as $column) {
        $types .= 's';
        $values[] = (string)($insertMap[$column] ?? '');
    }

    $stmt->bind_param($types, ...$values);
    $stmt->execute();
    $stmt->close();
}

function actionRemarks($conn)
{
    $tier_level    = strtoupper($_POST['tier_level'] ?? 'USER');
    $ticket_id     = $_POST['ticket_id'] ?? null;
    $remarks       = $_POST['remarks'] ?? '';
    $employee_name = $_POST['employee_name'] ?? 'Unknown';
    $now           = date("Y-m-d H:i:s");

    if (!$ticket_id || !$remarks) {
        Response::error([], "Missing required fields.");
    }

    // ======================================
    //  HANDLE IMAGE ATTACHMENTS (UPLOAD)
    // ======================================
    $uploaded_files = [];

    if (!empty($_FILES['attachments']['name'][0])) {

        $upload_dir = "../../frontend/assets/ticket_attachments/";

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        foreach ($_FILES['attachments']['tmp_name'] as $key => $tmp_name) {

            $original_name = $_FILES['attachments']['name'][$key];
            $ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

            // Only allow images for safety
            if (!in_array($ext, ["jpg", "jpeg", "png", "gif", "webp"])) {
                continue;
            }

            // Generate unique filename
            $new_filename = uniqid("ticket_attachment_") . "." . $ext;

            $destination = $upload_dir . $new_filename;

            if (move_uploaded_file($tmp_name, $destination)) {
                $uploaded_files[] = $new_filename;
            }
        }
    }

    // Convert filenames to comma-separated string
    $attachment_string = implode(",", $uploaded_files);

    // ======================================
    //  INSERT INTO DATABASE
    // ======================================
    if ($tier_level === 'USER') {
        $sql = "INSERT INTO tbl_action_client 
                (ticket_id_client, action_remarks_client, action_time_client, action_reply_by_client, attachment_client) 
                VALUES (?, ?, ?, ?, ?)";
    } else {
        $sql = "INSERT INTO tbl_action_it 
                (ticket_id_it, action_remarks_it, action_time_it, action_reply_by_it, attachment_it) 
                VALUES (?, ?, ?, ?, ?)";
    }

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        Response::error([], "Failed to prepare SQL: " . $conn->error);
    }

    // ❗ FIXED BUG: MUST BE 5 PARAMETERS (NOT 4)
    $stmt->bind_param("sssss",
        $ticket_id,
        $remarks,
        $now,
        $employee_name,
        $attachment_string
    );

    if ($stmt->execute()) {
        appendActionLogEntry(
            $conn,
            $ticket_id,
            $employee_name,
            'Taken Action',
            'New remark added: ' . substr(trim((string)$remarks), 0, 250)
        );

        Response::done([], "Remark saved successfully.");
    } else {
        Response::error([], "Failed to save remark: " . $stmt->error);
    }
}

function getConversation($conn)
{
    $ticket_id = $_POST['ticket_id'] ?? null;
    if (!$ticket_id) {
        Response::error([], "Missing ticket_id.");
    }

    $sql = "
        SELECT 
            action_client_id AS id,
            action_remarks_client AS remarks,
            action_time_client AS created_at,
            action_reply_by_client AS author,
            edited_flag_client AS edited,
            attachment_client AS attachments,
            'USER' AS role
        FROM tbl_action_client 
        WHERE ticket_id_client = ?

        UNION ALL

        SELECT 
            action_it_id AS id,
            action_remarks_it AS remarks,
            action_time_it AS created_at,
            action_reply_by_it AS author,
            edited_flag_it AS edited,
            attachment_it AS attachments,
            'IT' AS role
        FROM tbl_action_it 
        WHERE ticket_id_it = ?

        ORDER BY created_at ASC
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $ticket_id, $ticket_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $conversation = [];
    while ($row = $result->fetch_assoc()) {

        // Convert "a.jpg,b.png" → ["a.jpg", "b.png"]
        if (!empty($row['attachments'])) {
            $row['attachments'] = explode(",", $row['attachments']);
        } else {
            $row['attachments'] = [];
        }

        $conversation[] = $row;
    }

    Response::done($conversation, "Conversation loaded.");
}


function editRemarks($conn)
{
    $msg_id     = $_POST['message_id'] ?? null;
    $remarks    = $_POST['remarks'] ?? '';
    $tier_level = strtoupper($_POST['tier_level'] ?? 'USER');
    $ticket_id  = $_POST['ticket_id'] ?? null;
    $actor      = $_POST['employee_name'] ?? 'Unknown';

    if (!$msg_id || !$remarks) {
        Response::error([], "Missing fields for edit.");
    }

    if ($tier_level === "USER") {
        $sql = "
            UPDATE tbl_action_client 
            SET action_remarks_client = ?, edited_flag_client = 1
            WHERE action_client_id = ?
        ";
    } else {
        $sql = "
            UPDATE tbl_action_it 
            SET action_remarks_it = ?, edited_flag_it = 1
            WHERE action_it_id = ?
        ";
    }

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        Response::error([], "Failed to prepare SQL: " . $conn->error);
    }

    $stmt->bind_param("ss", $remarks, $msg_id);
    $ok = $stmt->execute();

    if ($ok) {
        if (!empty($ticket_id)) {
            appendActionLogEntry(
                $conn,
                $ticket_id,
                $actor,
                'EDIT_REMARK',
                'A ticket remark was edited.'
            );
        }

        Response::done([], "Message updated successfully.");
    } else {
        Response::error([], "Failed to update message: " . $stmt->error);
    }
}

function getAuditLogs($conn)
{
    $ticket_id = $_POST['ticket_id'] ?? null;
    if (empty($ticket_id)) {
        Response::error([], 'Missing ticket_id.');
        return;
    }

    $columns = getActionLogColumns($conn);
    if (empty($columns)) {
        Response::done([], 'Audit log table is not available.');
        return;
    }

    $ticketColumn = findFirstExistingActionLogColumn($columns, ['ticket_id', 'ticket_id_it', 'ticket_id_client']);
    if (!$ticketColumn) {
        Response::done([], 'No ticket reference column found in audit logs.');
        return;
    }

    $timeColumn = findFirstExistingActionLogColumn($columns, ['created_at', 'logged_at', 'action_time', 'date_created', 'date_logged', 'updated_at']);
    $actorColumn = findFirstExistingActionLogColumn($columns, ['action_by', 'changed_by', 'actor', 'employee_name', 'created_by']);
    $actionColumn = findFirstExistingActionLogColumn($columns, ['action_type', 'action', 'event_type', 'activity']);
    $detailColumn = findFirstExistingActionLogColumn($columns, ['action_notes', 'details', 'description', 'remarks', 'message', 'new_value']);

    $safeColumn = function ($columnName) {
        if (empty($columnName) || preg_match('/^[A-Za-z0-9_]+$/', $columnName) !== 1) {
            return null;
        }

        return '`' . $columnName . '`';
    };

    $safeTicketColumn = $safeColumn($ticketColumn);
    $timeExpr = $safeColumn($timeColumn) ?: "''";
    $actorExpr = $safeColumn($actorColumn) ?: "'System'";
    $actionExpr = $safeColumn($actionColumn) ?: "'Ticket Update'";
    $detailExpr = $safeColumn($detailColumn) ?: "'Audit log entry recorded.'";

    if ($safeTicketColumn === null) {
        Response::error([], 'Invalid ticket reference column in audit logs.');
        return;
    }

    $sql = 'SELECT DISTINCT '
        . $timeExpr . ' AS logged_at, '
        . $actorExpr . ' AS actor, '
        . $actionExpr . ' AS action, '
        . $detailExpr . ' AS details '
        . 'FROM tbl_action_logs '
        . 'WHERE ' . $safeTicketColumn . ' = ? '
        . 'ORDER BY logged_at ASC '
        . 'LIMIT 300';
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        Response::error([], 'Failed to prepare audit log query: ' . $conn->error);
        return;
    }

    $ticketValue = (string)$ticket_id;
    $stmt->bind_param('s', $ticketValue);
    if (!$stmt->execute()) {
        $stmt->close();
        Response::error([], 'Failed to fetch audit logs: ' . $stmt->error);
        return;
    }

    $result = $stmt->get_result();
    $logs = [];

    while ($row = $result->fetch_assoc()) {
        $logs[] = [
            'logged_at' => (string)($row['logged_at'] ?? ''),
            'actor'     => (string)($row['actor']     ?? 'System'),
            'action'    => (string)($row['action']    ?? 'Ticket Update'),
            'details'   => (string)($row['details']   ?? 'Audit log entry recorded.'),
        ];
    }

    $result->free();
    $stmt->close();
    Response::done($logs, 'Audit logs loaded successfully.');
}



// function actionRemarks($conn)
// {
//     $tier_level    = strtoupper($_POST['tier_level'] ?? 'USER');
//     $ticket_id     = $_POST['ticket_id'] ?? null;
//     $ticket_no     = $_POST['ticket_no'] ?? null;
//     $remarks       = $_POST['remarks'] ?? '';
//     $employee_name = $_POST['employee_name'] ?? 'Unknown';
//     $now           = date("Y-m-d H:i:s");

//     if (!$ticket_id || !$remarks) {
//         Response::error([], "Missing required fields.");
//     }

//     if ($tier_level === 'USER') {
//         $sql = "INSERT INTO tbl_action_client 
//                    (ticket_id_client, action_remarks_client, action_time_client, action_reply_by_client) 
//                 VALUES (?, ?, ?, ?)";
//     } else {
//         $sql = "INSERT INTO tbl_action_it 
//                    (ticket_id_it, action_remarks_it, action_time_it, action_reply_by_it) 
//                 VALUES (?, ?, ?, ?)";
//     }

//     $stmt = $conn->prepare($sql);
//     if (!$stmt) {
//         Response::error([], "Failed to prepare SQL: " . $conn->error);
//     }

//     $stmt->bind_param("ssss", $ticket_id, $remarks, $now, $employee_name);
//     $ok = $stmt->execute();

//     if ($ok) {
//         // ✅ After saving the remark, send Teams notification
//         sendTeamsNotification($employee_name, $ticket_id, $tier_level, $ticket_no);

//         Response::done([], "Remark saved successfully.");
//     } else {
//         Response::error([], "Failed to save remark: " . $stmt->error);
//     }
// }

// function sendTeamsNotification($employee_name, $ticket_id, $tier_level, $ticket_no = null)
// {
//     global $conn;

//     $webhookUrl = "https://cbkhigroup.webhook.office.com/webhookb2/876f6368-c8de-4b3e-9561-aa56700cf187@58dab716-12f8-4c34-8a22-d5d5b8fbe860/IncomingWebhook/29795680ddb84446a1a61be66dbbc990/a789a05b-4186-410f-9447-e0aacde3cca1/V2DJvy7dDCgDh85Kh4iU-IROk4dBpiVkMdD3WyEP7CeV81";
    
//     // Fetch conversation thread
//     $sql = "
//         SELECT action_remarks_client AS remarks, action_time_client AS created_at, action_reply_by_client AS author, 'USER' AS role
//         FROM tbl_action_client WHERE ticket_id_client = ?
//         UNION ALL
//         SELECT action_remarks_it, action_time_it, action_reply_by_it, 'IT' AS role
//         FROM tbl_action_it WHERE ticket_id_it = ?
//         ORDER BY created_at ASC
//     ";

//     $stmt = $conn->prepare($sql);
//     $stmt->bind_param("ss", $ticket_id, $ticket_id);
//     $stmt->execute();
//     $result = $stmt->get_result();

//     $conversation = [];
//     while ($row = $result->fetch_assoc()) {
//         $conversation[] = $row;
//     }

//     // Build Adaptive Card "chat" sections
//     $chatSections = [];
//     foreach ($conversation as $msg) {
//         $icon = $msg['role'] === 'IT' ? "🛠️" : "💬";
//         $created = date("M d, Y h:i A", strtotime($msg['created_at']));

//         $chatSections[] = [
//             "type" => "TextBlock",
//             "text" => "{$icon} **{$msg['author']} ({$msg['role']})**:\n> {$msg['remarks']}\n_{$created}_",
//             "wrap" => true
//         ];
//     }

//     if (empty($chatSections)) {
//         $chatSections[] = [
//             "type" => "TextBlock",
//             "text" => "_(No previous messages for this ticket.)_",
//             "wrap" => true
//         ];
//     }

//     // Adaptive Card payload
//     $payload = [
//         "type" => "message",
//         "attachments" => [
//             [
//                 "contentType" => "application/vnd.microsoft.card.adaptive",
//                 "content" => [
//                     "\$schema" => "http://adaptivecards.io/schemas/adaptive-card.json",
//                     "type" => "AdaptiveCard",
//                     "version" => "1.5",
//                     "body" => array_merge([
//                         [
//                             "type" => "TextBlock",
//                             "size" => "Medium",
//                             "weight" => "Bolder",
//                             "text" => "📩 Ticket Update Notification"
//                         ],
//                         [
//                             "type" => "TextBlock",
//                             "text" => "Ticket ID: **{$ticket_no}**\nLatest update from: **{$employee_name} ({$tier_level})**",
//                             "wrap" => true
//                         ],
//                         [
//                             "type" => "TextBlock",
//                             "text" => "🗨️ Conversation Thread:",
//                             "weight" => "Bolder"
//                         ]
//                     ], $chatSections)
//                 ]
//             ]
//         ]
//     ];

//     // Send to Teams
//     $ch = curl_init($webhookUrl);
//     curl_setopt($ch, CURLOPT_POST, true);
//     curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
//     curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
//     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

//     $response = curl_exec($ch);
//     curl_close($ch);

//     return $response;
// }


function checkITStaffRemarks($conn)
{
    $ticket_id = $_POST['ticket_id'] ?? null;
    if (!$ticket_id) {
        Response::error([], "Missing ticket_id.");
    }

    $sql = "SELECT COUNT(*) AS total FROM tbl_action_it WHERE ticket_id_it = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $ticket_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    $hasITRemarks = $result['total'] > 0;

    Response::done(['hasITRemarks' => $hasITRemarks], "Check complete.");
}

