<?php
session_start();
// If the user is already logged in, redirect them directly to the dashboard
if (isset($_SESSION['admin_user'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SRiSHTi 2k25 | Admin Login</title>
  <link rel="icon" sizes="32x32" href="../assets/SRiSHTi-logo.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Share+Tech+Mono&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    :root {
      --primary: #00ff9d;
      --accent: #00e5ff;
      --bg-dark: #0a0f1e;
      --surface: rgba(17, 24, 39, 0.9);
      --text-primary: #ffffff;
      --text-secondary: #94a3b8;
      --glow: 0 0 20px rgba(0, 255, 157, 0.7);
    }

    body {
      font-family: 'Share Tech Mono', monospace;
      min-height: 100vh;
      background: var(--bg-dark);
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      position: relative;
      color: var(--text-primary);
    }

    /* Hacker grid background */
    body::before {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(to right, rgba(0,255,157,0.1) 1px, transparent 1px),
                  linear-gradient(to bottom, rgba(0,255,157,0.1) 1px, transparent 1px);
      background-size: 40px 40px;
      z-index: -2;
      animation: gridMove 20s linear infinite;
    }

    @keyframes gridMove {
      from { background-position: 0 0; }
      to { background-position: 40px 40px; }
    }

    .login-card {
      width: 100%;
      max-width: 420px;
      background: var(--surface);
      border: 1px solid rgba(0, 255, 157, 0.3);
      border-radius: 16px;
      padding: 2rem;
      box-shadow: var(--glow);
      animation: fadeUp 0.8s ease;
    }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .logo {
      width: 90px;
      height: 90px;
      margin: 0 auto 1rem;
      border: 2px solid var(--primary);
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      color: var(--primary);
      font-size: 1.5rem;
      border-radius: 12px;
      text-shadow: var(--glow);
      animation: pulse 2s infinite ease-in-out;
    }

    @keyframes pulse {
      0%, 100% { box-shadow: 0 0 15px var(--primary); }
      50% { box-shadow: 0 0 25px var(--accent); }
    }

    .login-header h1 {
      font-size: 1.6rem;
      font-weight: 700;
      color: var(--primary);
      text-shadow: var(--glow);
    }

    .login-header p {
      font-size: 0.9rem;
      color: var(--text-secondary);
    }

    .form-label {
      font-weight: 600;
      color: var(--accent);
      font-size: 0.85rem;
      margin-bottom: 0.3rem;
    }

    .form-control, .form-select {
      background: transparent;
      border: 1px solid rgba(0, 255, 157, 0.4);
      color: #fff;
      border-radius: 10px;
      padding: 0.7rem 1rem;
      font-size: 0.95rem;
      transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
      border-color: var(--primary);
      box-shadow: 0 0 15px rgba(0,255,157,0.5);
      background: rgba(0, 0, 0, 0.3);
      outline: none;
      color: #fff;
    }

    .input-icon {
      position: absolute;
      right: 1rem;
      top: 55%;
      transform: translateY(-50%);
      color: var(--accent);
    }

    .btn-login {
      width: 100%;
      padding: 0.85rem;
      font-weight: 600;
      border-radius: 10px;
      border: none;
      background: linear-gradient(135deg, var(--primary), var(--accent));
      color: #000;
      text-transform: uppercase;
      letter-spacing: 1px;
      transition: all 0.3s ease;
    }

    .btn-login:hover {
      transform: translateY(-2px);
      box-shadow: 0 0 25px var(--accent);
    }

    .alert {
      border-radius: 10px;
      font-size: 0.9rem;
      padding: 0.7rem;
    }

    .alert-success { background: rgba(34, 197, 94, 0.1); color: #4ade80; }
    .alert-danger { background: rgba(239, 68, 68, 0.1); color: #f87171; }

    /* Mobile */
    @media (max-width: 640px) {
      .login-card { margin: 1rem; padding: 1.5rem; }
      .logo { width: 70px; height: 70px; font-size: 1.2rem; }
      .login-header h1 { font-size: 1.3rem; }
    }
  </style>
</head>
<body>
  <div class="login-card">
    <div class="login-header text-center">
    <img src="./srishti_logo.png" alt="SRiSHTi 2k25 Logo" class="logo">
      
      <h1>SRiSHTi 2k25</h1>
      <p>Admin Terminal Access</p>
    </div>

    <div id="error-message" class="mb-3"></div>

    <form id="admin-login-form" method="POST">
      <div class="form-group position-relative mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" required>
        <i class="fas fa-user input-icon"></i>
      </div>
      <div class="form-group position-relative mb-3">
  <label class="form-label">Password</label>
  <input type="password" name="password" id="password" class="form-control pe-5" required>
  
  <!-- Toggle button -->
  <button type="button" id="togglePassword" 
          class="btn position-absolute top-50 end-0 translate-middle-y me-3 p-0 text-accent"
          style="background: none; border: none; color: var(--accent);">
    <i class="fas fa-eye"></i>
  </button>
</div>
      <div class="form-group position-relative mb-4">
        <label class="form-label">Designation</label>
        <select name="designation" class="form-select" required>
          <option value="" disabled selected>Select role</option>
          <option value="admin">Admin</option>
          <option value="registration">Registration</option>
        </select>
        <i class="fas fa-chevron-down input-icon"></i>
      </div>
      <button type="submit" id="submit-btn" class="btn-login">
        <i class="fas fa-terminal me-2"></i>Login
      </button>
    </form>
  </div>

    <script>
  const passwordInput = document.getElementById("password");
  const togglePassword = document.getElementById("togglePassword");
  const toggleIcon = togglePassword.querySelector("i");

  togglePassword.addEventListener("click", () => {
    const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
    passwordInput.setAttribute("type", type);

    // Toggle eye / eye-slash icon
    toggleIcon.classList.toggle("fa-eye");
    toggleIcon.classList.toggle("fa-eye-slash");
  });
</script>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#admin-login-form").on('submit', function(e) {
                e.preventDefault();
                $.ajax({
                    type: "POST",
                    url: "login_process.php",
                    data: $(this).serialize(),
                    dataType: 'json',
                    beforeSend: function() {
                        $("#submit-btn").prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Logging in...');
                    },
                    success: function(response) {
                        if (response.status === 'success') {
                            $("#error-message").html('<div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>' + response.message + '</div>');
                            setTimeout(function() {
                                window.location.href = "dashboard.php";
                            }, 1000);
                        } else {
                            $("#error-message").html('<div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i>' + response.message + '</div>');
                        }
                    },
                    error: function() {
                        $("#error-message").html('<div class="alert alert-danger"><i class="fas fa-exclamation-triangle me-2"></i>An unexpected error occurred. Please try again.</div>');
                    },
                    complete: function() {
                        $("#submit-btn").prop('disabled', false).html('<i class="fas fa-sign-in-alt me-2"></i>Login');
                    }
                });
            });

            // Add subtle input animations
            $('.form-control, .form-select').on('focus', function() {
                $(this).parent().addClass('focused');
            }).on('blur', function() {
                $(this).parent().removeClass('focused');
            });
        });
    </script>
    
</body>
</html>