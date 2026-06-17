<?php
include '../../service/action_handle.php';
function uploadProfile($conn)
{
    $empid = $_POST['empid'] ?? '';

    if (!isset($_FILES['profile_image']) || $_FILES['profile_image']['error'] !== 0) {
        Response::error([], "No file uploaded");
        return;
    }

    if (empty($empid)) {
        Response::error([], "Missing empid");
        return;
    }

    $uploadDir = "../../frontend/assets/uploads/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $originalName = basename($_FILES['profile_image']['name']);
    $ext = pathinfo($originalName, PATHINFO_EXTENSION);
    $filename = "profile_" . $empid . "_" . time() . "." . $ext;
    $targetFile = $uploadDir . $filename;

    if (!move_uploaded_file($_FILES['profile_image']['tmp_name'], $targetFile)) {
        Response::error([], "Failed to move uploaded file");
        return;
    }

    $checkSql = "SELECT id, profile_image FROM tbl_profile_image WHERE empid = ? ORDER BY id DESC LIMIT 1";
    $stmtCheck = $conn->prepare($checkSql);
    $stmtCheck->bind_param("s", $empid);
    $stmtCheck->execute();
    $result = $stmtCheck->get_result();

    if ($row = $result->fetch_assoc()) {
        $oldFile = $uploadDir . $row['profile_image'];
        if (file_exists($oldFile)) {
            unlink($oldFile);
        }

        $updateSql = "UPDATE tbl_profile_image SET profile_image = ? WHERE id = ?";
        $stmtUpdate = $conn->prepare($updateSql);
        $stmtUpdate->bind_param("si", $filename, $row['id']);
        $stmtUpdate->execute();
    } else {
        $insertSql = "INSERT INTO tbl_profile_image (empid, profile_image) VALUES (?, ?)";
        $stmtInsert = $conn->prepare($insertSql);
        $stmtInsert->bind_param("ss", $empid, $filename);
        $stmtInsert->execute();
    }

    Response::done(['profile_image' => $filename], "Profile uploaded successfully");
}

// Get profile function
function getProfile($conn)
{
    $empid = $_POST['empid'] ?? '';
    if (empty($empid)) {
        Response::error([], "Missing empid");
        return;
    }

    $sql = "SELECT profile_image FROM tbl_profile_image WHERE empid = ? ORDER BY id DESC LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $empid);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        Response::done(['profile_image' => $row['profile_image']]);
    } else {
        Response::error([], "No profile found");
    }
}
