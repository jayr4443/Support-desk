<?php
include '../../service/action_handle.php';

function isPrivilegedLevelingUser()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $tier = strtoupper(trim($_SESSION['tier_level'] ?? ''));
    return in_array($tier, ['SUPER ADMIN', 'TIER 0', 'TIER 3', 'TIER 4'], true);
}

/**************************************
 * SAVE LEVELING (Request or Approve)
 **************************************/
function saveLeveling($conn)
{
    $empid = trim($_POST['empid'] ?? '');
    $tier_level = trim($_POST['tier_level'] ?? '');
    $remarks = trim($_POST['remarks'] ?? '');
    $requested_by = trim($_POST['requested_by'] ?? '');
    $require_approval = $_POST['require_approval'] ?? true;

    if (empty($empid) || empty($tier_level)) {
        Response::error([], "Employee ID and Tier Level are required.");
    }

    if (!$require_approval) {
        $stmt = $conn->prepare("
            INSERT INTO tbl_leveling 
            (empid, tier_level, remarks, status, requested_by, approved_by, updated_at)
            VALUES (?, ?, ?, 'approved', ?, ?, NOW())
            ON DUPLICATE KEY UPDATE 
                tier_level = VALUES(tier_level),
                remarks = VALUES(remarks),
                status = 'approved',
                approved_by = VALUES(approved_by),
                updated_at = NOW()
        ");
        $stmt->bind_param("sssss", $empid, $tier_level, $remarks, $requested_by, $requested_by);
        if ($stmt->execute()) {
            Response::done([
                "force_logout" => true,
                "new_tier" => $tier_level
            ], "Level updated and approved by Super Admin.");
        } else {
            Response::error([], "Failed to update level.");
        }
        return;
    }

    $stmt = $conn->prepare("
        INSERT INTO tbl_leveling 
        (empid, tier_level, remarks, status, requested_by, updated_at)
        VALUES (?, ?, ?, 'pending', ?, NOW())
        ON DUPLICATE KEY UPDATE 
            tier_level = VALUES(tier_level),
            remarks = VALUES(remarks),
            status = 'pending',
            requested_by = VALUES(requested_by),
            updated_at = NOW()
    ");
    $stmt->bind_param("ssss", $empid, $tier_level, $remarks, $requested_by);
    if ($stmt->execute()) {
        Response::done([
            "pending" => true
        ], "Leveling request submitted. Waiting for Super Admin approval.");
    } else {
        Response::error([], "Failed to submit request.");
    }
}

/**************************************
 * GET PENDING REQUESTS (Super Admin)
 **************************************/
function getPendingRequests($conn)
{
    if (!isPrivilegedLevelingUser()) {
        Response::error([], 'Access denied.');
        return;
    }

    $stmt = $conn->prepare("
        SELECT id, empid, tier_level, remarks, requested_by, updated_at, status
        FROM tbl_leveling 
        WHERE status = 'pending'
        ORDER BY updated_at DESC
    ");
    $stmt->execute();
    $result = $stmt->get_result();
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    Response::done($data, "Pending requests loaded.");
}

/**************************************
 * CHECK CURRENT USER REQUEST STATUS
 **************************************/
// function checkMyRequestStatus($conn)
// {
//     $employee = $_POST['employee'] ?? '';

//     if (empty($employee)) {
//         Response::error([], "Missing employee name.");
//     }

// $stmt3 = $conn->prepare("SELECT requested_by, tier_level FROM tbl_leveling WHERE id=?");
// $stmt3->bind_param("i", $id);
// $stmt3->execute();
// $res3 = $stmt3->get_result();
// $row3 = $res3->fetch_assoc();

// Response::done([
//     "requested_by" => $row3['requested_by'], // the user who requested the change
//     "tier_level" => $row3['tier_level'],
//     "force_logout" => true
// ], "Request approved successfully.");

// }
function checkMyRequestStatus($conn)
{
    $employee = $_POST['employee'] ?? '';

    if (empty($employee)) {
        Response::error([], "Missing employee name.");
    }

    $stmt = $conn->prepare("SELECT id, requested_by, tier_level, status
FROM tbl_leveling
WHERE requested_by = ?
ORDER BY id DESC
LIMIT 1;
");
    $stmt->bind_param("s", $employee);
    $stmt->execute();
    $res = $stmt->get_result();
    $data = [];

    while ($row = $res->fetch_assoc()) {
        $data[] = [
            "id" => $row['id'],
            "requested_by" => $row['requested_by'],
            "tier_level" => $row['tier_level'],
            "status" => $row['status'],
            "force_logout" => ($row['status'] === "approved") // only approved triggers logout
        ];
    }

    if (empty($data)) {
        Response::done([], "No pending requests.");
    } else {
        Response::done($data, "Success");
    }
}


/**************************************
 * APPROVE REQUEST (Super Admin)
 **************************************/
function approveLeveling($conn)
{
    if (!isPrivilegedLevelingUser()) {
        Response::error([], 'Access denied.');
        return;
    }

    $id = $_POST['id'] ?? '';
    $admin = $_POST['admin'] ?? '';

    if (empty($id) || empty($admin)) {
        Response::error([], "Missing approval ID or admin name.");
    }

    $stmt = $conn->prepare("
        UPDATE tbl_leveling 
        SET status='approved', approved_by=?, updated_at=NOW()
        WHERE id=?
    ");
    $stmt->bind_param("si", $admin, $id);
    if (!$stmt->execute()) {
        Response::error([], "Approval failed.");
    }

    $stmt2 = $conn->prepare("SELECT tier_level FROM tbl_leveling WHERE id=?");
    $stmt2->bind_param("i", $id);
    $stmt2->execute();
    $res = $stmt2->get_result();
    $row = $res->fetch_assoc();

    Response::done([
        "force_logout" => true,
        "new_tier" => $row['tier_level']
    ], "Request approved successfully.");
}

/**************************************
 * REJECT REQUEST (Super Admin)
 **************************************/
function rejectLeveling($conn)
{
    if (!isPrivilegedLevelingUser()) {
        Response::error([], 'Access denied.');
        return;
    }

    $id = $_POST['id'] ?? '';
    $admin = $_POST['admin'] ?? '';

    if (empty($id) || empty($admin)) {
        Response::error([], "Missing request ID or admin name.");
    }

    $stmt = $conn->prepare("
        UPDATE tbl_leveling 
        SET status='rejected', approved_by=?, updated_at=NOW()
        WHERE id=?
    ");
    $stmt->bind_param("si", $admin, $id);
    if ($stmt->execute()) {
        Response::done([], "Request rejected.");
    } else {
        Response::error([], "Rejecting request failed.");
    }
}
?>
