<?php
session_start();
if (empty($_SESSION['faculty_email'])) { header('Location: ../login/login.php'); exit; }
$Pid = val($_POST["Pid"]);
$name = val($_POST["firstName"]);
$lastname = val($_POST["lastName"]);
$email = val($_POST["email"]);
$batch = val($_POST["batch"]);
$department = val($_POST["department"]);
$committee = val($_POST["committee"]);
$apassword = val($_POST["adminpassword"]);
$upassword = val($_POST["password"]);
$cpassword = val($_POST["confirmPassword"]);
function val($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
  }

require_once __DIR__ . '/../../backend/db.php';

if (!$name || !$lastname || !$email || !$batch || !$department || !$apassword || !$upassword || !$cpassword) {
    die("Missing fields");
}

$success = false;
$error   = "";

if(!$Pid) {
    $sql = "SELECT * FROM Users WHERE APassword = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $apassword);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if ($apassword == $user['APassword']) {
            if ($upassword == $cpassword) {
                $sql = "INSERT INTO Faculty (FirstName, LastName, Email, Batch, Department, UPassword) VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sssisi", $name, $lastname, $email, $batch, $department, $cpassword);
                $stmt->execute();
                $success = true;
            } else {
                $error = "Passwords do not match!";
            }
        }
    } else {
        $error = "Wrong Adminpassword!";
    }
} else {
    $sql = "SELECT * FROM Users WHERE APassword = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $apassword);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if ($apassword == $user['APassword']) {
            if ($upassword == $cpassword) {
                $sql = "INSERT INTO Student (Pid, FirstName, LastName, Email, Batch, Department, Committee, SPassword) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("isssissi", $Pid, $name, $lastname, $email, $batch, $department, $committee, $cpassword);
                $stmt->execute();
                $success = true;
            } else {
                $error = "Passwords do not match!";
            }
        } else {
            $error = "Wrong Adminpassword!";
        }
    }
}

$stmt->close();
$conn->close();

// Redirect back to register on error
if (!$success) {
    header("Location: ./Register.php?error=" . urlencode($error));
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Alumni Connect — Account Created</title>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@300;400;600&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      background: #111;
      color: #e8e8e8;
      font-family: 'Barlow', sans-serif;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .wrapper {
      width: 100%;
      max-width: 580px;
      border: 1px solid #2a2a2a;
      border-radius: 4px;
      overflow: hidden;
      background: #1a1a1a;
    }

    header {
      background: #E05A00;
      padding: 18px 28px;
    }

    header h1 {
      font-family: 'Bebas Neue', sans-serif;
      font-size: 1.85rem;
      letter-spacing: 2.5px;
      color: #fff;
    }

    .body {
      padding: 50px 32px 40px;
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
    }

    .check-circle {
      width: 72px;
      height: 72px;
      border: 2px solid #E05A00;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 28px;
      animation: pop .45s cubic-bezier(.36,.07,.19,.97);
    }

    @keyframes pop {
      0%   { transform: scale(0.4); opacity: 0; }
      70%  { transform: scale(1.12); }
      100% { transform: scale(1);   opacity: 1; }
    }

    .check-circle svg {
      stroke: #E05A00;
      stroke-width: 2;
      stroke-linecap: round;
      stroke-linejoin: round;
      fill: none;
    }

    h2 {
      font-family: 'Bebas Neue', sans-serif;
      font-size: 2.1rem;
      letter-spacing: 3px;
      color: #e8e8e8;
      margin-bottom: 12px;
    }

    .subtitle {
      font-size: 0.88rem;
      font-weight: 300;
      color: #888;
      line-height: 1.7;
      margin-bottom: 32px;
    }

    .summary {
      width: 100%;
      border: 1px solid #2a2a2a;
      border-radius: 3px;
      overflow: hidden;
      margin-bottom: 36px;
    }

    .row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 13px 18px;
      border-bottom: 1px solid #2a2a2a;
    }

    .row:last-child { border-bottom: none; }

    .key {
      font-size: 0.7rem;
      font-weight: 600;
      letter-spacing: 1.8px;
      text-transform: uppercase;
      color: #E05A00;
    }

    .val {
      font-size: 0.88rem;
      font-weight: 400;
      color: #e8e8e8;
    }

    .redirect {
      font-size: 0.7rem;
      letter-spacing: 1.8px;
      text-transform: uppercase;
      color: #666;
    }

    .redirect span {
      color: #E05A00;
      font-weight: 600;
    }

    footer {
      border-top: 1px solid #2a2a2a;
      padding: 13px 24px;
      display: flex;
      align-items: center;
      gap: 7px;
      font-size: 0.72rem;
      color: #555;
    }

    .dot {
      width: 7px;
      height: 7px;
      background: #E05A00;
      border-radius: 50%;
      flex-shrink: 0;
    }
  </style>
</head>
<body>

<div class="wrapper">

  <header>
    <h1>Alumni Connect</h1>
  </header>

  <div class="body">

    <div class="check-circle">
      <svg width="30" height="30" viewBox="0 0 24 24">
        <polyline points="20 6 9 17 4 12"/>
      </svg>
    </div>

    <h2>Account Created</h2>

    <p class="subtitle">
      Your account has been successfully registered.<br/>
      Welcome to the Alumni Association Family!
    </p>

    <div class="summary">
      <div class="row">
        <span class="key">Name</span>
        <span class="val"><?php echo $name . ' ' . $lastname; ?></span>
      </div>
      <div class="row">
        <span class="key">Email</span>
        <span class="val"><?php echo $email; ?></span>
      </div>
      <div class="row">
        <span class="key">Role</span>
        <span class="val"><?php echo $Pid ? 'Student' : 'Faculty'; ?></span>
      </div>
    </div>

    <p class="redirect">Redirecting in <span id="countdown">5</span> seconds…</p>

  </div>

  <footer>
    <div class="dot"></div>
    <span>Alumni Portal — Registration</span>
  </footer>

</div>

<script>
  let secs = 5;
  const cd = document.getElementById('countdown');
  const timer = setInterval(() => {
    secs--;
    cd.textContent = secs;
    if (secs <= 0) {
      clearInterval(timer);
      window.location.href = './login.php';
    }
  }, 1000);
</script>

</body>
</html>