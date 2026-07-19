<?php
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
  <title>SRiSHTi 2K25 - Register Now</title>
  <link rel="icon" sizes="32x32" href="./assets/SRiSHTi-logo.png">

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: #000;
      min-height: 100vh;
      overflow-x: hidden;
      color: #fff;
      line-height: 1.6;
    }

    /* Particle Background */
    .particles-bg {
      position: fixed;
      width: 100vw;
      height: 100vh;
      overflow: hidden;
      z-index: -1;
    }

    .particle {
      position: absolute;
      width: 3px;
      height: 3px;
      background: white;
      border-radius: 50%;
      opacity: 0.7;
      animation: floatUp linear infinite;
    }

    @keyframes floatUp {
      0% {
        transform: translateY(0) scale(1);
        opacity: 0.8;
      }
      100% {
        transform: translateY(-100vh) scale(0.5);
        opacity: 0;
      }
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 40px 20px;
      position: relative;
      z-index: 1;
    }

    .signup-wrapper {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 40px;
      align-items: center;
      min-height: 90vh;
    }

    .left-section {
      text-align: center;
      padding: 40px 20px;
    }

    .logo {
      margin-bottom: 40px;
    }

    .logo img {
      max-width: 320px;
      height: auto;
      /* Fallback for missing image */
      background: #222;
      border-radius: 8px;
    }

    .welcome-text {
      margin-bottom: 30px;
    }

    .welcome-title {
      font-size: 3.5em;
      font-weight: 700;
      background: linear-gradient(135deg, #ff6b35, #00bfff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 20px;
      line-height: 1.2;
    }

    .welcome-subtitle {
      font-size: 1.3em;
      color: #888;
      font-weight: 400;
      margin-bottom: 10px;
    }

    .welcome-description {
      font-size: 1.1em;
      color: #aaa;
      font-weight: 300;
      max-width: 500px;
      margin: 0 auto;
    }

    .right-section {
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .signup-card {
      background: #111;
      border-radius: 20px;
      padding: 40px;
      border: 1px solid #333;
      width: 100%;
      max-width: 500px;
      animation: slideInUp 1s ease-out;
    }

    @keyframes slideInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .signup-header {
      text-align: center;
      margin-bottom: 30px;
    }

    .signup-title {
      font-size: 2em;
      font-weight: 600;
      color: #fff;
      margin-bottom: 8px;
    }

    .signup-subtitle {
      font-size: 1em;
      color: #888;
      font-weight: 400;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 15px;
    }

    .form-label {
      display: block;
      font-size: 0.9em;
      color: #ff6b35;
      font-weight: 500;
      margin-bottom: 8px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .form-input {
      width: 100%;
      padding: 12px 16px;
      background: #1a1a1a;
      border: 1px solid #2a2a2a;
      border-radius: 8px;
      color: #fff;
      font-size: 1em;
      font-family: 'Inter', sans-serif;
      font-weight: 400;
      transition: all 0.2s ease;
    }

    .form-input:focus {
      outline: none;
      border-color: #ff6b35;
      background: #222;
    }

    .form-input::placeholder {
      color: #666;
    }

    .checkbox-group {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      margin-bottom: 25px;
    }

    .checkbox-input {
      margin-top: 2px;
      accent-color: #ff6b35;
    }

    .checkbox-label {
      font-size: 0.9em;
      color: #ccc;
      font-weight: 400;
      line-height: 1.4;
    }

    .checkbox-label a {
      color: #00bfff;
      text-decoration: none;
      font-weight: 500;
    }

    .checkbox-label a:hover {
      text-decoration: underline;
    }

    .radio-group {
      display: flex;
      gap: 20px;
      margin-bottom: 15px;
      flex-wrap: wrap;
    }

    .radio-item {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .radio-input {
      accent-color: #ff6b35;
    }

    .radio-label {
      font-size: 0.9em;
      color: #ccc;
      cursor: pointer;
    }

    .submit-btn {
      width: 100%;
      padding: 14px;
      background: linear-gradient(135deg, #ff6b35, #00bfff);
      border: none;
      border-radius: 8px;
      color: #000;
      font-size: 1.1em;
      font-weight: 600;
      font-family: 'Inter', sans-serif;
      cursor: pointer;
      transition: all 0.2s ease;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .submit-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(255, 107, 53, 0.3);
    }

    .submit-btn:active {
      transform: translateY(0);
    }

    .submit-btn:disabled {
      opacity: 0.6;
      cursor: not-allowed;
      transform: none;
      box-shadow: none;
    }

    .login-link {
      text-align: center;
      margin-top: 25px;
      font-size: 0.9em;
      color: #888;
    }

    .login-link a {
      color: #00bfff;
      text-decoration: none;
      font-weight: 500;
    }

    .login-link a:hover {
      text-decoration: underline;
    }

    .events-preview {
      margin-top: 40px;
      text-align: center;
    }

    .events-preview-title {
      font-size: 1.5em;
      font-weight: 600;
      color: #fff;
      margin-bottom: 20px;
    }

    .events-list {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 15px;
      font-family: 'JetBrains Mono', monospace;
    }

    .event-item {
      background: #1a1a1a;
      padding: 12px;
      border-radius: 8px;
      border: 1px solid #2a2a2a;
      font-size: 0.9em;
      font-weight: 500;
      color: #ccc;
      transition: all 0.2s ease;
    }

    .event-item:hover {
      border-color: #ff6b35;
      color: #fff;
    }

    .event-item:nth-child(even) {
      border-left: 3px solid #00bfff;
    }

    .event-item:nth-child(odd) {
      border-left: 3px solid #ff6b35;
    }

    .password-requirements {
      font-size: 0.8em;
      color: #aaa;
      margin-top: 8px;
      line-height: 1.4;
    }

    .alert {
      padding: 12px;
      border-radius: 8px;
      margin-bottom: 20px;
      font-size: 0.9em;
      text-align: center;
    }

    .alert-success {
      background: rgba(34, 197, 94, 0.1);
      border: 1px solid rgba(34, 197, 94, 0.3);
      color: #22c55e;
    }

    .alert-danger, .alert-error {
      background: rgba(239, 68, 68, 0.1);
      border: 1px solid rgba(239, 68, 68, 0.3);
      color: #ef4444;
    }

    .alert-info {
      background: rgba(59, 130, 246, 0.1);
      border: 1px solid rgba(59, 130, 246, 0.3);
      color: #3b82f6;
    }

    @media (max-width: 1024px) {
      .signup-wrapper {
        grid-template-columns: 1fr;
        gap: 30px;
      }
      .left-section { order: 2; }
      .right-section { order: 1; }
      .welcome-title { font-size: 2.5em; }
      .events-list { grid-template-columns: 1fr; }
    }

    @media (max-width: 768px) {
      .container { padding: 20px 15px; }
      .signup-card { padding: 30px 25px; }
      .form-row { grid-template-columns: 1fr; }
      .welcome-title { font-size: 2em; }
      .logo img { max-width: 250px; }
      .radio-group { flex-direction: column; gap: 15px; }
    }
  </style>
</head>
<body>

  <!-- Particle Background -->
  <div class="particles-bg" id="particles-container"></div>

  <!-- Main Content -->
  <div class="container">
    <div class="signup-wrapper">
      <!-- Left Section -->
      <div class="left-section">
        <div class="logo">
          <img src="assets/sristi.png" alt="Srishti 2K25 Logo" onerror="this.style.display='none'">
        </div>
        
        <div class="welcome-text">
         <!-- <h1 class="welcome-title">Join Srishti 2K25</h1> -->
          <p class="welcome-subtitle">Unleash the Talent Within</p>
          <p class="welcome-description">
            Going by the phrase 'Unleash the Talent Within', SRiSHTi brings out crème de la crème of the students community through a diverse variety of events.
          </p>
        </div>

        <div class="events-preview">
          <h3 class="events-preview-title">Featured Events</h3>
          <div class="events-list">
            <div class="event-item">Technical Events</div>
            <div class="event-item">Non Technical Events</div>
            <div class="event-item">Project EXPO</div>
            <div class="event-item">Paper Presentation</div>
            <div class="event-item">Flagship Events</div>
            <div class="event-item">Workshops</div>
            <div class="event-item">Robotics Challenge</div>
            <div class="event-item">Gaming Events</div>
          </div>
        </div>
      </div>

      <!-- Right Section -->
      <div class="right-section">
        <div class="signup-card">
          <div class="signup-header">
            <h2 class="signup-title">Create Account</h2>
            <p class="signup-subtitle">Empower your future with us</p>
          </div>

          <!-- Message containers -->
          <div id="success_msg"></div>
          <div id="err_msg"></div>

          <form id="supForm">
            <div class="form-group">
              <label class="form-label" for="name">Full Name</label>
              <input type="text" id="name" name="name" class="form-input" placeholder="John Doe" required>
            </div>

            <div class="form-group">
              <label class="form-label" for="email">Email Address</label>
              <input type="email" id="email" name="email" class="form-input" placeholder="john.doe@example.com" required>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label class="form-label" for="createpassword">Create Password</label>
                <div style="position: relative;">
                  <input type="password" id="createpassword" name="createpassword" class="form-input" required style="padding-right: 45px;">
                  <span onclick="toggleP()" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #888; font-size: 1.2em;">
                    <i class="fa fa-eye" id="togglePasswordIcon"></i>
                  </span>
                </div>
                <div class="password-requirements">
                  Must be 8+ characters with uppercase, lowercase, number & special character.
                </div>
              </div>
              <div class="form-group">
                <label class="form-label" for="confirmpassword">Confirm Password</label>
                <div style="position: relative;">
                  
                  <input type="password" id="confirmpassword" name="confirmpassword" class="form-input" required style="padding-right: 45px;">
                  <span onclick="toggleCP()" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #888; font-size: 1.2em;">
                    <i class="fa fa-eye" id="toggleConfirmPasswordIcon"></i>
                  </span>
                  
                </div>
                <div class="password-requirements">
                  Please do not forget your Password
                </div>
              </div>
            </div>

            <div class="form-group">
              <label class="form-label" for="phone">Mobile Number</label>
              <input type="tel" id="phone" name="phone" class="form-input" placeholder="9876543210" maxlength="10" required>
            </div>

            <div class="form-group">
              <label class="form-label" for="depart">Department</label>
              <input type="text" id="depart" name="depart" class="form-input" placeholder="Enter your department (as per ID card)" required>
            </div>

            <div class="form-group">
              <label class="form-label">College</label>
              <div class="radio-group">
                <div class="radio-item">
                  <input type="radio" id="cgcheck" name="cgcheck" value="PSG CT" class="radio-input">
                  <label for="cgcheck" class="radio-label">PSG CT</label>
                </div>
                <div class="radio-item">
                  <input type="radio" id="cgcheck1" name="cgcheck" value="PSG iTECH" class="radio-input">
                  <label for="cgcheck1" class="radio-label">PSG iTECH</label>
                </div>
                <div class="radio-item">
                  <input type="radio" id="cgcheck2" name="cgcheck" value="" class="radio-input">
                  <label for="cgcheck2" class="radio-label">Other</label>
                </div>
              </div>
            </div>

            <div class="form-group">
              <label class="form-label" for="cgname">College Name</label>
              <input type="text" id="cgname" name="cgname" class="form-input" placeholder="Enter your college name (as per ID card)" required>
            </div>

            <div class="form-group">
              <label class="form-label">Gender</label>
              <div class="radio-group">
                <div class="radio-item">
                  <input type="radio" id="gcheck" name="gcheck" value="MALE" class="radio-input" required>
                  <label for="gcheck" class="radio-label">Male</label>
                </div>
                <div class="radio-item">
                  <input type="radio" id="gcheck1" name="gcheck" value="FEMALE" class="radio-input" required>
                  <label for="gcheck1" class="radio-label">Female</label>
                </div>
              </div>
            </div>

            <!-- Accommodation is now always visible -->
            <div class="form-group" id="accommodation-group">
              <label class="form-label">Accommodation (Offline Payment)</label>
              <div class="radio-group">
                <div class="radio-item">
                  <input type="radio" id="accomodation_yes" name="accomodation" value="Yes" class="radio-input">
                  <label for="accomodation_yes" class="radio-label">Yes</label>
                </div>
                <div class="radio-item">
                  <input type="radio" id="accomodation_no" name="accomodation" value="No" class="radio-input" checked>
                  <label for="accomodation_no" class="radio-label">No</label>
                </div>
              </div>
            </div>

            <div class="checkbox-group">
              <input type="checkbox" id="checkbox" name="checkbox" class="checkbox-input" required>
              <label class="checkbox-label" for="checkbox">
                I here by acknowledge that the information provided was true to my knowledge.
              </label>
            </div>

            <button type="submit" class="submit-btn">Register Now</button>
          </form>

          <div class="login-link">
            Already have an account? <a href="login.php">Sign In</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- JS to Create Particles -->
  <script>
    // Particle generation
    const container = document.getElementById('particles-container');
    const particleCount = 100;
    for (let i = 0; i < particleCount; i++) {
      const particle = document.createElement('div');
      particle.className = 'particle';
      particle.style.left = Math.random() * 100 + 'vw';
      particle.style.top = Math.random() * 100 + 'vh';
      particle.style.animationDuration = (5 + Math.random() * 10) + 's';
      particle.style.opacity = Math.random();
      container.appendChild(particle);
    }

    $(document).ready(function() {
        // Function to show messages
        function showMessage(message, type = 'danger') {
            const container = type === 'success' ? $('#success_msg') : $('#err_msg');
            const otherContainer = type === 'success' ? $('#err_msg') : $('#success_msg');
            container.html('<div class="alert alert-' + type + '"><strong>' + message + '</strong></div>');
            otherContainer.html('');
        }

        // College radio button handlers
        $('input[name="cgcheck"]').on('click', function() {
            const value = $(this).val();
            if (value === "PSG CT") {
                $("#cgname").val("PSG College of Technology").prop("readonly", true);
            } else if (value === "PSG iTECH") {
                $("#cgname").val("PSG Institute of Technology").prop("readonly", true);
            } else {
                $('#cgname').val("").prop("readonly", false);
            }
        });
        
        // --- ACCOMMODATION LOGIC ---
        // The logic to hide/show accommodation based on gender has been removed.
        // The accommodation section is now always visible by default in the HTML.
        // No specific JavaScript is needed to manage its visibility anymore.

        // Submit form data via Ajax
        $("#supForm").on('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            // --- VALIDATION ---
            const name = formData.get('name');
            const email = formData.get('email');
            const password = formData.get('createpassword');
            const confirmPassword = formData.get('confirmpassword');
            const phone = formData.get('phone');
            const department = formData.get('depart');
            const cgname = formData.get('cgname');
            const gender = formData.get('gcheck');
            const checkbox = formData.get('checkbox');

            $('#success_msg, #err_msg').html(''); // Clear previous messages

            if (!name || !email || !password || !confirmPassword || !phone || !department || !cgname || !gender) {
                showMessage('Please fill in all required fields.');
                return;
            }
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                showMessage('Please enter a valid email address.');
                return;
            }
            if (!/^\d{10}$/.test(phone)) {
                showMessage('Mobile number must be exactly 10 digits.');
                return;
            }
            if (password !== confirmPassword) {
                showMessage('Passwords do not match.');
                return;
            }
            // Password complexity validation (as per backend)
            if (password.length < 8 || !/[A-Z]/.test(password) || !/[a-z]/.test(password) || !/[0-9]/.test(password) || !/[\'^£$%&*()}{@#~?><>,|=_+¬-]/.test(password)) {
                 showMessage('Password must be 8+ characters and include uppercase, lowercase, a number, and a special character.');
                 return;
            }
            if (cgname.length <= 4) {
                showMessage('Please enter your full college name.');
                return;
            }
            if (!checkbox) {
                showMessage('You must agree to the terms and conditions.');
                return;
            }

            // --- AJAX SUBMISSION ---
            $.ajax({
                type: 'POST',
                url: './modules/add_user.php', // This URL should point to your PHP script
                data: formData,
                contentType: false,
                cache: false,
                processData: false,

                beforeSend: function() {
                    $('.submit-btn').prop("disabled", true).html('Registering...');
                    showMessage('Processing registration...', 'info');
                },

                success: function(response) {
                    // Based on add_user.php, it returns a simple string.
                    if (response.includes('Registered Successfully')) {
                        $('#supForm')[0].reset();
                        $("#cgname").prop("readonly", false);
                        showMessage('Registration successful! Welcome to Srishti 2K25!', 'success');
                        
                        setTimeout(function() {
                            window.location.href = "login.php"; // Redirect on success
                        }, 2000);
                    } else {
                        // Display whatever error message the backend sends
                        showMessage(response, 'danger');
                    }
                },

                error: function(xhr, status, error) {
                    showMessage('An unexpected error occurred. Please try again.', 'danger');
                    console.error('AJAX Error:', error);
                },

                complete: function() {
                    $('.submit-btn').prop("disabled", false).html('Register Now');
                }
            });
        });
    });

    // Password visibility toggle functions
    function toggleP() {
        var x = document.getElementById("createpassword");
        var icon = document.getElementById("togglePasswordIcon");
        if (x.type === "password") {
            x.type = "text";
            icon.classList.replace("fa-eye", "fa-eye-slash");
        } else {
            x.type = "password";
            icon.classList.replace("fa-eye-slash", "fa-eye");
        }
    }

    function toggleCP() {
        var y = document.getElementById("confirmpassword");
        var icon = document.getElementById("toggleConfirmPasswordIcon");
        if (y.type === "password") {
            y.type = "text";
            icon.classList.replace("fa-eye", "fa-eye-slash");
        } else {
            y.type = "password";
            icon.classList.replace("fa-eye-slash", "fa-eye");
        }
    }
  </script>
</body>
</html>
