<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Alumni Association — Register</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --orange: #ff6200;
    --orange2: #ff9500;
    --black: #0a0a0a;
    --surface: #141414;
    --surface2: #1c1c1c;
    --border: #272727;
    --text: #f0f0f0;
    --muted: #606060;
    --font-display: 'Bebas Neue', sans-serif;
    --font-body: 'DM Sans', sans-serif;
  }

  body {
    font-family: var(--font-body);
    background: var(--black);
    min-height: 100vh;
    display: flex;
    align-items: stretch;
    overflow: hidden;
  }

  /* ── Left panel ── */
  .left {
    flex: 1;
    background: linear-gradient(150deg, #1a0900, #0a0a0a 60%);
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 4rem 3rem;
    position: relative;
    overflow: hidden;
  }

  .left::before {
    content: 'AC';
    position: absolute;
    bottom: -60px; left: -30px;
    font-family: var(--font-display);
    font-size: 320px;
    color: rgba(255,98,0,0.05);
    line-height: 1;
    pointer-events: none;
    letter-spacing: -8px;
  }

  .orb { position: absolute; border-radius: 50%; pointer-events: none; }
  .orb-1 {
    width: 300px; height: 300px;
    background: radial-gradient(circle, rgba(255,98,0,0.18) 0%, transparent 70%);
    top: -80px; right: -60px;
  }
  .orb-2 {
    width: 200px; height: 200px;
    background: radial-gradient(circle, rgba(255,149,0,0.1) 0%, transparent 70%);
    bottom: 60px; left: 40px;
  }

  .left-tag {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255,98,0,0.12);
    border: 0.5px solid rgba(255,98,0,0.3);
    border-radius: 20px;
    padding: 5px 14px;
    font-size: 11px;
    font-weight: 500;
    color: var(--orange2);
    letter-spacing: 0.08em;
    text-transform: uppercase;
    margin-bottom: 1.5rem;
    width: fit-content;
  }

  .pulse-dot {
    width: 6px; height: 6px;
    background: var(--orange);
    border-radius: 50%;
    animation: blink 2s ease-in-out infinite;
  }

  @keyframes blink {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.2; }
  }

  .college-name {
    font-family: var(--font-body);
    font-size: 13px;
    font-weight: 500;
    color: rgba(255,149,0,0.75);
    letter-spacing: 0.04em;
    text-transform: uppercase;
    margin-bottom: 0.5rem;
    line-height: 1.5;
  }

  .left h1 {
    font-family: var(--font-display);
    font-size: clamp(52px, 6vw, 78px);
    color: var(--text);
    letter-spacing: 2px;
    line-height: 1;
    margin-bottom: 1.25rem;
  }

  .left h1 span {
    background: linear-gradient(135deg, var(--orange), var(--orange2));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }

  .left p {
    font-size: 15px;
    color: var(--muted);
    line-height: 1.7;
    font-weight: 300;
    max-width: 320px;
    margin-bottom: 2.5rem;
  }

  .stats { display: flex; gap: 2rem; }
  .stat-item { display: flex; flex-direction: column; gap: 3px; }
  .stat-num {
    font-family: var(--font-display);
    font-size: 32px;
    color: var(--text);
    letter-spacing: 1px;
    line-height: 1;
  }
  .stat-num span { color: var(--orange); }
  .stat-label {
    font-size: 11px;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: 0.08em;
  }

  /* ── Right panel ── */
  .right {
    width: 460px;
    flex-shrink: 0;
    background: var(--surface);
    border-left: 0.5px solid var(--border);
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    padding: 2rem 2.5rem;
    position: relative;
    overflow-y: auto;
    animation: slideIn 0.5s cubic-bezier(0.22, 1, 0.36, 1) both;
  }

  /* Custom scrollbar */
  .right::-webkit-scrollbar { width: 4px; }
  .right::-webkit-scrollbar-track { background: transparent; }
  .right::-webkit-scrollbar-thumb { background: var(--border); border-radius: 2px; }

  @keyframes slideIn {
    from { opacity: 0; transform: translateX(30px); }
    to   { opacity: 1; transform: translateX(0); }
  }

  .right::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--orange), var(--orange2), transparent);
    flex-shrink: 0;
  }

  .right-header { margin-bottom: 1.25rem; padding-top: 0.5rem; }
  .right-header h2 {
    font-family: var(--font-display);
    font-size: 28px;
    color: var(--text);
    letter-spacing: 1px;
    margin-bottom: 3px;
  }
  .right-header p { font-size: 12px; color: var(--muted); font-weight: 300; }

  .field { display: flex; flex-direction: column; gap: 5px; margin-bottom: 10px; }

  label {
    font-size: 10px;
    font-weight: 500;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: 0.08em;
  }

  .input-wrap { position: relative; }

  .input-icon {
    position: absolute;
    left: 13px;
    top: 50%;
    transform: translateY(-50%);
    width: 15px; height: 15px;
    opacity: 0.3;
    pointer-events: none;
  }

  input[type="text"],
  input[type="email"],
  input[type="password"] {
    background: var(--surface2);
    border: 0.5px solid var(--border);
    border-radius: 8px;
    padding: 9px 12px 9px 38px;
    font-size: 13px;
    font-family: var(--font-body);
    color: var(--text);
    outline: none;
    width: 100%;
    transition: border-color 0.2s, box-shadow 0.2s;
  }

  input::placeholder { color: #333; }

  input:focus {
    border-color: var(--orange);
    box-shadow: 0 0 0 3px rgba(255,98,0,0.12);
  }

  .row { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }

  .btn {
    width: 100%;
    padding: 12px;
    background: linear-gradient(135deg, var(--orange), var(--orange2));
    border: none;
    border-radius: 8px;
    font-family: var(--font-display);
    font-size: 18px;
    letter-spacing: 2px;
    color: #fff;
    cursor: pointer;
    margin-top: 8px;
    transition: opacity 0.2s, transform 0.12s;
  }

  .btn:hover { opacity: 0.9; }
  .btn:active { transform: scale(0.98); }

  .divider {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 1rem 0 0.75rem;
  }
  .divider-line { flex: 1; height: 0.5px; background: var(--border); }
  .divider-text { font-size: 11px; color: #333; text-transform: uppercase; letter-spacing: 0.1em; }

  .login-link { text-align: center; font-size: 13px; color: var(--muted); }
  .login-link a { color: var(--orange); text-decoration: none; font-weight: 500; }
  .login-link a:hover { text-decoration: underline; }

  .toast {
    display: none;
    align-items: center;
    gap: 8px;
    background: rgba(255,98,0,0.08);
    border: 0.5px solid rgba(255,98,0,0.3);
    border-radius: 8px;
    padding: 9px 12px;
    font-size: 12px;
    color: var(--orange2);
    margin-bottom: 12px;
  }
  .toast.show { display: flex; animation: fadeDown 0.3s ease; }

  @keyframes fadeDown {
    from { opacity: 0; transform: translateY(-6px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  .toast-icon {
    width: 16px; height: 16px;
    background: var(--orange);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 9px; color: #fff; flex-shrink: 0;
  }

  /* Section divider label */
  .section-label {
    font-size: 10px;
    font-weight: 500;
    color: rgba(255,98,0,0.5);
    text-transform: uppercase;
    letter-spacing: 0.12em;
    margin: 10px 0 8px;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .section-label::after {
    content: '';
    flex: 1;
    height: 0.5px;
    background: var(--border);
  }

  @media (max-width: 768px) {
    body { flex-direction: column; overflow: auto; }
    .left { padding: 3rem 2rem 2rem; min-height: 40vh; }
    .left::before { font-size: 180px; }
    .right { width: 100%; border-left: none; border-top: 0.5px solid var(--border); padding: 2rem 1.5rem 2.5rem; }
    .stats { gap: 1.5rem; }
    .row { grid-template-columns: 1fr; }
  }
</style>
</head>

<body>

<!-- Left branding panel -->
<div class="left">
  <div class="orb orb-1"></div>
  <div class="orb orb-2"></div>

  <div class="left-tag">
    <span class="pulse-dot"></span>
    Alumni Association
  </div>

  <div class="college-name">University<br>Name</div>

  <h1>Alumni<br><span>Association</span></h1>

  <div class="stats">
    <div class="stat-item">
      <div class="stat-num">12<span>K+</span></div>
      <div class="stat-label">Alumni</div>
    </div>
    <div class="stat-item">
      <div class="stat-num">48<span>+</span></div>
      <div class="stat-label">Batches</div>
    </div>
    <div class="stat-item">
      <div class="stat-num">6<span>K+</span></div>
      <div class="stat-label">Connections</div>
    </div>
  </div>
</div>

<!-- Right register panel -->
<div class="right">

  <div class="right-header">
    <h2>Create Account</h2>
    <p>Join the Alumni Association community today</p>
  </div>

  <div id="toast" class="toast">
    <div class="toast-icon">✓</div>
    <span>Account created! Redirecting to login...</span>
  </div>

  <form action="adduser.php" method="POST">

    <!-- Personal Info -->
    <div class="section-label">Personal Info</div>

    <div class="field">
      <label>PID</label>
      <div class="input-wrap">
        <svg class="input-icon" viewBox="0 0 16 16" fill="none">
          <circle cx="8" cy="5" r="3" stroke="#f0f0f0" stroke-width="1.2"/>
          <path d="M2 13c0-3 2-5 6-5s6 2 6 5" stroke="#f0f0f0" stroke-width="1.2" stroke-linecap="round"/>
        </svg>
        <input type="text" name="Pid" placeholder="Optional">
      </div>
    </div>

    <div class="row">
      <div class="field">
        <label>First Name</label>
        <div class="input-wrap">
          <svg class="input-icon" viewBox="0 0 16 16" fill="none">
            <circle cx="8" cy="5" r="3" stroke="#f0f0f0" stroke-width="1.2"/>
            <path d="M2 13c0-3 2-5 6-5s6 2 6 5" stroke="#f0f0f0" stroke-width="1.2" stroke-linecap="round"/>
          </svg>
          <input type="text" name="firstName" placeholder="John">
        </div>
      </div>

      <div class="field">
        <label>Last Name</label>
        <div class="input-wrap">
          <svg class="input-icon" viewBox="0 0 16 16" fill="none">
            <circle cx="8" cy="5" r="3" stroke="#f0f0f0" stroke-width="1.2"/>
            <path d="M2 13c0-3 2-5 6-5s6 2 6 5" stroke="#f0f0f0" stroke-width="1.2" stroke-linecap="round"/>
          </svg>
          <input type="text" name="lastName" placeholder="Doe">
        </div>
      </div>
    </div>

    <div class="field">
      <label>Email Address</label>
      <div class="input-wrap">
        <svg class="input-icon" viewBox="0 0 16 16" fill="none">
          <rect x="1" y="3" width="14" height="10" rx="2" stroke="#f0f0f0" stroke-width="1.2"/>
          <path d="M1 5.5L8 9.5L15 5.5" stroke="#f0f0f0" stroke-width="1.2"/>
        </svg>
        <input type="text" name="email" placeholder="you@example.com">
      </div>
    </div>

    <!-- Academic Info -->
    <div class="section-label">Academic Info</div>

    <div class="row">
      <div class="field">
        <label>Batch Year</label>
        <div class="input-wrap">
          <svg class="input-icon" viewBox="0 0 16 16" fill="none">
            <rect x="1" y="2" width="14" height="13" rx="2" stroke="#f0f0f0" stroke-width="1.2"/>
            <path d="M1 6h14" stroke="#f0f0f0" stroke-width="1.2"/>
            <path d="M5 1v3M11 1v3" stroke="#f0f0f0" stroke-width="1.2" stroke-linecap="round"/>
          </svg>
          <input type="text" name="batch" placeholder="e.g. 2022">
        </div>
      </div>

      <div class="field">
        <label>Department</label>
        <div class="input-wrap">
          <svg class="input-icon" viewBox="0 0 16 16" fill="none">
            <rect x="1" y="1" width="14" height="14" rx="2" stroke="#f0f0f0" stroke-width="1.2"/>
            <path d="M4 8h8M4 5h5M4 11h6" stroke="#f0f0f0" stroke-width="1.2" stroke-linecap="round"/>
          </svg>
          <input type="text" name="department" placeholder="e.g. Computer Sci">
        </div>
      </div>
      <div class="field">
      <label>Committee</label>
      <div class="input-wrap">
        <svg class="input-icon" viewBox="0 0 16 16" fill="none">
          <circle cx="8" cy="5" r="3" stroke="#f0f0f0" stroke-width="1.2"/>
          <path d="M2 13c0-3 2-5 6-5s6 2 6 5" stroke="#f0f0f0" stroke-width="1.2" stroke-linecap="round"/>
        </svg>
        <input type="text" name="committee" placeholder="Optional">
      </div>
    </div>
    </div>

    <!-- Security -->
    <div class="section-label">Security</div>

    <div class="field">
      <label>Admin Password</label>
      <div class="input-wrap">
        <svg class="input-icon" viewBox="0 0 16 16" fill="none">
          <rect x="3" y="7" width="10" height="7" rx="1.5" stroke="#f0f0f0" stroke-width="1.2"/>
          <path d="M5 7V5a3 3 0 0 1 6 0v2" stroke="#f0f0f0" stroke-width="1.2" stroke-linecap="round"/>
          <circle cx="8" cy="10.5" r="1" fill="#f0f0f0"/>
        </svg>
        <input type="password" name="adminpassword" placeholder="Enter admin key">
      </div>
    </div>

    <div class="row">
      <div class="field">
        <label>Password</label>
        <div class="input-wrap">
          <svg class="input-icon" viewBox="0 0 16 16" fill="none">
            <rect x="3" y="7" width="10" height="7" rx="1.5" stroke="#f0f0f0" stroke-width="1.2"/>
            <path d="M5 7V5a3 3 0 0 1 6 0v2" stroke="#f0f0f0" stroke-width="1.2" stroke-linecap="round"/>
            <circle cx="8" cy="10.5" r="1" fill="#f0f0f0"/>
          </svg>
          <input type="password" name="password" placeholder="••••••••">
        </div>
      </div>

      <div class="field">
        <label>Confirm Password</label>
        <div class="input-wrap">
          <svg class="input-icon" viewBox="0 0 16 16" fill="none">
            <rect x="3" y="7" width="10" height="7" rx="1.5" stroke="#f0f0f0" stroke-width="1.2"/>
            <path d="M5 7V5a3 3 0 0 1 6 0v2" stroke="#f0f0f0" stroke-width="1.2" stroke-linecap="round"/>
            <circle cx="8" cy="10.5" r="1" fill="#f0f0f0"/>
          </svg>
          <input type="password" name="confirmPassword" placeholder="••••••••">
        </div>
      </div>
    </div>

    <button type="submit" class="btn">Create Account</button>

  </form>

  <div class="divider">
    <div class="divider-line"></div>
    <span class="divider-text">Already a member?</span>
    <div class="divider-line"></div>
  </div>

  <p class="login-link">Already have an account? <a href="login.php">Sign in</a></p>

</div>
</body>
</html>