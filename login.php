<?php
session_start();
// If the user is already logged in, redirect to the home page
if (isset($_SESSION['email'])) {
    header('Location: profile.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-YBDL7HG7JM"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-YBDL7HG7JM');
</script>

  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Srishti 2K25 - Login</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@500&family=Poppins:wght@300;500;700&display=swap');

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body, html {
      font-family: 'Poppins', sans-serif;
      background: #0d0d0d;
      height: 100vh;
      overflow: hidden;
      color: #fff;
    }

    canvas#bgParticles {
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      z-index: 0;
      pointer-events: none;
    }

    .container {
      display: flex;
      width: 100%;
      height: 100vh;
      position: relative;
      z-index: 1;
    }

    .left {
      flex: 1;
      background: #141414dd;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 40px;
      border-top-right-radius: 60px;
      border-bottom-right-radius: 60px;
      border-right: 2px solid #ff6f00;
      animation: slideInLeft 1s ease-out;
    }

    .left img {
      max-width: 200px; /* Increased logo size */
      margin-bottom: 20px;
      filter: drop-shadow(0 0 10px #ff6f00aa);
    }

    .left h1 {
      font-family: 'Orbitron', sans-serif;
      color: #ff6f00;
      font-size: 28px;
      text-align: center;
      text-shadow: 0 0 6px #ff6f00aa;
      margin-bottom: 20px;
    }

    .left p {
      color: #ffcc80;
      text-align: center;
      font-size: 16px;
      line-height: 1.5;
      max-width: 400px;
    }

    .right {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      animation: fadeIn 1.2s ease-in;
    }

    .login-box {
      background: #1e1e1edd;
      padding: 40px;
      border-radius: 20px;
      width: 330px;
      box-shadow: 0 0 15px #ff6f00aa, 0 0 30px #ff6f0066;
      border: 1px solid #ff6f00;
      z-index: 2;
    }

    .login-box h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #ff6f00;
      font-family: 'Orbitron', sans-serif;
      text-shadow: 0 0 6px #ff6f00;
    }

    .message {
      padding: 12px 16px;
      border-radius: 8px;
      margin-bottom: 20px;
      font-size: 14px;
      font-weight: 500;
      text-align: center;
      display: none; /* Hidden by default */
    }

    .message.error {
      background: rgba(220, 53, 69, 0.1);
      border: 1px solid rgba(220, 53, 69, 0.3);
      color: #ff6b6b;
      display: block;
    }

    .message.success {
      background: rgba(40, 167, 69, 0.1);
      border: 1px solid rgba(40, 167, 69, 0.3);
      color: #51cf66;
      display: block;
    }

    .input-group {
      margin-bottom: 20px;
    }

    .input-group label {
      display: block;
      font-size: 14px;
      margin-bottom: 6px;
      color: #ffcc80;
    }

    .input-group input {
      width: 100%;
      padding: 10px;
      padding-right: 40px; /* Make space for the icon */
      background: #0d0d0d;
      color: #fff;
      border: 2px solid #ffcc80;
      border-radius: 8px;
      transition: 0.3s;
    }

    .input-group input:focus {
      border-color: #ff6f00;
      outline: none;
      box-shadow: 0 0 5px #ff6f00aa;
    }

    /* Styles for password wrapper and toggle icon */
    .password-wrapper {
        position: relative;
    }

    #togglePassword {
        position: absolute;
        top: 50%;
        right: 15px;
        transform: translateY(-50%);
        cursor: pointer;
        color: #fbb54bff;
    }

    .btn {
      width: 100%;
      padding: 12px;
      background: #ff6f00;
      border: none;
      color: white;
      font-weight: bold;
      border-radius: 8px;
      cursor: pointer;
      transition: 0.3s;
      box-shadow: 0 0 8px #ff6f00cc;
      font-size: 16px;
    }

    .btn:hover {
      background: #ff9100;
      box-shadow: 0 0 12px #ff9100cc;
    }

    .btn:disabled {
      background: #666;
      cursor: not-allowed;
      box-shadow: none;
    }

    .signup-link {
      text-align: center;
      margin-top: 20px;
      font-size: 14px;
      color: #ffcc80;
    }

    .signup-link a {
      color: #ff6f00;
      text-decoration: none;
      font-weight: 500;
    }

    .signup-link a:hover {
      text-decoration: underline;
    }

    @keyframes slideInLeft {
      from { transform: translateX(-100px); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }

    @keyframes fadeIn {
      from { transform: scale(0.9); opacity: 0; }
      to { transform: scale(1); opacity: 1; }
    }

    @media (max-width: 768px) {
      .container {
        flex-direction: column;
        overflow-y: auto;
      }

      .left {
        flex: 0.5; /* Adjusted flex for better mobile view */
        border-radius: 0;
        border-right: none;
        border-bottom: 2px solid #ff6f00;
        padding: 20px;
      }
      
      .left img { max-width: 150px; }
      .left h1 { font-size: 24px; }
      .left p { font-size: 14px; }


      .right {
        flex: 0.5;
        padding: 20px 0;
      }

      .login-box {
        width: 90%;
        max-width: 320px;
        padding: 30px 25px;
      }
    }
  </style>
</head>
<body>

  <canvas id="bgParticles"></canvas>

  <div class="container">
    <div class="left">
      <img src="assets/sristi.png" alt="Srishti 2K25 Logo" onerror="this.style.display='none'">
      <h1>Srishti 2K25</h1>
      <p>Welcome back to PSG College of Technology's premier tech festival. Sign in to access your dashboard and participate in exciting events.</p>
    </div>

    <div class="right">
      <div class="login-box">
        <h2>Login</h2>
        
        <div id="messageBox" class="message"></div>

        <form id="loginForm" method="post">
          <div class="input-group">
            <label for="email">Email Address</label>
            <input type="email" name="email" id="email" required />
          </div>
          <div class="input-group">
            <label for="password">Password</label>
            <div class="password-wrapper">
              <input type="password" name="password" id="password" required />
              <i class="fas fa-eye" id="togglePassword"></i>
            </div>
          </div>
          <button type="submit" class="btn" id="loginBtn">Login</button>
        </form>

        <div class="signup-link">
          Don't have an account? <a href="signup.php">Sign Up</a>
        </div>
      </div>
    </div>
  </div>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script>
    // White floating particles script
    const canvas = document.getElementById('bgParticles');
    const ctx = canvas.getContext('2d');
    let particles = [];

    function resizeCanvas() {
      canvas.width = window.innerWidth;
      canvas.height = window.innerHeight;
    }

    window.addEventListener('resize', resizeCanvas);
    resizeCanvas();

    function createParticles(count) {
      particles = [];
      for (let i = 0; i < count; i++) {
        particles.push({
          x: Math.random() * canvas.width,
          y: Math.random() * canvas.height,
          r: Math.random() * 1.5 + 0.5,
          dx: (Math.random() - 0.5) * 0.5,
          dy: (Math.random() - 0.5) * 0.5
        });
      }
    }

    function drawParticles() {
      if (!ctx) return;
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      ctx.fillStyle = 'white';
      for (let p of particles) {
        ctx.beginPath();
        ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
        ctx.fill();
        p.x += p.dx;
        p.y += p.dy;

        if (p.x < 0 || p.x > canvas.width) p.dx *= -1;
        if (p.y < 0 || p.y > canvas.height) p.dy *= -1;
      }
      requestAnimationFrame(drawParticles);
    }

    createParticles(100);
    drawParticles();

    // AJAX form submission and password toggle
    $(document).ready(function() {
        // Password toggle functionality
        $("#togglePassword").on('click', function() {
            const passwordField = $("#password");
            const fieldType = passwordField.attr('type');

            if (fieldType === 'password') {
                passwordField.attr('type', 'text');
                $(this).removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                passwordField.attr('type', 'password');
                $(this).removeClass('fa-eye-slash').addClass('fa-eye');
            }
        });

        // AJAX Login form submission
        $("#loginForm").on('submit', function(e) {
            e.preventDefault();
            
            const email = $("#email").val();
            const password = $("#password").val();
            const messageBox = $("#messageBox");

            if (!email || !password) {
                messageBox.text("Please fill in all fields.").removeClass('success').addClass('error');
                return;
            }

            $.ajax({
                type: "POST",
                url: "./pcheck.php", // Your backend script for checking credentials
                data: { email: email, password: password },
                
                beforeSend: function() {
                    $("#loginBtn").text("Logging in...").prop("disabled", true);
                    messageBox.hide();
                },
                success: function(response) {
                    const res = response.trim();
                    if (res === 'true') {
                        messageBox.text('Login successful! Redirecting...').removeClass('error').addClass('success').show();
                        setTimeout(function() {
                            window.location.href = "profile.php";
                        }, 1500);
                    } else if (res === 'pass') {
                        messageBox.text('Invalid password.').removeClass('success').addClass('error').show();
                    } else if (res === 'false') {
                        messageBox.text('Email not found.').removeClass('success').addClass('error').show();
                    } else {
                        messageBox.text('An unknown error occurred.').removeClass('success').addClass('error').show();
                    }
                },
                error: function() {
                    messageBox.text('Server error. Please try again later.').removeClass('success').addClass('error').show();
                },
                complete: function() {
                    // Re-enable button unless redirecting
                    if ($("#messageBox").hasClass('error')) {
                       $("#loginBtn").text("Login").prop("disabled", false);
                    }
                }
            });
        });
    });
  </script>
</body>
</html>