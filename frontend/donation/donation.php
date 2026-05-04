<?php
$First_name = val($_POST["First_name"]);
$Last_name = val($_POST["Last_name"]);
$email = val($_POST["Email"]);
$amount = val($_POST["customAmount"]);
$payment_method = val($_POST["pay"]);
$upi_id = val($_POST["upi_id"] ?? '');
  function val($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
  }

require_once __DIR__ . '/../../backend/db.php';

if (!$First_name || !$Last_name || !$email || !$amount || !$payment_method || ($payment_method == 'UPI' && !$upi_id) ) {
    die("Missing fields");
}

$sql = "INSERT INTO Donations (FirstName, LastName, Email, amount, payment_method, upi_id) 
        VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssiss", $First_name, $Last_name, $email, $amount, $payment_method, $upi_id);
$stmt->execute();
$success = true;
$db_error = "";

if ($conn->query($sql) === TRUE) {
    $success = true;
} else {
    $db_error = $conn->error;
}

$conn->close();

if (!$success) {
    header("Location: ../donation/donationh.php?error=" . urlencode($db_error));
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Alumni Connect — Donation Successful</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --gold: #C8860A;
      --gold-light: #F5A623;
      --gold-pale: #FFF8EC;
      --ink: #1A1208;
      --ink-mid: #4A3D28;
      --ink-light: #8C7B5E;
      --cream: #FFFDF7;
      --white: #FFFFFF;
      --radius-sm: 10px;
      --radius-md: 16px;
      --radius-lg: 24px;
      --shadow-card: 0 24px 64px rgba(26,18,8,0.12), 0 4px 16px rgba(26,18,8,0.06);
      --font-display: 'Playfair Display', Georgia, serif;
      --font-body: 'DM Sans', system-ui, sans-serif;
    }

    body {
      font-family: var(--font-body);
      background: var(--cream);
      color: var(--ink);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      position: relative;
      overflow-x: hidden;
    }

    /* Background orbs */
    .bg-orbs { position: fixed; inset: 0; pointer-events: none; z-index: 0; overflow: hidden; }
    .orb { position: absolute; border-radius: 50%; filter: blur(80px); opacity: 0.35; animation: float 20s ease-in-out infinite; }
    .orb-1 { width: 600px; height: 600px; background: radial-gradient(circle, #F5A623 0%, #E88A00 60%, transparent 100%); top: -200px; left: -150px; animation-delay: 0s; }
    .orb-2 { width: 500px; height: 500px; background: radial-gradient(circle, #FFD580 0%, #F5A623 60%, transparent 100%); bottom: -100px; right: -100px; animation-delay: -7s; }
    .orb-3 { width: 350px; height: 350px; background: radial-gradient(circle, #FFEAA0 0%, transparent 100%); top: 50%; left: 55%; animation-delay: -14s; opacity: 0.2; }

    @keyframes float {
      0%, 100% { transform: translate(0,0) scale(1); }
      33%       { transform: translate(30px,-40px) scale(1.05); }
      66%       { transform: translate(-20px,20px) scale(0.97); }
    }

    /* Card */
    .wrapper {
      position: relative; z-index: 1;
      width: 100%; max-width: 520px;
      background: var(--white);
      border-radius: var(--radius-lg);
      box-shadow: var(--shadow-card);
      border: 1px solid rgba(200,134,10,0.08);
      overflow: hidden;
    }

    /* Header strip */
    .card-top {
      background: linear-gradient(135deg, #F5A623 0%, #C8860A 100%);
      padding: 22px 32px;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .card-top h1 {
      font-family: var(--font-display);
      font-size: 1.4rem;
      font-weight: 700;
      color: #fff;
      letter-spacing: 0.01em;
    }

    .card-top-icon {
      width: 36px; height: 36px;
      background: rgba(255,255,255,0.2);
      border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      font-size: 1.2rem;
      flex-shrink: 0;
    }

    /* Body */
    .card-body {
      padding: 44px 36px 40px;
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
    }

    /* Check circle */
    .check-circle {
      width: 76px; height: 76px;
      border-radius: 50%;
      background: linear-gradient(135deg, #FFF8EC, #FFECC0);
      border: 2px solid rgba(200,134,10,0.3);
      display: flex; align-items: center; justify-content: center;
      margin-bottom: 24px;
      animation: pop .5s cubic-bezier(.34,1.56,.64,1);
    }

    @keyframes pop {
      0%   { transform: scale(0.4); opacity: 0; }
      100% { transform: scale(1);   opacity: 1; }
    }

    .check-circle svg {
      stroke: var(--gold);
      stroke-width: 2.5;
      stroke-linecap: round;
      stroke-linejoin: round;
      fill: none;
    }

    h2 {
      font-family: var(--font-display);
      font-size: 2rem;
      font-weight: 700;
      color: var(--ink);
      margin-bottom: 8px;
      letter-spacing: -0.01em;
    }

    .subtitle {
      font-size: 0.9rem;
      font-weight: 300;
      color: var(--ink-light);
      line-height: 1.7;
      margin-bottom: 32px;
    }

    /* Amount banner */
    .amount-banner {
      width: 100%;
      background: linear-gradient(135deg, #FFF8EC, #FFECC0);
      border: 1px solid rgba(200,134,10,0.2);
      border-radius: var(--radius-md);
      padding: 16px 22px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 20px;
    }

    .amount-banner-label {
      font-size: 0.75rem;
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      color: var(--ink-light);
    }

    .amount-banner-value {
      font-family: var(--font-display);
      font-size: 1.8rem;
      font-weight: 700;
      color: var(--gold);
    }

    /* Summary rows */
    .summary {
      width: 100%;
      border: 1.5px solid rgba(200,134,10,0.12);
      border-radius: var(--radius-md);
      overflow: hidden;
      margin-bottom: 32px;
    }

    .row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 14px 20px;
      border-bottom: 1px solid rgba(200,134,10,0.08);
    }

    .row:last-child { border-bottom: none; }

    .key {
      font-size: 0.75rem;
      font-weight: 500;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: var(--ink-light);
    }

    .val {
      font-size: 0.9rem;
      font-weight: 500;
      color: var(--ink);
    }

    /* Secure badge */
    .secure-badge {
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 10px 16px;
      background: #F0FDF4;
      border: 1px solid #BBF7D0;
      border-radius: var(--radius-sm);
      font-size: 0.78rem;
      color: #166534;
      width: 100%;
      margin-bottom: 28px;
    }

    /* Redirect */
    .redirect {
      font-size: 0.75rem;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--ink-light);
    }

    .redirect span {
      color: var(--gold);
      font-weight: 600;
    }

    /* Footer */
    footer {
      border-top: 1px solid rgba(200,134,10,0.1);
      padding: 14px 32px;
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 0.75rem;
      color: var(--ink-light);
      background: var(--cream);
    }

    .dot {
      width: 7px; height: 7px;
      background: var(--gold);
      border-radius: 50%;
      flex-shrink: 0;
    }

    @media (max-width: 480px) {
      .card-body { padding: 36px 22px 32px; }
      .card-top  { padding: 20px 22px; }
      footer     { padding: 14px 22px; }
    }
  </style>
</head>
<body>

<div class="bg-orbs">
  <div class="orb orb-1"></div>
  <div class="orb orb-2"></div>
  <div class="orb orb-3"></div>
</div>

<div class="wrapper">

  <div class="card-top">
    <div class="card-top-icon">🎓</div>
    <h1>Alumni Connect</h1>
  </div>

  <div class="card-body">

    <div class="check-circle">
      <svg width="32" height="32" viewBox="0 0 24 24">
        <polyline points="20 6 9 17 4 12"/>
      </svg>
    </div>

    <h2>Donation Successful</h2>

    <p class="subtitle">
      Thank you for your generous contribution.<br/>
      Your support means the world to us!
    </p>

    <div class="amount-banner">
      <span class="amount-banner-label">Amount Donated</span>
      <span class="amount-banner-value">₹ <?php echo $amount; ?></span>
    </div>

    <div class="summary">
      <div class="row">
        <span class="key">Name</span>
        <span class="val"><?php echo $First_name . ' ' . $Last_name; ?></span>
      </div>
      <div class="row">
        <span class="key">Email</span>
        <span class="val"><?php echo $email; ?></span>
      </div>
      <div class="row">
        <span class="key">Payment Via</span>
        <span class="val"><?php echo $payment_method; ?></span>
      </div>
    </div>

    <div class="secure-badge">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
      Your donation has been &amp; recorded securely. 
    </div>

    <p class="redirect">Redirecting in <span id="countdown">5</span> seconds…</p>

  </div>

  <footer>
    <div class="dot"></div>
    <span>Alumni Portal — Donations</span>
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
      window.location.href = '../donation/donationh.php';
    }
  }, 1000);
</script>

</body>
</html>