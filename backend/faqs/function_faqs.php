<?php
include '../../service/action_handle.php';

function getFaqList($conn)
{
    try {
        $hasIsActive = hasColumn($conn, 'tbl_faqs', 'is_active');

        $query = "SELECT
                    id,
                    category,
                    question,
                    answer,
                    COALESCE(sort_order, 0) AS sort_order,
                    DATE_FORMAT(updated_at, '%Y-%m-%d %h:%i %p') AS updated_at
                  FROM tbl_faqs";

        if ($hasIsActive) {
            $query .= " WHERE is_active = 1";
        }

        $query .= "
                  ORDER BY category ASC, sort_order ASC, id ASC";

        $result = $conn->query($query);
        $data = [];

        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        Response::done($data, 'FAQ list retrieved successfully.');
    } catch (Exception $e) {
        Response::error([], 'Database error: ' . $e->getMessage());
    }
}

function createFaq($conn)
{
    $adminEmpId = requireSuperAdminEmpId($conn);

    $category = trim($_POST['category'] ?? '');
    $question = trim($_POST['question'] ?? '');
    $answer = trim($_POST['answer'] ?? '');
    $sortOrder = intval($_POST['sort_order'] ?? 0);

    validateFaqPayload($category, $question, $answer);

    try {
        $hasIsActive = hasColumn($conn, 'tbl_faqs', 'is_active');
        $hasCreatedBy = hasColumn($conn, 'tbl_faqs', 'created_by');
        $hasUpdatedBy = hasColumn($conn, 'tbl_faqs', 'updated_by');

        $conn->begin_transaction();

        $maxSort = getMaxSortOrder($conn, $category, $hasIsActive);
        $targetSort = normalizeRequestedSortOrder($sortOrder, $maxSort + 1);

        shiftSortOrdersForInsert($conn, $category, $targetSort, null, $hasIsActive);

        $columns = ['category', 'question', 'answer', 'sort_order'];
        $placeholders = ['?', '?', '?', '?'];
        $types = 'sssi';
        $params = [$category, $question, $answer, $targetSort];

        if ($hasIsActive) {
            $columns[] = 'is_active';
            $placeholders[] = '?';
            $types .= 'i';
            $params[] = 1;
        }

        if ($hasCreatedBy) {
            $columns[] = 'created_by';
            $placeholders[] = '?';
            $types .= 's';
            $params[] = $adminEmpId;
        }

        if ($hasUpdatedBy) {
            $columns[] = 'updated_by';
            $placeholders[] = '?';
            $types .= 's';
            $params[] = $adminEmpId;
        }

        $sql = 'INSERT INTO tbl_faqs (' . implode(', ', $columns) . ') VALUES (' . implode(', ', $placeholders) . ')';
        $stmt = executePrepared($conn, $sql, $types, $params);

        if ($stmt->execute()) {
            $conn->commit();
            Response::done(['id' => $stmt->insert_id], 'FAQ added successfully.');
        }

        $conn->rollback();

        Response::error([], 'Failed to add FAQ.');
    } catch (Exception $e) {
        if ($conn->errno) {
            $conn->rollback();
        }
        Response::error([], 'Database error: ' . $e->getMessage());
    }
}

function updateFaq($conn)
{
    $adminEmpId = requireSuperAdminEmpId($conn);

    $id = intval($_POST['id'] ?? 0);
    $category = trim($_POST['category'] ?? '');
    $question = trim($_POST['question'] ?? '');
    $answer = trim($_POST['answer'] ?? '');
    $sortOrder = intval($_POST['sort_order'] ?? 0);

    if ($id <= 0) {
        Response::error([], 'Invalid FAQ ID.');
    }

    validateFaqPayload($category, $question, $answer);

    try {
        $hasIsActive = hasColumn($conn, 'tbl_faqs', 'is_active');
        $hasUpdatedBy = hasColumn($conn, 'tbl_faqs', 'updated_by');

        $current = getFaqById($conn, $id, $hasIsActive);
        if (!$current) {
            Response::error([], 'FAQ not found.');
        }

        $currentCategory = $current['category'];
        $currentSort = intval($current['sort_order']);

        $conn->begin_transaction();

        if ($category === $currentCategory) {
            $maxSort = getMaxSortOrder($conn, $category, $hasIsActive, $id);
            $targetSort = normalizeRequestedSortOrder($sortOrder, $maxSort + 1);

            if ($targetSort > $currentSort) {
                shiftSortOrdersDownBetween($conn, $category, $currentSort + 1, $targetSort, $id, $hasIsActive);
            } elseif ($targetSort < $currentSort) {
                shiftSortOrdersUpBetween($conn, $category, $targetSort, $currentSort - 1, $id, $hasIsActive);
            }
        } else {
            closeSortOrderGap($conn, $currentCategory, $currentSort, $id, $hasIsActive);
            $maxSortNew = getMaxSortOrder($conn, $category, $hasIsActive);
            $targetSort = normalizeRequestedSortOrder($sortOrder, $maxSortNew + 1);
            shiftSortOrdersForInsert($conn, $category, $targetSort, $id, $hasIsActive);
        }

        $set = [
            'category = ?',
            'question = ?',
            'answer = ?',
            'sort_order = ?'
        ];
        $types = 'sssi';
        $params = [$category, $question, $answer, $targetSort];

        if ($hasUpdatedBy) {
            $set[] = 'updated_by = ?';
            $types .= 's';
            $params[] = $adminEmpId;
        }

        $types .= 'i';
        $params[] = $id;

        $sql = 'UPDATE tbl_faqs SET ' . implode(', ', $set) . ' WHERE id = ?';
        $stmt = executePrepared($conn, $sql, $types, $params);

        if ($stmt->execute()) {
            $conn->commit();
            if ($stmt->affected_rows === 0) {
                Response::info([], 'No changes detected or FAQ not found.');
            }
            Response::done([], 'FAQ updated successfully.');
        }

        $conn->rollback();

        Response::error([], 'Failed to update FAQ.');
    } catch (Exception $e) {
        if ($conn->errno) {
            $conn->rollback();
        }
        Response::error([], 'Database error: ' . $e->getMessage());
    }
}

function deleteFaq($conn)
{
    $adminEmpId = requireSuperAdminEmpId($conn);

    $id = intval($_POST['id'] ?? 0);

    if ($id <= 0) {
        Response::error([], 'Invalid FAQ ID.');
    }

    try {
        $hasIsActive = hasColumn($conn, 'tbl_faqs', 'is_active');
        $hasUpdatedBy = hasColumn($conn, 'tbl_faqs', 'updated_by');

        $current = getFaqById($conn, $id, $hasIsActive);
        if (!$current) {
            Response::error([], 'FAQ not found.');
        }

        $conn->begin_transaction();

        if ($hasIsActive) {
            $set = ['is_active = 0'];
            $types = '';
            $params = [];

            if ($hasUpdatedBy) {
                $set[] = 'updated_by = ?';
                $types .= 's';
                $params[] = $adminEmpId;
            }

            $types .= 'i';
            $params[] = $id;

            $sql = 'UPDATE tbl_faqs SET ' . implode(', ', $set) . ' WHERE id = ?';
            $stmt = executePrepared($conn, $sql, $types, $params);
        } else {
            $stmt = executePrepared($conn, 'DELETE FROM tbl_faqs WHERE id = ?', 'i', [$id]);
        }

        if ($stmt->execute()) {
            if ($stmt->affected_rows === 0) {
                $conn->rollback();
                Response::error([], 'FAQ not found.');
            }

            closeSortOrderGap(
                $conn,
                $current['category'],
                intval($current['sort_order']),
                $id,
                $hasIsActive
            );

            $conn->commit();
            Response::done([], 'FAQ deleted successfully.');
        }

        $conn->rollback();

        Response::error([], 'Failed to delete FAQ.');
    } catch (Exception $e) {
        if ($conn->errno) {
            $conn->rollback();
        }
        Response::error([], 'Database error: ' . $e->getMessage());
    }
}

function getFaqById($conn, $id, $hasIsActive)
{
    $sql = 'SELECT id, category, COALESCE(sort_order, 0) AS sort_order FROM tbl_faqs WHERE id = ?';
    if ($hasIsActive) {
        $sql .= ' AND is_active = 1';
    }

    $stmt = executePrepared($conn, $sql, 'i', [$id]);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

function getMaxSortOrder($conn, $category, $hasIsActive, $excludeId = null)
{
    $sql = 'SELECT COALESCE(MAX(sort_order), 0) AS max_sort FROM tbl_faqs WHERE category = ?';
    $types = 's';
    $params = [$category];

    if ($hasIsActive) {
        $sql .= ' AND is_active = 1';
    }

    if ($excludeId !== null) {
        $sql .= ' AND id <> ?';
        $types .= 'i';
        $params[] = intval($excludeId);
    }

    $stmt = executePrepared($conn, $sql, $types, $params);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    return intval($row['max_sort'] ?? 0);
}

function normalizeRequestedSortOrder($requestedSort, $maxAllowed)
{
    $requested = intval($requestedSort);
    if ($requested <= 0) {
        return $maxAllowed;
    }
    if ($requested > $maxAllowed) {
        return $maxAllowed;
    }
    return $requested;
}

function shiftSortOrdersForInsert($conn, $category, $targetSort, $excludeId, $hasIsActive)
{
    $sql = 'UPDATE tbl_faqs SET sort_order = sort_order + 1 WHERE category = ? AND sort_order >= ?';
    $types = 'si';
    $params = [$category, intval($targetSort)];

    if ($hasIsActive) {
        $sql .= ' AND is_active = 1';
    }

    if ($excludeId !== null) {
        $sql .= ' AND id <> ?';
        $types .= 'i';
        $params[] = intval($excludeId);
    }

    $stmt = executePrepared($conn, $sql, $types, $params);
    $stmt->execute();
}

function shiftSortOrdersDownBetween($conn, $category, $fromSort, $toSort, $excludeId, $hasIsActive)
{
    $sql = 'UPDATE tbl_faqs SET sort_order = sort_order - 1 WHERE category = ? AND sort_order BETWEEN ? AND ?';
    $types = 'sii';
    $params = [$category, intval($fromSort), intval($toSort)];

    if ($hasIsActive) {
        $sql .= ' AND is_active = 1';
    }

    if ($excludeId !== null) {
        $sql .= ' AND id <> ?';
        $types .= 'i';
        $params[] = intval($excludeId);
    }

    $stmt = executePrepared($conn, $sql, $types, $params);
    $stmt->execute();
}

function shiftSortOrdersUpBetween($conn, $category, $fromSort, $toSort, $excludeId, $hasIsActive)
{
    $sql = 'UPDATE tbl_faqs SET sort_order = sort_order + 1 WHERE category = ? AND sort_order BETWEEN ? AND ?';
    $types = 'sii';
    $params = [$category, intval($fromSort), intval($toSort)];

    if ($hasIsActive) {
        $sql .= ' AND is_active = 1';
    }

    if ($excludeId !== null) {
        $sql .= ' AND id <> ?';
        $types .= 'i';
        $params[] = intval($excludeId);
    }

    $stmt = executePrepared($conn, $sql, $types, $params);
    $stmt->execute();
}

function closeSortOrderGap($conn, $category, $removedSort, $excludeId, $hasIsActive)
{
    $sql = 'UPDATE tbl_faqs SET sort_order = sort_order - 1 WHERE category = ? AND sort_order > ?';
    $types = 'si';
    $params = [$category, intval($removedSort)];

    if ($hasIsActive) {
        $sql .= ' AND is_active = 1';
    }

    if ($excludeId !== null) {
        $sql .= ' AND id <> ?';
        $types .= 'i';
        $params[] = intval($excludeId);
    }

    $stmt = executePrepared($conn, $sql, $types, $params);
    $stmt->execute();
}

function validateFaqPayload($category, $question, $answer)
{
    $validCategories = ['getting-started', 'tickets', 'account', 'technical'];

    if (!in_array($category, $validCategories, true)) {
        Response::error([], 'Invalid FAQ category.');
    }

    if ($question === '') {
        Response::error([], 'Question is required.');
    }

    if ($answer === '') {
        Response::error([], 'Answer is required.');
    }
}

function requireSuperAdminEmpId($conn)
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $sessionEmpId = trim($_SESSION['empid'] ?? '');
    $sessionTier = $_SESSION['tier_level'] ?? '';
    $postedEmpId = trim($_POST['empid'] ?? '');
    $postedTier = $_POST['tier_level'] ?? '';
    $empId = $sessionEmpId !== '' ? $sessionEmpId : $postedEmpId;
    $effectiveTier = pickEffectiveTier($sessionTier, $postedTier);

    if ($sessionEmpId !== '' && $postedEmpId !== '' && $sessionEmpId !== $postedEmpId) {
        Response::error([], 'Invalid user context. Please login again.');
    }

    if ($empId === '') {
        Response::error([], 'Authentication required. Please login first.');
    }

    if (!isSuperAdminUser($conn, $empId, $effectiveTier)) {
        Response::error([], 'Only SUPER ADMIN can modify FAQs.');
    }

    return $empId;
}

function isSuperAdminUser($conn, $empId, $tierCandidate)
{
    if (isTierPrivileged($tierCandidate)) {
        return true;
    }

    try {
        $stmt = $conn->prepare('SELECT 1 FROM super_admins WHERE empid = ? LIMIT 1');
        $stmt->bind_param('s', $empId);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            return true;
        }
    } catch (Exception $e) {
        // Continue with tier resolution fallback.
    }

    try {
        $resolvedTier = resolveTierByEmpId($conn, $empId);
        if (isTierPrivileged($resolvedTier)) {
            return true;
        }
    } catch (Exception $e) {
        return false;
    }

    return false;
}

function isTierPrivileged($tier)
{
    $normalized = normalizeTier($tier);

    return in_array($normalized, ['SUPER ADMIN', 'TIER 0', 'TIER0', 'TIER 3', 'TIER 4'], true);
}

function normalizeTier($tier)
{
    $normalized = strtoupper(trim((string)$tier));
    $normalized = str_replace(['-', '_'], ' ', $normalized);
    return preg_replace('/\s+/', ' ', $normalized);
}

function pickEffectiveTier($sessionTier, $postedTier)
{
    return isTierPrivileged($sessionTier) ? $sessionTier : $postedTier;
}

function resolveTierByEmpId($conn, $empId)
{
    $sql = "
        SELECT
            COALESCE(l.tier_level,
                CASE
                    WHEN sa.empid IS NOT NULL THEN 'SUPER ADMIN'
                    WHEN e.department = 'INFORMATION TECHNOLOGY' THEN
                        CASE
                            WHEN UPPER(e.position) LIKE '%HELPDESK%' THEN 'SUPER ADMIN'
                            WHEN UPPER(e.position) LIKE '%ASSOCIATE%' THEN 'ADMIN'
                            WHEN UPPER(e.position) LIKE '%SPECIALIST%' THEN 'ADMIN'
                            WHEN UPPER(e.position) LIKE '%LEAD%' THEN 'SUPER ADMIN'
                            WHEN UPPER(e.position) LIKE '%MANAGER%' THEN 'SUPER ADMIN'
                            WHEN UPPER(e.position) LIKE '%DEVELOPER' THEN 'ADMIN'
                            ELSE 'USER'
                        END
                    ELSE 'USER'
                END
            ) AS tier_level
        FROM db_appraisal.v_emplist e
        LEFT JOIN super_admins sa ON e.empid = sa.empid
        LEFT JOIN tbl_leveling l ON e.empid = l.empid AND l.status = 'approved'
        WHERE e.empid = ?
        LIMIT 1
    ";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception($conn->error);
    }

    $stmt->bind_param('s', $empId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    return strtoupper(trim($row['tier_level'] ?? 'USER'));
}

function hasColumn($conn, $table, $column)
{
    static $cache = [];

    $key = $table . '.' . $column;
    if (isset($cache[$key])) {
        return $cache[$key];
    }

    $safeTable = preg_replace('/[^a-zA-Z0-9_]/', '', $table);
    if ($safeTable === '') {
        $cache[$key] = false;
        return false;
    }

    $safeColumn = $conn->real_escape_string($column);
    $sql = "SHOW COLUMNS FROM `{$safeTable}` LIKE '{$safeColumn}'";
    $result = $conn->query($sql);

    if ($result === false) {
        $cache[$key] = false;
        return false;
    }

    $cache[$key] = ($result->num_rows > 0);

    return $cache[$key];
}

function executePrepared($conn, $sql, $types, $params)
{
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception($conn->error);
    }

    if ($types !== '') {
        bindParamsDynamic($stmt, $types, $params);
    }

    return $stmt;
}

function bindParamsDynamic($stmt, $types, $params)
{
    $bindParams = [];
    $bindParams[] = &$types;

    foreach ($params as $key => $value) {
        $bindParams[] = &$params[$key];
    }

    call_user_func_array([$stmt, 'bind_param'], $bindParams);
}
