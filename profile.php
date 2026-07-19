<?php
session_start();

include_once './includes/dbh.inc.php'; // Include your database connection

// If the user is not logged in, redirect to the login page
if (!isset($_SESSION['email'])) {
    header('Location: login.php');
    exit;
}
$id = $_SESSION['id'] ?? null;
// Fetch user details from the session
$name = $_SESSION['name'] ?? 'N/A';
$email = $_SESSION['email'] ?? 'N/A';
$mobile = $_SESSION['mobile'] ?? 'N/A';
$department = $_SESSION['depart'] ?? 'N/A';
$college = $_SESSION['cgname'] ?? 'N/A';
$accommodation = $_SESSION['accomodation'] ?? 'N/A';
$genfee_status = $_SESSION['genfee'] ?? 'unpaid';
$srishti_id = $id ? "SRiSHTi25" . $id : 'N/A';


// Fetch registered events, workshops, etc., from the database
$events = [];
$workshops = [];
$paperpres = [];
$flagship = [];

// Fetch from 'events' table
$stmt = $conn->prepare("SELECT event_name FROM events WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $events[] = $row['event_name'];
}
$stmt->close();

// Fetch from 'workshops' table with payment status
$stmt = $conn->prepare("SELECT workshop, fees FROM workshops WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $workshops[] = [
        'name' => $row['workshop'],
        'status' => $row['fees'] // This will be 'paid' or empty
    ];
}
$stmt->close();


// Fetch from 'paperpres' table
$stmt = $conn->prepare("SELECT papers FROM paperpres WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $paperpres[] = $row['papers'];
}
$stmt->close();

// Fetch from 'flagship' table
$stmt = $conn->prepare("SELECT flagname FROM flagship WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $flagship[] = $row['flagname'];
}
$stmt->close();

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Srishti 2K25 - My Profile</title>
  <link rel="icon" sizes="32x32" href="./assets/SRiSHTi-logo.png">
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: #0d0d0d;
      min-height: 100vh;
      color: #fff;
      padding: 20px;
    }

    canvas#bgParticles {
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      z-index: -1;
    }

    .container {
      max-width: 900px;
      margin: 40px auto;
      padding: 40px;
      border-radius: 20px;
      background: rgba(20, 20, 20, 0.8);
      border: 1px solid #ff6f00;
      box-shadow: 0 0 25px rgba(255, 111, 0, 0.3);
      backdrop-filter: blur(10px);
      animation: fadeIn 1s ease-out;
      position: relative;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .profile-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
      flex-wrap: wrap;
      gap: 15px; /* Added gap for buttons */
    }

    .profile-header h2 {
      font-family: 'Orbitron', sans-serif;
      font-size: 2.2em;
      color: #ff6f00;
      text-shadow: 0 0 8px #ff6f00;
    }
    
    .header-buttons {
        display: flex;
        gap: 15px; /* Space between buttons */
    }

    .action-btn, .logout-btn {
      background: #ff6f00;
      color: #fff;
      border: none;
      padding: 10px 20px;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
      text-decoration: none;
      transition: all 0.3s ease;
      text-align: center;
    }
    
    .action-btn {
        background: #333;
        border: 1px solid #ff6f00;
    }

    .action-btn:hover, .logout-btn:hover {
      background: #ff9100;
      box-shadow: 0 0 12px #ff9100cc;
    }
    
    .action-btn:hover {
        background: #ff6f00;
    }

    .grid-container {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 30px;
    }

    .info-card, .events-card, .payment-card {
      background: #1e1e1e;
      padding: 25px;
      border-radius: 15px;
      border-left: 4px solid #ff6f00;
    }

    .card-title {
      font-family: 'Orbitron', sans-serif;
      font-size: 1.4em;
      color: #ffcc80;
      margin-bottom: 20px;
      border-bottom: 1px solid #ff6f00;
      padding-bottom: 10px;
    }

    .info-item {
      margin-bottom: 15px;
      font-size: 1em;
      line-height: 1.6;
    }

    .info-item span {
      font-weight: 600;
      color: #ffcc80;
      display: inline-block;
      width: 140px;
    }

    .event-list {
      list-style: none;
      padding-left: 0;
    }

    .event-item {
      background: #2a2a2a;
      padding: 12px 15px;
      border-radius: 8px;
      margin-bottom: 10px;
      font-weight: 500;
    }
    
    .event-item.workshop-paid {
        border-left: 3px solid #51cf66;
    }
    
    .event-item.workshop-unpaid {
        border-left: 3px solid #ff6b6b;
    }

    .payment-status {
      font-size: 1.1em;
      padding: 15px;
      border-radius: 8px;
      text-align: center;
      font-weight: bold;
    }

    .payment-status.paid {
      background-color: rgba(40, 167, 69, 0.1);
      border: 1px solid rgba(40, 167, 69, 0.3);
      color: #51cf66;
    }

    .payment-status.unpaid {
      background-color: rgba(220, 53, 69, 0.1);
      border: 1px solid rgba(220, 53, 69, 0.3);
      color: #ff6b6b;
    }

    @media (max-width: 768px) {
      .grid-container {
        grid-template-columns: 1fr;
      }
      .profile-header {
        flex-direction: column;
        align-items: flex-start;
      }
      .header-buttons {
          width: 100%;
          display: grid;
          grid-template-columns: 1fr 1fr;
      }
    }
  </style>
</head>
<body>

  <canvas id="bgParticles"></canvas>

  <div class="container">
    <div class="profile-header">
      <h2>My Profile</h2>
      <div class="header-buttons">
        <a href="events.php" class="action-btn">Go to Events</a>
        <a href="logout.php" class="logout-btn">Logout</a>
      </div>
    </div>

    <div class="grid-container">
      <!-- Personal Details -->
      <div class="info-card">
        <h3 class="card-title">Personal Details</h3>
        <div class="info-item"><span>Name:</span> <?php echo htmlspecialchars($name); ?></div>
        <div class="info-item"><span>Email:</span> <?php echo htmlspecialchars($email); ?></div>
        <div class="info-item"><span>Mobile:</span> <?php echo htmlspecialchars($mobile); ?></div>
        <div class="info-item"><span>Department:</span> <?php echo htmlspecialchars($department); ?></div>
        <div class="info-item"><span>College:</span> <?php echo htmlspecialchars($college); ?></div>
        <div class="info-item"><span>Srishti ID:</span> <?php echo htmlspecialchars($srishti_id); ?></div>
        <div class="info-item"><span>Accommodation:</span> <?php echo htmlspecialchars($accommodation); ?></div>
      </div>

      <!-- Payment Details -->
      <div class="payment-card">
        <h3 class="card-title">Payment Status</h3>
        <p style="margin-bottom: 15px; color: #ccc;">General Fee:</p>
        <div class="payment-status <?php echo ($genfee_status == 'paid') ? 'paid' : 'unpaid'; ?>">
          <?php echo ($genfee_status == 'paid') ? 'Paid' : 'Not Paid'; ?>
        </div>
      </div>
    </div>

    <!-- Registered Events -->
    <div class="events-card" style="margin-top: 30px;">
      <h3 class="card-title">My Registrations</h3>
      <div class="grid-container">
        <div>
          <h4>Events</h4>
          <ul class="event-list">
            <?php if (empty($events)) : ?>
              <li class="event-item">No events registered.</li>
            <?php else : ?>
              <?php foreach ($events as $event) : ?>
                <li class="event-item"><?php echo htmlspecialchars($event); ?></li>
              <?php endforeach; ?>
            <?php endif; ?>
          </ul>
        </div>
        <div>
          <h4>Workshops</h4>
          <ul class="event-list">
            <?php if (empty($workshops)) : ?>
              <li class="event-item">No workshops registered.</li>
            <?php else : ?>
              <?php foreach ($workshops as $workshop) : ?>
                 <li class="event-item <?php echo ($workshop['status'] == 'paid') ? 'workshop-paid' : 'workshop-unpaid'; ?>">
                    <?php echo htmlspecialchars($workshop['name']); ?>
                    (<?php echo ($workshop['status'] == 'paid') ? 'Paid' : 'Unpaid'; ?>)
                </li>
              <?php endforeach; ?>
            <?php endif; ?>
          </ul>
        </div>
        <div>
          <h4>Paper Presentations</h4>
          <ul class="event-list">
            <?php if (empty($paperpres)) : ?>
              <li class="event-item">No paper presentations registered.</li>
            <?php else : ?>
              <?php foreach ($paperpres as $paper) : ?>
                <li class="event-item"><?php echo htmlspecialchars($paper); ?></li>
              <?php endforeach; ?>
            <?php endif; ?>
          </ul>
        </div>
        <div>
          <h4>Flagship Events</h4>
          <ul class="event-list">
            <?php if (empty($flagship)) : ?>
              <li class="event-item">No flagship events registered.</li>
            <?php else : ?>
              <?php foreach ($flagship as $flag) : ?>
                <li class="event-item"><?php echo htmlspecialchars($flag); ?></li>
              <?php endforeach; ?>
            <?php endif; ?>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Particle background script from login page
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
    createParticles(150);
    drawParticles();
  </script>
</body>
</html>
