<?php
require '../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Mailer
{
    private $mail;

    public function __construct($fromEmail = 'jayrrolloque16@gmail.com', $fromName = 'System Notification')
    {
        $this->mail = new PHPMailer(true);

        // SMTP config
        $this->mail->isSMTP();
        $this->mail->Host       = 'smtp.gmail.com';
        $this->mail->SMTPAuth   = true;
        $this->mail->Username   = 'jayrrolloque16@gmail.com';
        $this->mail->Password   = 'harbpimrkadneshq';
        $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $this->mail->Port       = 465;

        $this->mail->setFrom($fromEmail, $fromName);
        $this->mail->isHTML(true);
    }

    public function sendMail($recipient, $subject, $message, $ccList = '', $attachments = [])
    {
        try {
            if (empty($recipient)) {
                throw new Exception('Recipient email not provided.');
            }

            // Reset recipients & attachments per email
            $this->mail->clearAddresses();
            $this->mail->clearCCs();
            $this->mail->clearAttachments();

            /**
             * -----------------------------------------------
             * MULTIPLE RECIPIENTS SUPPORT (FIXED)
             * -----------------------------------------------
             */
            $recipientArray = array_map('trim', explode(',', $recipient));

            foreach ($recipientArray as $email) {
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $this->mail->addAddress($email);
                }
            }

            // CC list (supports multiple CCs)
            if (!empty($ccList)) {
                $ccArray = array_map('trim', explode(',', $ccList));
                foreach ($ccArray as $cc) {
                    if (filter_var($cc, FILTER_VALIDATE_EMAIL)) {
                        $this->mail->addCC($cc);
                    }
                }
            }

            // Optional attachments
            foreach ($attachments as $filePath) {
                if (file_exists($filePath)) {
                    $this->mail->addAttachment($filePath);
                }
            }

            // Message
            $this->mail->Subject = $subject;
            $this->mail->Body    = $message;

            // Send email
            $this->mail->send();

            return ['status' => 'success', 'message' => 'Email sent successfully.'];

        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Mailer Error: ' . $this->mail->ErrorInfo];
        }
    }
}
