<?php session_start();
include('dbcon.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Perfect Gym — Staff Login</title>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <link rel="stylesheet" href="css/bootstrap-responsive.min.css" />
    <link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
    <link href='https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@600;700;800&display=swap' rel='stylesheet'>
    <style>
      *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
      :root {
        --accent-start: #f59e0b; --accent-end: #ef4444;
        --accent-glow: rgba(245,158,11,0.4);
        --border: rgba(255,255,255,0.1);
        --text-primary: #f1f5f9; --text-secondary: #94a3b8; --text-muted: #64748b;
        --ease: cubic-bezier(0.4,0,0.2,1);
      }
      html, body { height: 100%; font-family: 'Inter', sans-serif; -webkit-font-smoothing: antialiased; }
      body {
        background: #120c03;
        background-image:
          radial-gradient(ellipse 60% 50% at 20% 20%, rgba(245,158,11,0.12) 0%, transparent 70%),
          radial-gradient(ellipse 50% 40% at 80% 80%, rgba(239,68,68,0.1) 0%, transparent 70%);
        display: flex; align-items: center; justify-content: center;
        min-height: 100vh; padding: 24px; margin-top: 0 !important;
      }

      .particles { position: fixed; inset: 0; pointer-events: none; overflow: hidden; z-index: 0; }
      .particle {
        position: absolute; width: 2px; height: 2px;
        background: rgba(245,158,11,0.6); border-radius: 50%;
        animation: float 8s infinite ease-in-out;
      }
      .particle:nth-child(1){ left:10%;top:20%;animation-delay:0s; }
      .particle:nth-child(2){ left:20%;top:60%;animation-delay:1.5s;width:3px;height:3px; }
      .particle:nth-child(3){ left:40%;top:80%;animation-delay:3s;background:rgba(239,68,68,0.6); }
      .particle:nth-child(4){ left:70%;top:15%;animation-delay:2s; }
      .particle:nth-child(5){ left:85%;top:50%;animation-delay:0.5s;width:3px;height:3px;background:rgba(239,68,68,0.5); }
      .particle:nth-child(6){ left:55%;top:35%;animation-delay:4s; }
      @keyframes float{0%,100%{transform:translateY(0)scale(1);opacity:.6}50%{transform:translateY(-20px)scale(1.2);opacity:1}}

      .login-wrapper { position: relative; z-index: 1; width: 100%; max-width: 420px; }
      .login-card {
        background: rgba(20,14,4,0.85);
        backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px);
        border: 1px solid var(--border); border-radius: 14px;
        box-shadow: 0 24px 64px rgba(0,0,0,0.6), 0 0 0 1px rgba(255,255,255,0.04);
        overflow: hidden;
        animation: slideUp 0.5s var(--ease) both;
      }
      @keyframes slideUp{from{opacity:0;transform:translateY(30px)}to{opacity:1;transform:translateY(0)}}

      .card-banner {
        background: linear-gradient(135deg, var(--accent-start), var(--accent-end));
        padding: 28px; position: relative; overflow: hidden;
      }
      .card-banner::before { content:''; position:absolute; top:-40px; right:-40px; width:140px; height:140px; background:rgba(255,255,255,0.08); border-radius:50%; }
      .card-banner::after  { content:''; position:absolute; bottom:-30px; left:-20px; width:100px; height:100px; background:rgba(255,255,255,0.05); border-radius:50%; }
      .banner-icon { width:48px; height:48px; background:rgba(255,255,255,0.2); border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:22px; color:#fff; margin-bottom:12px; position:relative; z-index:1; }
      .banner-title { font-family:'Poppins',sans-serif; font-size:20px; font-weight:700; color:#fff; position:relative; z-index:1; margin:0; }
      .banner-sub { font-size:12.5px; color:rgba(255,255,255,0.75); margin-top:3px; position:relative; z-index:1; }

      .card-body { padding: 28px; }
      .alert-modern { border-radius:8px; padding:12px 16px; margin-bottom:18px; font-size:13px; border:none; display:flex; align-items:center; gap:10px; }
      .alert-modern.danger { background:rgba(239,68,68,0.15); color:#fca5a5; border-left:3px solid #ef4444; }
      .alert-close { margin-left:auto; background:none; border:none; color:inherit; cursor:pointer; font-size:16px; opacity:0.6; }
      .alert-close:hover { opacity:1; }

      .form-group { margin-bottom: 18px; }
      .form-group label { display:block; font-size:11px; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.05em; margin-bottom:7px; }
      .input-wrapper { position:relative; }
      .input-icon { position:absolute; left:13px; top:50%; transform:translateY(-50%); color:var(--text-muted); font-size:13px; pointer-events:none; transition:color 0.22s; }
      .form-input {
        width:100%; padding:11px 14px 11px 40px;
        background:rgba(255,255,255,0.06); border:1px solid rgba(255,255,255,0.1); border-radius:8px;
        color:var(--text-primary); font-size:13px; font-family:'Inter',sans-serif;
        transition:border-color 0.22s,box-shadow 0.22s,background 0.22s; outline:none;
      }
      .form-input::placeholder { color:var(--text-muted); }
      .form-input:focus { border-color:var(--accent-start); box-shadow:0 0 0 3px var(--accent-glow); background:rgba(255,255,255,0.09); }
      .input-wrapper:focus-within .input-icon { color:var(--accent-start); }

      .btn-login {
        width:100%; padding:13px;
        background:linear-gradient(135deg,var(--accent-start),var(--accent-end));
        border:none; border-radius:8px; cursor:pointer;
        color:#fff; font-size:14px; font-weight:600; font-family:'Inter',sans-serif;
        transition:all 0.22s var(--ease); box-shadow:0 4px 16px var(--accent-glow);
        position:relative; overflow:hidden; margin-top:6px;
      }
      .btn-login::before { content:''; position:absolute; inset:0; background:linear-gradient(135deg,rgba(255,255,255,0.15),transparent); opacity:0; transition:opacity 0.22s; }
      .btn-login:hover { transform:translateY(-2px); box-shadow:0 8px 24px var(--accent-glow); }
      .btn-login:hover::before { opacity:1; }

      .portal-links { display:flex; justify-content:space-between; margin-top:20px; padding-top:18px; border-top:1px solid var(--border); }
      .portal-link { display:flex; align-items:center; gap:6px; padding:6px 14px; border-radius:999px; background:rgba(255,255,255,0.05); border:1px solid var(--border); font-size:12px; font-weight:500; color:var(--text-secondary); text-decoration:none; transition:all 0.22s; }
      .portal-link:hover { background:rgba(255,255,255,0.09); color:var(--text-primary); border-color:rgba(255,255,255,0.18); }

      .card-footer-note { text-align:center; padding:14px; background:rgba(0,0,0,0.2); font-size:11.5px; color:var(--text-muted); border-top:1px solid var(--border); }
    </style>
</head>
<body>
  <div class="particles">
    <div class="particle"></div><div class="particle"></div>
    <div class="particle"></div><div class="particle"></div>
    <div class="particle"></div><div class="particle"></div>
  </div>

  <div class="login-wrapper">
    <div class="login-card">
      <div class="card-banner">
        <div class="banner-icon"><i class="fas fa-briefcase"></i></div>
        <h1 class="banner-title">Staff Portal</h1>
        <p class="banner-sub">Perfect Gym — Staff sign in</p>
      </div>

      <div class="card-body">
        <?php
          if (isset($_POST['login'])) {
            $username = mysqli_real_escape_string($con, $_POST['user']);
            $password = md5(mysqli_real_escape_string($con, $_POST['pass']));
            $query    = mysqli_query($con, "SELECT * FROM staffs WHERE password='$password' and username='$username'");
            $row      = mysqli_fetch_array($query);
            $num_row  = mysqli_num_rows($query);
            if ($num_row > 0) {
              $_SESSION['user_id'] = $row['user_id'];
              echo "<script>window.location.href='staff-pages/index.php';</script>";
              exit;
            } else {
              echo "<div class='alert-modern danger'><i class='fas fa-exclamation-circle'></i>Invalid username or password.<button class='alert-close' onclick='this.parentElement.remove()'>&times;</button></div>";
            }
          }
        ?>
        <form method="POST" action="#">
          <div class="form-group">
            <label>Username</label>
            <div class="input-wrapper">
              <input type="text" name="user" class="form-input" placeholder="Staff username" required />
              <i class="fas fa-user input-icon"></i>
            </div>
          </div>
          <div class="form-group">
            <label>Password</label>
            <div class="input-wrapper">
              <input type="password" name="pass" class="form-input" placeholder="Staff password" required />
              <i class="fas fa-lock input-icon"></i>
            </div>
          </div>
          <button type="submit" name="login" class="btn-login">
            <i class="fas fa-sign-in-alt" style="margin-right:8px;"></i>Sign In as Staff
          </button>
        </form>
        <div class="portal-links">
          <a href="../index.php"      class="portal-link"><i class="fas fa-shield-alt"></i> Admin Login</a>
          <a href="../customer"        class="portal-link"><i class="fas fa-user"></i> Customer Login</a>
        </div>
      </div>
      <div class="card-footer-note">&copy; <?php echo date("Y"); ?> Perfect Gym Management System</div>
    </div>
  </div>

  <script src="js/jquery.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
</body>
</html>
