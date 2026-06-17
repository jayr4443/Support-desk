<?php
include '../../service/action_handle.php';

function normalizeWords($text)
{
    $text = strtolower(trim((string)$text));
    $text = preg_replace('/[^a-z0-9\s]+/', ' ', $text);
    $parts = preg_split('/\s+/', $text);

    $stopWords = [
        'the', 'and', 'for', 'with', 'from', 'that', 'this', 'your', 'have', 'has',
        'are', 'was', 'were', 'not', 'but', 'you', 'use', 'using', 'into', 'need',
        'issue', 'support', 'development', 'others', 'other', 'please', 'help'
    ];

    $filtered = [];
    foreach ($parts as $word) {
        if ($word === '' || strlen($word) < 3 || in_array($word, $stopWords, true)) {
            continue;
        }
        $filtered[] = $word;
    }

    return array_values(array_unique($filtered));
}

function getIssueTypeSuggestions($conn, $category, $detailsText, $selectedIssueType)
{
    $issueTypes = [];
    $seenIssueTypes = [];

    $stmt = $conn->prepare("CALL sp_get_content_options(?)");
    if ($stmt) {
        $stmt->bind_param("s", $category);
        if ($stmt->execute()) {
            $result = $stmt->get_result();
            while ($result && $row = $result->fetch_assoc()) {
                $name = trim($row['name'] ?? '');
                if ($name === '') {
                    continue;
                }

                $lname = strtolower($name);
                // if (str_contains($lname, 'others')) {
                //     continue;
                // }
                if (strpos($lname, 'others') !== false) {
                continue;
                }

                $nameKey = strtolower($name);
                if (!isset($seenIssueTypes[$nameKey])) {
                    $seenIssueTypes[$nameKey] = true;
                    $issueTypes[] = $name;
                }
            }

            if ($result) {
                $result->free();
            }
        }

        while ($stmt->more_results() && $stmt->next_result()) {
            $extra = $stmt->get_result();
            if ($extra) {
                $extra->free();
            }
        }
        $stmt->close();
    }

    if (empty($issueTypes)) {
        return [];
    }

    $detailWords = normalizeWords($detailsText . ' ' . $selectedIssueType);
    $scored = [];

    foreach ($issueTypes as $type) {
        $typeWords = normalizeWords($type);
        $score = 0;

        foreach ($detailWords as $word) {
            if (in_array($word, $typeWords, true)) {
                $score += 2;
            } elseif (strpos(strtolower($type), $word) !== false) {
                $score += 1;
            }
        }

        $scored[] = ['name' => $type, 'score' => $score];
    }

    usort($scored, function ($a, $b) {
        $scoreCompare = $b['score'] <=> $a['score'];
        if ($scoreCompare !== 0) {
            return $scoreCompare;
        }

        return strcasecmp($a['name'], $b['name']);
    });

    return array_values(array_map(function ($item) {
        return $item['name'];
    }, $scored));
}

function getMaxOthersLimitByCategory($category)
{
    $limits = [
        'Development' => 3,
        'Infrastructure' => 3,
    ];

    return (int)($limits[$category] ?? 3);
}

function createTicket($conn)
{
    $empid = trim($_POST['empid'] ?? '');
    $support_category = trim($_POST['category'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $support_issue = trim($_POST['support_issue'] ?? '');
    $additional_information = trim($_POST['additional_information'] ?? '');
    $level = trim($_POST['level'] ?? '');
    $confirmSuggestion = ((string)($_POST['confirm_suggestion'] ?? '0') === '1');

    // ======================================
    // ✅ FIXED VALIDATION
    // ======================================

    // Employee ID is always required
    if (empty($empid)) {
        Response::error([], "Missing employee ID");
        return;
    }

    // Support Issue required ONLY if category is NOT development/infrastructure
    if (!in_array($support_category, ['Development', 'Infrastructure']) && empty($support_issue)) {
        Response::error([], "Support Issue is required for this category");
        return;
    }

    // Limit Others issue types to max active tickets per category,
    // and show suggestions before creating for categories with issue types.
    $isCategoryWithIssueType = in_array($support_category, ['Development', 'Infrastructure'], true);
    $normalizedContent = strtolower(trim($content));
    $isOthersIssueType = $isCategoryWithIssueType && strpos($normalizedContent, 'others') !== false;

    if ($isCategoryWithIssueType) {
        $maxAllowed = getMaxOthersLimitByCategory($support_category);
        $activeOthersCount = 0;

        $activeCountSql = "
            SELECT COUNT(*) AS total
            FROM vw_transaction
            WHERE empid = ?
              AND support_category = ?
              AND LOWER(COALESCE(content, '')) LIKE '%others%'
              AND LOWER(COALESCE(current_status, '')) <> 'resolved'
              AND COALESCE(solved_by, 0) <> 1
        ";

        $countStmt = $conn->prepare($activeCountSql);
        if ($countStmt) {
            $countStmt->bind_param("ss", $empid, $support_category);

            if ($countStmt->execute()) {
                $countResult = $countStmt->get_result();
                $row = $countResult ? $countResult->fetch_assoc() : null;
                $activeOthersCount = (int)($row['total'] ?? 0);
            }

            $countStmt->close();
        }

        $suggestions = getIssueTypeSuggestions(
            $conn,
            $support_category,
            $additional_information,
            $content
        );

        if ($isOthersIssueType && $activeOthersCount >= $maxAllowed) {
            Response::info([
                'reason' => 'others_limit_reached',
                'support_category' => $support_category,
                'selected_issue_type' => $content,
                'max_allowed' => $maxAllowed,
                'current_count' => $activeOthersCount,
                'suggestions' => $suggestions,
            ], "Maximum active Others tickets reached");
            return;
        }

        if ($isOthersIssueType && !$confirmSuggestion) {
            Response::info([
                'reason' => 'others_suggestion_prompt',
                'support_category' => $support_category,
                'selected_issue_type' => $content,
                'max_allowed' => $maxAllowed,
                'current_count' => $activeOthersCount,
                'suggestions' => $suggestions,
            ], "Suggestion prompt before creating ticket");
            return;
        }
    }

    // Handle attachment
    $attachmentFileName = null;
    if (!empty($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . "/../../frontend/assets/attach/";
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $fileTmpPath = $_FILES['attachment']['tmp_name'];
        $fileName = basename($_FILES['attachment']['name']);
        $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);

        $attachmentFileName = uniqid("ticket_", true) . "." . $fileExtension;
        $destPath = $uploadDir . $attachmentFileName;

        if (!move_uploaded_file($fileTmpPath, $destPath)) {
            Response::error([], "Failed to upload file");
            return;
        }
    }

    // ======================================

    // Correct stored procedure call (7 values)
    $stmt = $conn->prepare("CALL sp_create_ticket(?, ?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        Response::error([], "Failed to prepare statement: " . $conn->error);
        return;
    }

    $stmt->bind_param(
        "sssssss",
        $empid,
        $support_category,
        $content,
        $support_issue,
        $additional_information,
        $level,
        $attachmentFileName
    );

    if ($stmt->execute()) {
        do {
            if ($result = $stmt->get_result()) {
                if ($row = $result->fetch_assoc()) {
                    Response::done([
                        'ticket_id' => $row['ticket_id'] ?? null,
                        'ticket_no' => $row['ticket_no'] ?? null,
                        'attachmentFileName' => $row['attachmentFileName'] ?? $attachmentFileName,
                        'transaction_id' => $row['transaction_id'] ?? null,
                    ], "Ticket created successfully");
                    $result->free();
                }
            }
        } while ($stmt->more_results() && $stmt->next_result());
    } else {
        Response::error([], "Failed to create ticket: " . $stmt->error);
    }

    $stmt->close();
}

function getSubjectEmail($conn)
{
    $term  = $_POST['term'] ?? '';
    $field = $_POST['field'] ?? ''; // detect which input called

    if (empty($term)) {
        echo json_encode([]);
        return;
    }

    // Call your stored procedure
    $stmt = $conn->prepare("CALL sp_getEmployeeEmails(?)");
    if (!$stmt) {
        echo json_encode(['error' => $conn->error]);
        return;
    }

    $stmt->bind_param("s", $term);
    if (!$stmt->execute()) {
        echo json_encode(['error' => $stmt->error]);
        return;
    }

    $result = $stmt->get_result();
    if (!$result) {
        echo json_encode(['error' => $stmt->error]);
        return;
    }

    $data = [];
    while ($row = $result->fetch_assoc()) {
        if ($field === "txt_employee_name") {
            // 🔹 Include both name + email + empid
            $data[] = [
                'empid' => $row['empid'],
                'fullname' => $row['fullname'],
                'email' => $row['email'],
                'label' => $row['fullname'],
                'value' => $row['fullname'],
                'id' => $row['id']
            ];
        } else {
            // 🔹 For email field
            $data[] = [
                'label' => $row['fullname'],
                'value' => $row['email'],
                'email' => $row['email'],
                'id' => $row['id']
            ];
        }
    }

    $stmt->close();
    $conn->next_result();

    header('Content-Type: application/json');
    echo json_encode($data);
}
