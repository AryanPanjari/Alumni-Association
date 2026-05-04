<?php
session_start();
if (empty($_SESSION['faculty_email'])) { header('Location: ../login/login.php'); exit; }

require_once __DIR__ . '/../../backend/db.php';

// Get the selected query by ID
$query_id = intval($_GET['id']);
$sql = "SELECT * FROM Query WHERE PID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $query_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="reply.css">
</head>
<body>
  <div class="rq-card">

    <div class="rq-header">
      <h3>Reply to Query</h3>
    </div>

    <div class="rq-body">
      <div class="rq-field">
        <span class="rq-label">Email</span>
        <div class="rq-value"><?php echo $row['Email'] ?></div>
      </div>

      <div class="rq-field">
        <span class="rq-label">Query</span>
        <div class="rq-value"><?php echo $row['Queries'] ?></div>
      </div>

      <div class="rq-divider"></div>

      <form action="sending_mail.php" method="POST">
        <input type="hidden" name="email" value="<?= $row['Email'] ?>">
        <span class="rq-label">Your Response</span>
        <textarea name="reply" placeholder="Type your response..." rows="5"></textarea>
        <br><br>
        <button type="submit">Send Reply</button>
      </form>
    </div>

    <div class="rq-footer">
      <div class="rq-dot"></div>
      <span class="rq-footer-text">Alumni Portal — Query Management</span>
    </div>

  </div>
</body>
</html>