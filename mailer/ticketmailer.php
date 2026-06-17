<?php
require_once '../mailer/Mailer.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $recipient = $_POST['recipient'] ?? '';
    $subject   = $_POST['subject'] ?? 'No Subject';
    $message   = $_POST['message'] ?? '';
    $cc_email    = $_POST['cc_email'] ?? '';

    $mailer = new Mailer('jayrrolloque16@gmail.com', 'IT Helpdesk Ticket System');
    $result = $mailer->sendMail($recipient, $subject, $message, $cc_email);

    echo json_encode($result);
    exit;
}

echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
