<?php
session_start();
if (empty($_SESSION['faculty_email'])) { header('Location: ../login/login.php'); exit; }
require __DIR__ . '/../../vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require_once __DIR__ . '/../../backend/db.php';
$userEmail = $_POST['email'];
$reply     = $_POST['reply'];

$mail = new PHPMailer(true);
$success = false;
$errorInfo = '';

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'Enter the mail by which you want to send the reply';
    $mail->Password   = 'The mail that you want to send the reply from must have this password, you can generate an app password if you have 2FA enabled';
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;
    $mail->setFrom('The entered Mail', 'Alumni Connect(Name that will come in the receiver\'s inbox)');//it will be like Alumni Connet<admin@gmail.com> for example
    $mail->addAddress($userEmail);
    $mail->Subject = 'Response to your query';
    $mail->Body    = $reply;
    $mail->send();
    $success = true;
} catch (Exception $e) {
    $errorInfo = $mail->ErrorInfo;
}
?>
<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="send.css">
</head>
<body>

<div class="sm-card">

  <div class="sm-header">
    <h3>Alumni Connect</h3>
  </div>

  <div class="sm-body">

    <?php if ($success): ?>

      <div class="sm-icon-wrap">
        <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="16" cy="16" r="14" stroke="#E85000" stroke-width="1.5"/>
          <path d="M9 16.5l4.5 4.5 9-9" stroke="#E85000" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div>

      <div class="sm-title">Reply Sent</div>
      <p class="sm-msg">
        Your response was delivered successfully to<br>
        <span class="sm-email"><?php echo htmlspecialchars($userEmail); ?></span>
      </p>

      <div class="sm-divider"></div>

      <p class="sm-redirect">Redirecting in <span>3 seconds</span>...</p>
      <meta http-equiv="refresh" content="3;url=./index.php">

    <?php else: ?>

      <div class="sm-icon-wrap">
        <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="16" cy="16" r="14" stroke="#E85000" stroke-width="1.5"/>
          <path d="M16 10v7" stroke="#E85000" stroke-width="1.8" stroke-linecap="round"/>
          <circle cx="16" cy="22" r="1.2" fill="#E85000"/>
        </svg>
      </div>

      <div class="sm-title error">Send Failed</div>
      <p class="sm-msg">Something went wrong while sending the reply. See details below.</p>

      <div class="sm-error-box"><?php echo htmlspecialchars($errorInfo); ?></div>

    <?php endif; ?>

  </div>

  <div class="sm-footer">
    <div class="sm-dot"></div>
    <span class="sm-footer-text">Alumni Portal — Query Management</span>
  </div>

</div>

</body>
</html>