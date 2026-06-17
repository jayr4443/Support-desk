<?php
$actionsMap = include 'actionsMap.php';
// ✅ Include the mailer (global access)
$action = $_POST['action'] ?? $_GET['action'] ?? '';

if (isset($actionsMap[$action]) && function_exists($actionsMap[$action])) {
    $functionName = $actionsMap[$action];
    $functionName($conn);
} else {
    Response::error([], "Invalid action");
}
