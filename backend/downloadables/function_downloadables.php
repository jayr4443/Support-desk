<?php
include '../../service/action_handle.php';

function ensureDownloadablesTable($conn)
{
    $ok = @$conn->query("SELECT 1 FROM tbl_downloadables LIMIT 1");
    if ($ok === false) {
        if ((int)$conn->errno === 1146) {
            Response::error([
                'reason' => 'missing_table',
                'table' => 'tbl_downloadables'
            ], 'Missing database table tbl_downloadables. Run database/downloadables.sql');
            return;
        }

        Response::error([
            'reason' => 'db_error',
            'errno' => (int)$conn->errno,
        ], 'Database error: ' . $conn->error);
        return;
    }

    if ($ok instanceof mysqli_result) {
        $ok->free();
    }
}

function getDownloadablesDir()
{
    return realpath(__DIR__ . '/../../frontend/assets/downloadables');
}

function storedNameToDisplayName($storedName)
{
    $displayName = $storedName;
    $parts = explode('__', $storedName, 2);
    if (count($parts) === 2 && $parts[1] !== '') {
        $displayName = $parts[1];
    }
    return $displayName;
}

function listDownloadables($conn)
{
    ensureDownloadablesTable($conn);

    $dir = getDownloadablesDir();
    if (!$dir || !is_dir($dir)) {
        Response::done([], 'No downloadables directory');
        return;
    }

    // 1) Load active records from DB
    $items = [];
    $stmt = $conn->prepare(
        "SELECT stored_name, original_name, display_name, size_bytes, uploaded_at
         FROM tbl_downloadables
         WHERE is_deleted = 0
         ORDER BY uploaded_at DESC"
    );

    if (!$stmt) {
        Response::error([], 'Failed to prepare list query');
        return;
    }

    if (!$stmt->execute()) {
        Response::error([], 'Failed to load downloadables');
        return;
    }

    $res = $stmt->get_result();
    $knownStored = [];

    while ($row = $res->fetch_assoc()) {
        $storedName = $row['stored_name'];
        $knownStored[$storedName] = true;

        // If the file is missing on disk, skip it (prevents broken downloads)
        $path = $dir . DIRECTORY_SEPARATOR . $storedName;
        if (!is_file($path)) {
            continue;
        }

        $uploadedAt = $row['uploaded_at'] ? date('c', strtotime($row['uploaded_at'])) : null;

        $items[] = [
            'stored_name' => $storedName,
            'original_name' => $row['original_name'] ?: storedNameToDisplayName($storedName),
            'display_name' => $row['display_name'] ?: storedNameToDisplayName($storedName),
            'size' => $row['size_bytes'] !== null ? (int)$row['size_bytes'] : null,
            'modified_at' => $uploadedAt,
            'url' => 'frontend/assets/downloadables/' . rawurlencode($storedName),
        ];
    }

    // 2) Backfill: if there are files on disk that don't exist in DB, insert minimal rows
    $files = array_values(array_filter(scandir($dir), function ($name) use ($dir) {
        if ($name === '.' || $name === '..') return false;
        $path = $dir . DIRECTORY_SEPARATOR . $name;
        return is_file($path);
    }));

    $ins = $conn->prepare(
        "INSERT IGNORE INTO tbl_downloadables
            (stored_name, original_name, display_name, size_bytes, uploaded_at)
         VALUES (?, ?, ?, ?, ?)"
    );

    foreach ($files as $storedName) {
        if (isset($knownStored[$storedName])) {
            continue;
        }

        $path = $dir . DIRECTORY_SEPARATOR . $storedName;
        $size = @filesize($path);
        $mtime = @filemtime($path);
        $displayName = storedNameToDisplayName($storedName);
        $uploadedAt = $mtime === false ? date('Y-m-d H:i:s') : date('Y-m-d H:i:s', $mtime);
        $sizeBytes = $size === false ? null : (int)$size;

        if ($ins) {
            $ins->bind_param(
                'sssis',
                $storedName,
                $displayName,
                $displayName,
                $sizeBytes,
                $uploadedAt
            );
            @$ins->execute();
        }

        $items[] = [
            'stored_name' => $storedName,
            'original_name' => $displayName,
            'display_name' => $displayName,
            'size' => $sizeBytes,
            'modified_at' => date('c', strtotime($uploadedAt)),
            'url' => 'frontend/assets/downloadables/' . rawurlencode($storedName),
        ];
    }

    // Sort newest first (in case backfilled items were appended)
    usort($items, function ($a, $b) {
        return strcmp($b['modified_at'] ?? '', $a['modified_at'] ?? '');
    });

    Response::done($items, 'Downloadables loaded');
}

function uploadDownloadable($conn)
{
    ensureDownloadablesTable($conn);

    $tier_level = strtoupper(trim($_POST['tier_level'] ?? ''));
    if (!in_array($tier_level, ['TIER 0', 'TIER 3', 'TIER 4'], true)) {
        Response::error([], 'Only Tier 0, Tier 3, and Tier 4 can upload files');
        return;
    }

    if (empty($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        Response::error([], 'No file uploaded');
        return;
    }

    $title = trim($_POST['title'] ?? '');
    if ($title === '') {
        Response::error([], 'Missing title');
        return;
    }

    $originalName = basename($_FILES['file']['name'] ?? '');
    if ($originalName === '') {
        Response::error([], 'Invalid file name');
        return;
    }

    $allowedExt = [
        'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx',
        'txt', 'csv',
        'png', 'jpg', 'jpeg',
        'zip'
    ];

    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    if ($ext === '' || !in_array($ext, $allowedExt, true)) {
        Response::error([], 'File type not allowed');
        return;
    }

    $maxBytes = 25 * 1024 * 1024;
    $size = (int)($_FILES['file']['size'] ?? 0);
    if ($size <= 0 || $size > $maxBytes) {
        Response::error([], 'File size is invalid or too large');
        return;
    }

    $dir = __DIR__ . '/../../frontend/assets/downloadables/';
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $safeOriginal = preg_replace('/[^A-Za-z0-9._-]+/', '_', $originalName);
    $storedName = uniqid('dl_', true) . '__' . $safeOriginal;

    $tmpPath = $_FILES['file']['tmp_name'];
    $destPath = $dir . $storedName;

    if (!move_uploaded_file($tmpPath, $destPath)) {
        Response::error([], 'Failed to save uploaded file');
        return;
    }

    $empid = trim($_POST['empid'] ?? '');
    $employeeName = trim($_POST['employee_name'] ?? '');
    $mime = trim($_FILES['file']['type'] ?? '');
    $uploadedAt = date('Y-m-d H:i:s');

    $stmt = $conn->prepare(
        "INSERT INTO tbl_downloadables
            (stored_name, original_name, display_name, mime_type, size_bytes, uploaded_by_empid, uploaded_by_name, uploaded_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );
    if (!$stmt) {
        @unlink($destPath);
        Response::error([], 'Failed to prepare upload metadata query');
        return;
    }

    $stmt->bind_param(
        'ssssisss',
        $storedName,
        $originalName,
        $title,
        $mime,
        $size,
        $empid,
        $employeeName,
        $uploadedAt
    );

    if (!$stmt->execute()) {
        @unlink($destPath);
        Response::error([], 'Failed to save upload metadata: ' . $conn->error);
        return;
    }

    Response::done([
        'stored_name' => $storedName,
        'display_name' => $title,
        'url' => 'frontend/assets/downloadables/' . rawurlencode($storedName),
    ], 'File uploaded');
}

function deleteDownloadable($conn)
{
    ensureDownloadablesTable($conn);

    $tier_level = strtoupper(trim($_POST['tier_level'] ?? ''));
    if (!in_array($tier_level, ['TIER 0', 'TIER 3', 'TIER 4'], true)) {
        Response::error([], 'Only Tier 0, Tier 3, and Tier 4 can delete files');
        return;
    }

    $storedName = basename(trim($_POST['stored_name'] ?? ''));
    if ($storedName === '') {
        Response::error([], 'Missing file');
        return;
    }

    $dir = realpath(__DIR__ . '/../../frontend/assets/downloadables');
    if (!$dir || !is_dir($dir)) {
        Response::error([], 'Downloadables directory not found');
        return;
    }

    $path = $dir . DIRECTORY_SEPARATOR . $storedName;

    // Ensure path stays within the directory
    $real = realpath($path);
    if (!$real || strpos($real, $dir) !== 0) {
        Response::error([], 'Invalid file path');
        return;
    }

    // Ensure record exists and is not deleted
    $stmt = $conn->prepare("SELECT id FROM tbl_downloadables WHERE stored_name = ? AND is_deleted = 0 LIMIT 1");
    if (!$stmt) {
        Response::error([], 'Failed to prepare delete lookup');
        return;
    }
    $stmt->bind_param('s', $storedName);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res ? $res->fetch_assoc() : null;
    if (!$row) {
        Response::error([], 'File record not found');
        return;
    }

    // Delete file from disk (if it exists). If it doesn't, we still allow DB delete.
    if (is_file($real)) {
        if (!unlink($real)) {
            Response::error([], 'Failed to delete file');
            return;
        }
    }

    $empid = trim($_POST['empid'] ?? '');
    $employeeName = trim($_POST['employee_name'] ?? '');
    $deletedAt = date('Y-m-d H:i:s');
    $upd = $conn->prepare(
        "UPDATE tbl_downloadables
         SET is_deleted = 1,
             deleted_by_empid = ?,
             deleted_by_name = ?,
             deleted_at = ?
         WHERE stored_name = ?"
    );
    if (!$upd) {
        Response::error([], 'Failed to prepare delete update');
        return;
    }
    $upd->bind_param('ssss', $empid, $employeeName, $deletedAt, $storedName);
    if (!$upd->execute()) {
        Response::error([], 'Failed to update delete metadata');
        return;
    }

    Response::done([], 'File deleted');
}
