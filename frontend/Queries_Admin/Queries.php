<?php
session_start();
if (empty($_SESSION['faculty_email'])) { header('Location: ../login/login.php'); exit; }
function val($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

$pid     = val($_POST["Pid"]);
$name    = val($_POST["firstName"]);
$surname = val($_POST["lastName"]);
$email   = val($_POST["email"]);
$queries = val($_POST["message"]);
$semail  = val($_POST["semail"]);

require_once __DIR__ . '/../../backend/db.php';

$success   = false;
$errorInfo = '';

if ($conn->connect_error) {
    $errorInfo = "Connection failed: " . $conn->connect_error;
} elseif (!$email || !$name || !$surname || !$queries || !$semail) {
    $errorInfo = "One or more required fields are missing. Please go back and fill in all fields.";
} else {
    $sql = "INSERT INTO Query (PID, FirstName, LastName, Email, Queries, SEmail) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isssss", $pid, $name, $surname, $email, $queries, $semail);
    if ($stmt->execute()) {
        $success = true;
    } else {
        $errorInfo = $stmt->error;

}
$conn->close();
}
?>
<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="Queries.css">
</head>
<body>

<div class="qs-card">

  <div class="qs-header">
    <h3>Alumni Connect</h3>
  </div>

  <div class="qs-body">

    <?php if ($success): ?>

      <div class="qs-icon-wrap">
        <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="16" cy="16" r="14" stroke="#E85000" stroke-width="1.5"/>
          <path d="M9 16.5l4.5 4.5 9-9" stroke="#E85000" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div>

      <div class="qs-title">Query Submitted</div>
      <p class="qs-msg">Your query has been sent to the Alumni committee.<br>They will get back to you soon.</p>

      <div class="qs-info-box">
        <div class="qs-info-row">
          <span class="qs-info-label">Name</span>
          <span class="qs-info-val"><?php echo $name . ' ' . $surname; ?></span>
        </div>
        <div class="qs-info-row">
          <span class="qs-info-label">Email</span>
          <span class="qs-info-val"><?php echo $email; ?></span>
        </div>
        <div class="qs-info-row">
          <span class="qs-info-label">Query</span>
          <span class="qs-info-val"><?php echo $queries; ?></span>
        </div>
      </div>

      <div class="qs-divider"></div>
      <p class="qs-redirect">Redirecting in <span>5 seconds</span>...</p>
      <meta http-equiv="refresh" content="5;url=../Home/index.php">

    <?php else: ?>

      <div class="qs-icon-wrap">
        <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="16" cy="16" r="14" stroke="#E85000" stroke-width="1.5"/>
          <path d="M16 10v7" stroke="#E85000" stroke-width="1.8" stroke-linecap="round"/>
          <circle cx="16" cy="22" r="1.2" fill="#E85000"/>
        </svg>
      </div>

      <div class="qs-title error">Submission Failed</div>
      <p class="qs-msg">Something went wrong while submitting your query. Please try again.</p>

      <div class="qs-error-box"><?php echo $errorInfo; ?></div>

      <div class="qs-divider"></div>
      <p class="qs-redirect">Redirecting in <span>5 seconds</span>...</p>
      <meta http-equiv="refresh" content="5;url=../Home/index.php">

    <?php endif; ?>

  </div>

  <div class="qs-footer">
    <div class="qs-dot"></div>
    <span class="qs-footer-text">Alumni Portal — Query Management</span>
  </div>

</div>

</body>
</html>