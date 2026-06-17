<?php
include '../../service/action_handle.php';

function getContentList($conn)
{
    try {
        // Order by id ASC for ascending order
        $query = "SELECT 
                    id, 
                    category, 
                    content, 
                    level,
                    DATE_FORMAT(created_at, '%Y-%m-%d %h:%i %p') AS date_created
                  FROM tbl_content
                  ORDER BY id ASC";

        $result = $conn->query($query);
        $data = [];

        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        if (count($data) > 0) {
            Response::done($data, "Content list retrieved successfully.");
        } else {
            Response::done([], "No content records found.");
        }
    } catch (Exception $e) {
        Response::error([], "Database error: " . $e->getMessage());
    }
}


// function createContent($conn)
// {
//     $category = trim($_POST['category'] ?? '');
//     $content  = trim($_POST['content'] ?? '');

//     if (empty($category)) {
//         Response::error([], "Category is required.");
//     }

//     if (in_array($category, ['Hardware', 'Software']) && empty($content)) {
//         Response::error([], "Content is required for Hardware or Software.");
//     }

//     try {
//         $exists = 0;
//         $checkStmt = $conn->prepare("SELECT COUNT(*) FROM tbl_content WHERE category = ? AND content = ?");
//         $checkStmt->bind_param("ss", $category, $content);
//         $checkStmt->execute();
//         $checkStmt->bind_result($exists);
//         $checkStmt->fetch();
//         $checkStmt->close();

//         if ($exists > 0) {
//             Response::error([], "This content already exists for the selected category.");
//         }

//         $stmt = $conn->prepare("INSERT INTO tbl_content (category, content, created_at) VALUES (?, ?, NOW())");
//         $stmt->bind_param("ss", $category, $content);

//         if ($stmt->execute()) {
//             Response::done([], "Content has been successfully added.");
//         } else {
//             Response::error([], "Failed to save content.");
//         }

//         $stmt->close();
//     } catch (Exception $e) {
//         Response::error([], "Database error: " . $e->getMessage());
//     }
// }
// function updateContent($conn)
// {
//     $id = intval($_POST['id'] ?? 0);
//     $category = trim($_POST['category'] ?? '');
//     $content = trim($_POST['content'] ?? '');

//     if (empty($id)) {
//         Response::error([], "Invalid content ID.");
//     }

//     if (empty($category)) {
//         Response::error([], "Category is required.");
//     }

//     if (in_array($category, ['Hardware', 'Software']) && empty($content)) {
//         Response::error([], "Content is required for Hardware or Software.");
//     }

//     // 🟦 Get current data first
//     $stmt = $conn->prepare("SELECT category, content FROM tbl_content WHERE id = ?");
//     $stmt->bind_param("i", $id);
//     $stmt->execute();
//     $result = $stmt->get_result();
//     $existing = $result->fetch_assoc();
//     $stmt->close();

//     if (!$existing) {
//         Response::error([], "Content not found.");
//     }

//     // 🟨 Check if there are no changes
//     if ($existing['category'] === $category && $existing['content'] === $content) {
//         Response::info([], "No changes detected.");
//     }

//     // 🟦 Check for duplicates
//     $stmt = $conn->prepare("SELECT id FROM tbl_content WHERE category = ? AND content = ? AND id != ?");
//     $stmt->bind_param("ssi", $category, $content, $id);
//     $stmt->execute();
//     $stmt->store_result();

//     if ($stmt->num_rows > 0) {
//         $stmt->close();
//         Response::error([], "This content already exists.");
//     }
//     $stmt->close();

//     // 🟩 Proceed with update
//     $stmt = $conn->prepare("UPDATE tbl_content SET category = ?, content = ?, updated_at = NOW() WHERE id = ?");
//     $stmt->bind_param("ssi", $category, $content, $id);

//     if ($stmt->execute()) {
//         Response::done([], "Content updated successfully.");
//     } else {
//         Response::error([], "Failed to update content.");
//     }

//     $stmt->close();
// }

function createContent($conn)
{
    $category = trim($_POST['category'] ?? '');
    $content  = trim($_POST['content'] ?? '');
    $level    = trim($_POST['level'] ?? ''); // NEW

    $validLevels = ['Low', 'Medium', 'High'];

    if (empty($category)) {
        Response::error([], "Category is required.");
    }

    if (in_array($category, ['Hardware', 'Software']) && empty($content)) {
        Response::error([], "Content is required for Hardware or Software.");
    }

    if (!in_array($level, $validLevels)) {
        Response::error([], "Invalid level selected.");
    }

    try {
        $exists = 0;
        $checkStmt = $conn->prepare("SELECT COUNT(*) FROM tbl_content WHERE category = ? AND content = ?");
        $checkStmt->bind_param("ss", $category, $content);
        $checkStmt->execute();
        $checkStmt->bind_result($exists);
        $checkStmt->fetch();
        $checkStmt->close();

        if ($exists > 0) {
            Response::error([], "This content already exists for the selected category.");
        }

        $stmt = $conn->prepare("INSERT INTO tbl_content (category, content, level, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("sss", $category, $content, $level);

        if ($stmt->execute()) {
            Response::done([], "Content has been successfully added.");
        } else {
            Response::error([], "Failed to save content.");
        }

        $stmt->close();
    } catch (Exception $e) {
        Response::error([], "Database error: " . $e->getMessage());
    }
}

function updateContent($conn)
{
    $id       = intval($_POST['id'] ?? 0);
    $category = trim($_POST['category'] ?? '');
    $content  = trim($_POST['content'] ?? '');
    $level    = trim($_POST['level'] ?? ''); // NEW

    $validLevels = ['Low', 'Medium', 'High'];

    if (empty($id)) {
        Response::error([], "Invalid content ID.");
    }

    if (empty($category)) {
        Response::error([], "Category is required.");
    }

    if (in_array($category, ['Hardware', 'Software']) && empty($content)) {
        Response::error([], "Content is required for Hardware or Software.");
    }

    if (!in_array($level, $validLevels)) {
        Response::error([], "Invalid level selected.");
    }

    // Get current data
    $stmt = $conn->prepare("SELECT category, content, level FROM tbl_content WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $existing = $result->fetch_assoc();
    $stmt->close();

    if (!$existing) {
        Response::error([], "Content not found.");
    }

    if ($existing['category'] === $category && $existing['content'] === $content && $existing['level'] === $level) {
        Response::info([], "No changes detected.");
    }

    // Check duplicates
    $stmt = $conn->prepare("SELECT id FROM tbl_content WHERE category = ? AND content = ? AND id != ?");
    $stmt->bind_param("ssi", $category, $content, $id);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->close();
        Response::error([], "This content already exists.");
    }
    $stmt->close();

    // Proceed with update
    $stmt = $conn->prepare("UPDATE tbl_content SET category = ?, content = ?, level = ?, updated_at = NOW() WHERE id = ?");
    $stmt->bind_param("sssi", $category, $content, $level, $id);

    if ($stmt->execute()) {
        Response::done([], "Content updated successfully.");
    } else {
        Response::error([], "Failed to update content.");
    }

    $stmt->close();
}



function deleteContent($conn)
{
    $id = intval($_POST['id'] ?? 0);

    if (empty($id)) {
        Response::error([], "Invalid content ID.");
    }

    $stmt = $conn->prepare("DELETE FROM tbl_content WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        Response::done([], "Content deleted successfully.");
    } else {
        Response::error([], "Failed to delete content.");
    }

    $stmt->close();
}
