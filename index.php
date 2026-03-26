<?php session_start();
 include('dbcon.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Perfect Gym — Admin Login</title>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <link rel="stylesheet" href="css/bootstrap-responsive.min.css" />
    <link href="font-awesome/css/all.css" rel="stylesheet" />
    <link href="font-awesome/css/fontawesome.css" rel="stylesheet" />
    <link href='https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@600;700;800&display=swap' rel='stylesheet'>
    <style>
      *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
      :root {
        --accent-start: #3b82f6; --accent-end: #06b6d4;
        --accent-glow: rgba(59,130,246,0.4);
        --bg-base: #0b0f1e; --bg-card: rgba(255,255,255,0.05);
        --border: rgba(255,255,255,0.1);
        --text-primary: #f1f5f9; --text-secondary: #94a3b8; --text-muted: #64748b;
        --radius-md: 14px; --radius-sm: 8px; --radius-pill: 999px;
        --ease: cubic-bezier(0.4,0,0.2,1);
      }
      html, body { height: 100%; font-family: 'Inter', sans-serif; -webkit-font-smoothing: antialiased; }
      body {
        background: var(--bg-base);
        background-image:
          radial-gradient(ellipse 60% 50% at 20% 20%, rgba(59,130,246,0.12) 0%, transparent 70%),
          radial-gradient(ellipse 50% 40% at 80% 80%, rgba(6,182,212,0.1) 0%, transparent 70%);
        display: flex; align-items: center; justify-content: center;
        min-height: 100vh; padding: 24px;
        margin-top: 0 !important;
      }

      /* ── Floating particles (purely decorative) ── */
      .particles { position: fixed; inset: 0; pointer-events: none; overflow: hidden; z-index: 0; }
      .particle {
        position: absolute; width: 2px; height: 2px;
        background: rgba(59,130,246,0.6); border-radius: 50%;
        animation: float 8s infinite ease-in-out;
      }
      .particle:nth-child(1)  { left: 10%; top: 20%; animation-delay: 0s; }
      .particle:nth-child(2)  { left: 20%; top: 60%; animation-delay: 1.5s; width: 3px; height: 3px; }
      .particle:nth-child(3)  { left: 40%; top: 80%; animation-delay: 3s; background: rgba(6,182,212,0.6); }
      .particle:nth-child(4)  { left: 70%; top: 15%; animation-delay: 2s; }
      .particle:nth-child(5)  { left: 85%; top: 50%; animation-delay: 0.5s; width: 3px; height: 3px; background: rgba(6,182,212,0.5); }
      .particle:nth-child(6)  { left: 55%; top: 35%; animation-delay: 4s; }
      @keyframes float {
        0%, 100% { transform: translateY(0px) scale(1); opacity: 0.6; }
        50%       { transform: translateY(-20px) scale(1.2); opacity: 1; }
      }

      /* ── Login card ── */
      .login-wrapper { position: relative; z-index: 1; width: 100%; max-width: 420px; }
      .login-card {
        background: rgba(17, 24, 39, 0.8);
        backdrop-filter: blur(24px);
        -webkit-backdrop-filter: blur(24px);
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        box-shadow: 0 24px 64px rgba(0,0,0,0.6), 0 0 0 1px rgba(255,255,255,0.04);
        overflow: hidden;
        animation: slideUp 0.5s var(--ease) both;
      }
      @keyframes slideUp {
        from { opacity: 0; transform: translateY(30px); }
        to   { opacity: 1; transform: translateY(0); }
      }

      /* Banner */
      .card-banner {
        background: linear-gradient(135deg, var(--accent-start), var(--accent-end));
        padding: 30px 28px 26px;
        position: relative; overflow: hidden;
      }
      .card-banner::before {
        content: '';
        position: absolute; top: -40px; right: -40px;
        width: 140px; height: 140px;
        background: rgba(255,255,255,0.08);
        border-radius: 50%;
      }
      .card-banner::after {
        content: '';
        position: absolute; bottom: -30px; left: -20px;
        width: 100px; height: 100px;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
      }
      .banner-icon {
        width: 52px; height: 52px;
        background: rgba(255,255,255,0.2);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 24px; color: #fff;
        margin-bottom: 14px;
        position: relative; z-index: 1;
      }
      .banner-title {
        font-family: 'Poppins', sans-serif;
        font-size: 22px; font-weight: 700;
        color: #fff; line-height: 1.2;
        position: relative; z-index: 1;
        margin: 0;
      }
      .banner-sub { font-size: 13px; color: rgba(255,255,255,0.75); margin-top: 4px; position: relative; z-index: 1; }

      /* Form body */
      .card-body { padding: 28px; }

      /* Alerts */
      .alert-modern {
        border-radius: 8px; padding: 12px 16px; margin-bottom: 20px;
        font-size: 13px; border: none;
        display: flex; align-items: center; gap: 10px;
      }
      .alert-modern.danger { background: rgba(239,68,68,0.15); color: #fca5a5; border-left: 3px solid #ef4444; }
      .alert-modern .alert-close {
        margin-left: auto; background: none; border: none; color: inherit; cursor: pointer; font-size: 16px; opacity: 0.6;
      }
      .alert-modern .alert-close:hover { opacity: 1; }

      /* Input groups */
      .form-group { margin-bottom: 18px; }
      .form-group label { display: block; font-size: 11.5px; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 7px; }
      .input-wrapper { position: relative; }
      .input-icon {
        position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
        color: var(--text-muted); font-size: 14px; pointer-events: none;
        transition: color 0.22s var(--ease);
      }
      .form-input {
        width: 100%; padding: 11px 14px 11px 42px;
        background: rgba(255,255,255,0.06);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 8px;
        color: var(--text-primary); font-size: 13.5px; font-family: 'Inter', sans-serif;
        transition: border-color 0.22s var(--ease), box-shadow 0.22s var(--ease), background 0.22s var(--ease);
        outline: none;
      }
      .form-input::placeholder { color: var(--text-muted); }
      .form-input:focus {
        border-color: var(--accent-start);
        box-shadow: 0 0 0 3px var(--accent-glow);
        background: rgba(255,255,255,0.09);
      }
      .form-input:focus + .input-icon,
      .input-wrapper:focus-within .input-icon { color: var(--accent-start); }

      /* Submit button */
      .btn-login {
        width: 100%; padding: 13px;
        background: linear-gradient(135deg, var(--accent-start), var(--accent-end));
        border: none; border-radius: 8px; cursor: pointer;
        color: #fff; font-size: 14px; font-weight: 600; font-family: 'Inter', sans-serif;
        transition: all 0.22s var(--ease);
        box-shadow: 0 4px 16px var(--accent-glow);
        position: relative; overflow: hidden; margin-top: 8px;
      }
      .btn-login::before {
        content: '';
        position: absolute; inset: 0;
        background: linear-gradient(135deg, rgba(255,255,255,0.15), transparent);
        opacity: 0; transition: opacity 0.22s var(--ease);
      }
      .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 24px var(--accent-glow); }
      .btn-login:hover::before { opacity: 1; }
      .btn-login:active { transform: translateY(0); }

      /* Portal links */
      .portal-links { display: flex; justify-content: space-between; margin-top: 20px; padding-top: 18px; border-top: 1px solid var(--border); }
      .portal-link {
        display: flex; align-items: center; gap: 6px;
        padding: 6px 14px; border-radius: var(--radius-pill);
        background: rgba(255,255,255,0.05);
        border: 1px solid var(--border);
        font-size: 12px; font-weight: 500; color: var(--text-secondary);
        text-decoration: none;
        transition: all 0.22s var(--ease);
      }
      .portal-link:hover { background: rgba(255,255,255,0.09); color: var(--text-primary); border-color: rgba(255,255,255,0.18); }
      .portal-link i { font-size: 11px; }

      /* Footer note */
      .card-footer-note {
        text-align: center; padding: 14px 20px;
        background: rgba(0,0,0,0.2);
        font-size: 11.5px; color: var(--text-muted);
        border-top: 1px solid var(--border);
      }
    </style>
</head>
<body>

  <!-- Decorative particles -->
  <div class="particles">
    <div class="particle"></div><div class="particle"></div>
    <div class="particle"></div><div class="particle"></div>
    <div class="particle"></div><div class="particle"></div>
  </div>

  <div class="login-wrapper">
    <div class="login-card">

      <!-- Banner -->
      <div class="card-banner">
        <div class="banner-icon"><i class="fas fa-dumbbell"></i></div>
        <h1 class="banner-title">Perfect Gym</h1>
        <p class="banner-sub">Admin Portal — Sign in to continue</p>
      </div>

      <!-- Form -->
      <div class="card-body">

        <?php
          if (isset($_POST['login'])) {
            $username = mysqli_real_escape_string($con, $_POST['user']);
            $password = md5(mysqli_real_escape_string($con, $_POST['pass']));
            $query    = mysqli_query($con, "SELECT * FROM admin WHERE password='$password' and username='$username'");
            $row      = mysqli_fetch_array($query);
            $num_row  = mysqli_num_rows($query);
            if ($num_row > 0) {
              $_SESSION['user_id'] = $row['user_id'];
              echo "<script>window.location.href='admin/index.php';</script>";
              exit;
            } else {
              echo "<div class='alert-modern danger'>
                      <i class='fas fa-exclamation-circle'></i>
                      Invalid username or password.
                      <button class='alert-close' onclick='this.parentElement.remove()'>&times;</button>
                    </div>";
            }
          }
        ?>

        <form method="POST" action="#">
          <div class="form-group">
            <label>Username</label>
            <div class="input-wrapper">
              <input type="text" name="user" class="form-input" placeholder="Enter your username" required />
              <i class="fas fa-user input-icon"></i>
            </div>
          </div>
          <div class="form-group">
            <label>Password</label>
            <div class="input-wrapper">
              <input type="password" name="pass" class="form-input" placeholder="Enter your password" required />
              <i class="fas fa-lock input-icon"></i>
            </div>
          </div>
          <button type="submit" name="login" class="btn-login">
            <i class="fas fa-sign-in-alt" style="margin-right:8px;"></i>Sign In as Admin
          </button>
        </form>

        <!-- Portal links -->
        <div class="portal-links">
          <a href="customer/index.php" class="portal-link"><i class="fas fa-user"></i> Customer Login</a>
          <a href="staff/index.php"    class="portal-link"><i class="fas fa-briefcase"></i> Staff Login</a>
        </div>
      </div>

      <div class="card-footer-note">&copy; <?php echo date("Y"); ?> Perfect Gym Management System</div>
    </div>
  </div>

  <script src="js/jquery.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
</body>
</html>
