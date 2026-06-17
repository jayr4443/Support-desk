<?php
include '../../service/action_handle.php';

// READ
function getAnnouncements($conn) {
    $sql = "SELECT id, title, content, type, date, validity_date FROM announcements WHERE is_active = 1 ORDER BY id DESC";
    $result = $conn->query($sql);

    $announcements = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $announcements[] = $row;
        }
    }

    echo json_encode(['status' => 'success', 'data' => $announcements]);
}

// CREATE
function createAnnouncement($conn) {
    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';
    $type = $_POST['type'] ?? '';
    $date = $_POST['date'] ?? '';
    $validity_date = $_POST['validity_date'] ?? ($_POST['validityDate'] ?? '');
    $created_by = $_POST['created_by'] ?? 'System';

    if (!$title || !$content || !$type || !$date || !$validity_date) {
        echo json_encode(['status' => 'error', 'message' => 'All fields are required']);
        exit;
    }

    $sql = "INSERT INTO announcements (title, content, type, date, validity_date, created_by) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $title, $content, $type, $date, $validity_date, $created_by);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'id' => $stmt->insert_id]);
    } else {
        echo json_encode(['status' => 'error', 'message' => $stmt->error]);
    }

    $stmt->close();
}

// UPDATE
function updateAnnouncement($conn) {

    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $type = trim($_POST['type'] ?? '');
    $date = trim($_POST['date'] ?? '');
    $validity_date = trim($_POST['validity_date'] ?? ($_POST['validityDate'] ?? ''));

    // Validate inputs
    if (!$id || !$title || !$content || !$type || !$date || !$validity_date) {
        echo json_encode(['status' => 'error', 'message' => 'All fields are required']);
        exit;
    }

    // Prepare the SQL statement
    $sql = "UPDATE announcements SET title=?, content=?, type=?, date=?, validity_date=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode(['status' => 'error', 'message' => $conn->error]);
        exit;
    }

    $stmt->bind_param("sssssi", $title, $content, $type, $date, $validity_date, $id);

    if ($stmt->execute()) {
        // Optional: return updated data
        echo json_encode([
            'status' => 'success',
            'announcement' => [
                'id' => $id,
                'title' => $title,
                'content' => $content,
                'type' => $type,
                'date' => $date,
                'validity_date' => $validity_date
            ]
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => $stmt->error]);
    }

    $stmt->close();
}

// DELETE
function deleteAnnouncement($conn) {
    $id = $_POST['id'] ?? 0;
    if (!$id) {
        echo json_encode(['status' => 'error', 'message' => 'ID is required']);
        exit;
    }

    $sql = "DELETE FROM announcements WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => $stmt->error]);
    }

    $stmt->close();
}