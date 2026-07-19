<?php
session_start();

// Security check: If the user is not logged in, redirect to the login page.
if (!isset($_SESSION['admin_user'])) {
    header('Location: ad-login.php');
    exit;
}

// Include the database connection
require_once __DIR__ . '/../includes/dbh.inc.php';

// Get user details from the session
$loggedInUser = $_SESSION['admin_user'];
$userDesignation = $_SESSION['admin_designation'];

// --- Data Fetching for Dashboard ---

// Fetch Key Metrics
$total_members_result = $conn->query("SELECT COUNT(id) as count FROM members");
$total_members = $total_members_result->fetch_assoc()['count'];

$total_paid_result = $conn->query("SELECT COUNT(id) as count FROM members WHERE genfee = 'paid'");
$total_paid = $total_paid_result->fetch_assoc()['count'];
$total_unpaid = $total_members - $total_paid;

// Fetch initial data for the members table
$members_result = $conn->query("SELECT * FROM members ORDER BY id DESC");

// Fetch data for the admins table if the user is an admin
$admins_result = null;
if ($userDesignation === 'admin') {
    $admins_result = $conn->query("SELECT user, designation FROM admins ORDER BY user");
    $total_admins_result = $conn->query("SELECT COUNT(user) as count FROM admins");
    $total_admins = $total_admins_result->fetch_assoc()['count'];
}

// Centralized Event Lists for the Download Modal
$event_lists = [
    'Technical' => ['TRACE N’ TANGLE', 'LOCKDOWN LABS', 'TECHERSUITE', 'TECH TRONIX'],
    'Non-Technical' => ['RIDDLE RELAY', 'Think_Thrive', 'THE CLUE CHASE', 'BEYOND WORDS'],
    'Gaming' => ['CHATURANGA', 'FF SAGA', 'CRICKCONQUEST'],
    'Paper' => ['ORBITRONIX', 'SUSTAINOVATE', 'IntelliSenseX', 'NEURONICHE', 'RIPPLE ROOM'],
    'Flagship' => ['CHROMA RUSH', 'BOT BATTLE ARENA', 'F-ZERO PROTOCOL', ' InnovXpo', 'TECH TRIALS'],
    'Workshop' => ['AI ON THE EDGE', 'INTERNET OF THINGS', 'HANDS ON PLC AND SCADA', 'PROMPT ENGINEERING', 'NANOVERSE', 'MATLAB XPLORE', 'EDIT SMARTER WITH ADOBE','DATA MASTERY WITH EXCEL','CODE THE WEB']
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SRiSHTi 2k25 | Dashboard</title>
    <link rel="icon" sizes="32x32" href="../assets/SRiSHTi-logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-color: #6366f1;
            --primary-hover: #4f46e5;
            --sidebar-bg: #1f2937;
            --sidebar-link: #d1d5db;
            --sidebar-link-hover: #ffffff;
            --sidebar-link-active-bg: #4b5563;
            --content-bg: #f9fafb;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--content-bg);
            display: flex;
        }
        #sidebar {
            width: 260px;
            background-color: var(--sidebar-bg);
            color: white;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            padding: 1.5rem 1rem;
            transition: transform 0.3s ease-in-out;
        }
        #sidebar .logo {
            font-weight: 700;
            font-size: 1.75rem;
            color: white;
            margin-bottom: 2rem;
            text-align: center;
        }
        #sidebar .nav-link {
            color: var(--sidebar-link);
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            margin-bottom: 0.5rem;
            font-weight: 500;
            transition: background-color 0.2s, color 0.2s;
        }
        #sidebar .nav-link:hover {
            background-color: var(--sidebar-link-active-bg);
            color: var(--sidebar-link-hover);
        }
        #sidebar .nav-link.active {
            background-color: var(--primary-color);
            color: var(--sidebar-link-hover);
        }
        #sidebar .nav-link i {
            margin-right: 0.75rem;
            width: 20px;
        }
        #sidebar .logout-btn {
            margin-top: auto;
            background-color: var(--primary-color);
            border: none;
        }
        #sidebar .logout-btn:hover {
            background-color: var(--primary-hover);
        }
        #main-content {
            margin-left: 260px;
            width: calc(100% - 260px);
            padding: 2rem;
            transition: all 0.3s ease-in-out;
        }
        .header-welcome {
            background: linear-gradient(135deg, var(--primary-color), #818cf8);
            color: white;
            border-radius: 0.75rem;
            padding: 2rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: white;
            border-radius: 0.75rem;
            padding: 1.5rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }
        .stat-card .icon {
            font-size: 2rem;
            padding: 1rem;
            border-radius: 50%;
            margin-right: 1.5rem;
        }
        .stat-card .icon.bg-primary-light { background-color: #e0e7ff; color: #4338ca; }
        .stat-card .icon.bg-success-light { background-color: #dcfce7; color: #16a34a; }
        .stat-card .icon.bg-warning-light { background-color: #fef9c3; color: #ca8a04; }
        .stat-card .stat-title { font-size: 0.9rem; color: #6b7280; }
        .stat-card .stat-value { font-size: 2rem; font-weight: 700; color: #111827; }

        .content-section { display: none; }
        .content-section.active { display: block; }
        .card-custom {
             background: white;
             border: none;
             border-radius: 0.75rem;
             box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .table-hover > tbody > tr:hover {
            background-color: #f9fafb;
        }
        .mobile-toggle {
            display: none;
            position: fixed;
            top: 1rem;
            left: 1rem;
            z-index: 1000;
            background-color: var(--primary-color);
            border: none;
        }

        @media (max-width: 992px) {
            #sidebar { transform: translateX(-100%); z-index: 999; }
            #sidebar.active { transform: translateX(0); }
            #main-content { margin-left: 0; width: 100%; }
            .mobile-toggle { display: block; }
        }
    </style>
</head>
<body>

    <!-- Sidebar Navigation -->
    <aside id="sidebar">
        <div class="logo">SRiSHTi 2k25</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link active" href="#" data-target="dashboard"><i class="bi bi-grid-fill"></i>Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#" data-target="registrations"><i class="bi bi-people-fill"></i>Registrations</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#" data-target="event-reports"><i class="bi bi-card-list"></i>Event Reports</a>
            </li>
            <?php if ($userDesignation === 'admin'): ?>
            <li class="nav-item">
                <a class="nav-link" href="#" data-target="manage-admins"><i class="bi bi-person-lock-fill"></i>Manage Admins</a>
            </li>
            <?php endif; ?>
             <li class="nav-item">
                <a class="nav-link" href="event_stats.php" target="_blank"><i class="bi bi-bar-chart-line-fill"></i>Full Stats</a>
            </li>
        </ul>
        <a href="logout.php" class="btn btn-primary logout-btn"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </aside>

    <!-- Mobile Menu Toggle -->
    <button class="btn btn-primary mobile-toggle" id="sidebar-toggle"><i class="bi bi-list"></i></button>

    <!-- Main Content -->
    <main id="main-content">
        
        <!-- Dashboard Section -->
        <section id="dashboard" class="content-section active">
            <div class="header-welcome">
                <h1 class="h3">Welcome back, <?php echo htmlspecialchars($loggedInUser); ?>!</h1>
                <p>Here's a summary of the event registrations so far.</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="stat-card">
                        <div class="d-flex align-items-center">
                            <div class="icon bg-primary-light"><i class="bi bi-people-fill"></i></div>
                            <div>
                                <div class="stat-title">Total Registrations</div>
                                <div class="stat-value"><?php echo $total_members; ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                     <div class="stat-card">
                        <div class="d-flex align-items-center">
                            <div class="icon bg-success-light"><i class="bi bi-check-circle-fill"></i></div>
                            <div>
                                <div class="stat-title">Total Paid</div>
                                <div class="stat-value"><?php echo $total_paid; ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                 <?php if ($userDesignation === 'admin'): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="stat-card">
                       <div class="d-flex align-items-center">
                            <div class="icon bg-warning-light"><i class="bi bi-person-gear-fill"></i></div>
                            <div>
                                <div class="stat-title">Total Admins</div>
                                <div class="stat-value"><?php echo $total_admins; ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <div class="card-custom mt-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h5 class="card-title">Registration Overview</h5>
                            <p class="text-muted">A visual breakdown of paid vs. unpaid registrations.</p>
                        </div>
                        <div class="col-md-4" style="min-height: 250px;">
                             <canvas id="registrationChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Registrations Section -->
        <section id="registrations" class="content-section">
            <div class="card-custom">
                <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                     <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                         <h5 class="card-title mb-0">Member Registrations</h5>
                         <div class="d-flex align-items-center">
                            <input type="text" class="form-control" id="member_search" placeholder="Search...">
                             <button class="btn btn-info ms-2" data-bs-toggle="modal" data-bs-target="#downloadEventModal" title="Download Event List">
                                <i class="bi bi-download"></i>
                            </button>
                            <button class="btn btn-success ms-2" id="download-excel-btn" title="Download Full List as Excel">
                                <i class="bi bi-file-earmark-excel-fill"></i>
                            </button>
                         </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="members-table">
                            <thead>
                                <tr>
                                    <th>ID</th><th>Name</th><th>Email</th><th>Mobile</th><th>College</th><th>Fee Status</th><th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="members-table-body">
                                <?php $members_result->data_seek(0); // Reset pointer ?>
                                <?php if ($members_result->num_rows > 0): ?>
                                    <?php while($row = $members_result->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo $row['id']; ?></td>
                                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                                            <td><?php echo htmlspecialchars($row['mobile']); ?></td>
                                            <td><?php echo htmlspecialchars($row['cgname']); ?></td>
                                            <td>
                                                <span class="badge fs-6 <?php echo ($row['genfee'] === 'paid') ? 'text-bg-success' : 'text-bg-warning'; ?>">
                                                    <?php echo htmlspecialchars(ucfirst($row['genfee'])); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="update_member.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-pencil-square"></i> Edit
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="7" class="text-center">No members found.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        <!-- Event Reports Section -->
        <section id="event-reports" class="content-section">
            <div class="card-custom">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">View Participant Lists</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-5">
                            <label for="reportTypeSelect" class="form-label">Report Type / Category</label>
                            <select class="form-select" id="reportTypeSelect">
                                <option selected disabled>Choose an option...</option>
                                <option value="Paid">Payment Reports</option>
                                <option disabled>–––– EVENTS ––––</option>
                                <?php foreach ($event_lists as $category => $events): ?>
                                    <option value="<?php echo $category; ?>"><?php echo $category; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-5" id="reportEventNameContainer">
                            <label for="reportEventNameSelect" class="form-label">Event Name</label>
                            <select class="form-select" id="reportEventNameSelect" disabled>
                                <option>Please select a category first</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-primary w-100" id="view-report-btn" disabled>View List</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-custom mt-4" id="event-report-results-container" style="display:none;">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 id="report-title" class="mb-0">Report Results</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead id="report-table-header">
                                <!-- Header will be injected by JS -->
                            </thead>
                            <tbody id="report-table-body">
                                <!-- Results will be injected by JS -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Manage Admins Section -->
        <?php if ($userDesignation === 'admin'): ?>
        <section id="manage-admins" class="content-section">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="card-custom h-100">
                       <div class="card-header bg-white"><h5 class="card-title mb-0">Add New Admin</h5></div>
                       <div class="card-body">
                           <div id="add-admin-message" class="mb-3"></div>
                           <form id="add-admin-form">
                               <div class="mb-3">
                                   <label class="form-label">Username</label>
                                   <input type="text" name="user" class="form-control" required>
                               </div>
                               <div class="mb-3">
                                   <label class="form-label">Password</label>
                                   <input type="password" name="password" class="form-control" required>
                               </div>
                               <div class="mb-3">
                                    <label class="form-label">Designation</label>
                                    <select name="designation" class="form-select" required>
                                       <option value="registration" selected>Registration</option>
                                       <option value="admin">Admin</option>
                                    </select>
                               </div>
                               <button type="submit" id="add-admin-btn" class="btn btn-primary w-100"><i class="bi bi-plus-circle"></i> Add Admin</button>
                           </form>
                       </div>
                   </div>
                </div>
                <div class="col-lg-7">
                    <div class="card-custom h-100">
                       <div class="card-header bg-white"><h5 class="card-title mb-0">Current Admins</h5></div>
                       <div class="card-body">
                           <div id="remove-admin-message" class="mb-3"></div>
                           <div class="table-responsive">
                               <table class="table align-middle">
                                   <thead>
                                       <tr><th>Username</th><th>Designation</th><th>Actions</th></tr>
                                   </thead>
                                   <tbody id="admin-list-body">
                                       <?php if ($admins_result->num_rows > 0): ?>
                                            <?php $admins_result->data_seek(0); ?>
                                           <?php while($admin_row = $admins_result->fetch_assoc()): ?>
                                               <tr id="admin-row-<?php echo htmlspecialchars($admin_row['user']); ?>">
                                                   <td><?php echo htmlspecialchars($admin_row['user']); ?></td>
                                                   <td>
                                                       <span class="badge fs-6 <?php echo ($admin_row['designation'] === 'admin') ? 'text-bg-primary' : 'text-bg-secondary'; ?>">
                                                           <?php echo htmlspecialchars(ucfirst($admin_row['designation'])); ?>
                                                       </span>
                                                   </td>
                                                   <td>
                                                        <?php if ($loggedInUser === 'Gannadheesh Raj' && $admin_row['user'] !== 'Gannadheesh Raj'): ?>
                                                            <button class="btn btn-sm btn-outline-danger remove-admin-btn" data-username="<?php echo htmlspecialchars($admin_row['user']); ?>">
                                                                <i class="bi bi-trash-fill"></i> Remove
                                                            </button>
                                                        <?php endif; ?>
                                                   </td>
                                               </tr>
                                           <?php endwhile; ?>
                                       <?php endif; ?>
                                   </tbody>
                               </table>
                           </div>
                       </div>
                   </div>
                </div>
            </div>
        </section>
        <?php endif; ?>

    </main>

    <!-- Download Event Modal -->
    <div class="modal fade" id="downloadEventModal" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Download Participant List</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
                <label for="eventTypeSelect" class="form-label">Report Type / Category</label>
                <select class="form-select" id="eventTypeSelect">
                    <option selected disabled>Choose an option...</option>
                    <option value="Paid">Payment Reports</option>
                    <option disabled>–––– EVENTS ––––</option>
                    <?php foreach ($event_lists as $category => $events): ?>
                        <option value="<?php echo $category; ?>"><?php echo $category; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3" id="eventNameContainer">
                <label for="eventNameSelect" class="form-label">Event Name</label>
                <select class="form-select" id="eventNameSelect" disabled>
                    <option>Please select a category first</option>
                </select>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary" id="download-event-list-btn" disabled>Download Excel</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Hidden tables for export -->
    <div class="d-none">
        <table id="event-export-table">
             <thead>
                <tr>
                    <th>ID</th><th>Name</th><th>Email</th><th>Mobile</th><th>College</th><th>Fee Status</th><th>Accommodation</th>
                </tr>
            </thead>
            <tbody id="event-export-body"></tbody>
        </table>
        <table id="payment-export-table">
             <thead>
                <tr>
                    <th>ID</th><th>Name</th><th>Email</th><th>Mobile</th><th>College</th><th>Transaction ID</th><th>Amount</th><th>Payment Date</th>
                </tr>
            </thead>
            <tbody id="payment-export-body"></tbody>
        </table>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
    <script>
    $(document).ready(function() {
        const eventLists = <?php echo json_encode($event_lists); ?>;

        // --- Sidebar Navigation Logic ---
        $('#sidebar .nav-link').on('click', function(e) {
            e.preventDefault();
            if ($(this).attr('target') === '_blank') {
                window.open($(this).attr('href'), '_blank');
                return;
            }
            $('#sidebar .nav-link').removeClass('active');
            $(this).addClass('active');
            let targetId = $(this).data('target');
            $('.content-section').removeClass('active');
            $('#' + targetId).addClass('active');
            if ($(window).width() < 992) {
                $('#sidebar').removeClass('active');
            }
        });

        // --- Mobile Sidebar Toggle ---
        $('#sidebar-toggle').on('click', function() {
            $('#sidebar').toggleClass('active');
        });

        // --- Live search for members ---
        $("#member_search").on("keyup", function() {
            let searchTerm = $(this).val();
            $.ajax({
                url: "search_members.php",
                type: "POST",
                data: { query: searchTerm },
                success: function(data) {
                    $("#members-table-body").html(data);
                }
            });
        });

        <?php if ($userDesignation === 'admin'): ?>
        // --- AJAX for adding a new admin ---
        $("#add-admin-form").on("submit", function(e) {
            e.preventDefault();
            $.ajax({
                url: "add_admin_process.php",
                type: "POST",
                data: $(this).serialize(),
                dataType: 'json',
                beforeSend: function() {
                    $("#add-admin-btn").prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Adding...');
                },
                success: function(response) {
                    let messageClass = response.status === 'success' ? 'alert-success' : 'alert-danger';
                    $("#add-admin-message").html('<div class="alert ' + messageClass + '">' + response.message + '</div>');
                    if (response.status === 'success') {
                        $('#add-admin-form')[0].reset();
                        setTimeout(function(){ location.reload(); }, 2000);
                    }
                },
                complete: function() {
                    $("#add-admin-btn").prop('disabled', false).html('<i class="bi bi-plus-circle"></i> Add Admin');
                }
            });
        });

        // --- AJAX for removing an admin ---
        $('#admin-list-body').on('click', '.remove-admin-btn', function() {
            const button = $(this);
            const userToDelete = button.data('username');
            if (confirm('Are you sure you want to remove the admin "' + userToDelete + '"? This action cannot be undone.')) {
                $.ajax({
                    url: 'remove_admin_process.php',
                    type: 'POST',
                    data: { user_to_delete: userToDelete },
                    dataType: 'json',
                    beforeSend: function() {
                        button.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
                    },
                    success: function(response) {
                        let messageClass = response.status === 'success' ? 'alert-success' : 'alert-danger';
                        $("#remove-admin-message").html('<div class="alert ' + messageClass + '">' + response.message + '</div>').fadeIn();
                        if (response.status === 'success') {
                            $('#admin-row-' + userToDelete).fadeOut(500, function() { $(this).remove(); });
                        }
                    },
                    complete: function() {
                         setTimeout(function(){ $("#remove-admin-message").fadeOut(); }, 4000);
                    }
                });
            }
        });
        <?php endif; ?>

        // --- Registration Chart.js Initialization ---
        const ctx = document.getElementById('registrationChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Paid', 'Unpaid'],
                    datasets: [{
                        label: 'Registrations',
                        data: [<?php echo $total_paid; ?>, <?php echo $total_unpaid; ?>],
                        backgroundColor: ['#22c55e', '#facc15'],
                        borderColor: ['#ffffff', '#ffffff'],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom' } }
                }
            });
        }
        
        // --- Export to Excel (Full List) ---
        $('#download-excel-btn').on('click', function() {
            ExportToExcel($('#members-table')[0], 'SRiSHTi2k25_All_Participants.xlsx');
        });

        // --- Shared Logic for Report/Download Dropdowns ---
        function handleCategoryChange(categorySelect, nameSelect, nameContainer, actionButton) {
            const selectedCategory = categorySelect.val();
            nameSelect.html('<option selected disabled>Choose an event...</option>');
            
            if (selectedCategory === 'Paid') {
                nameContainer.hide();
                nameSelect.prop('disabled', true);
                actionButton.prop('disabled', false);
            } else {
                nameContainer.show();
                if (selectedCategory && eventLists[selectedCategory]) {
                    eventLists[selectedCategory].forEach(function(eventName) {
                        nameSelect.append(`<option value="${eventName}">${eventName}</option>`);
                    });
                    nameSelect.prop('disabled', false);
                } else {
                    nameSelect.prop('disabled', true);
                }
                actionButton.prop('disabled', true);
            }
        }

        $('#eventTypeSelect').on('change', function() {
            handleCategoryChange($(this), $('#eventNameSelect'), $('#eventNameContainer'), $('#download-event-list-btn'));
        });
        $('#eventNameSelect').on('change', function() {
             $('#download-event-list-btn').prop('disabled', !$(this).val());
        });

        $('#reportTypeSelect').on('change', function() {
            handleCategoryChange($(this), $('#reportEventNameSelect'), $('#reportEventNameContainer'), $('#view-report-btn'));
        });
        $('#reportEventNameSelect').on('change', function() {
            $('#view-report-btn').prop('disabled', !$(this).val());
        });

        // --- Download Modal Logic ---
        $('#download-event-list-btn').on('click', function() {
            const eventType = $('#eventTypeSelect').val();
            const eventName = (eventType === 'Paid') ? 'Paid_Users_Report' : $('#eventNameSelect').val();
            const button = $(this);

            $.ajax({
                url: 'download_eventwise.php',
                type: 'POST',
                data: { event_name: eventName, event_type: eventType },
                beforeSend: function() {
                    button.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Generating...');
                },
                success: function(response) {
                    let tableToExport, tableBody, filename;
                    if (eventType === 'Paid') {
                        tableToExport = $('#payment-export-table')[0];
                        tableBody = $('#payment-export-body');
                        filename = 'SRiSHTi2k25_Paid_Users_Report.xlsx';
                    } else {
                        tableToExport = $('#event-export-table')[0];
                        tableBody = $('#event-export-body');
                        const safeEventName = eventName.replace(/[^a-z0-9]/gi, '_');
                        filename = `SRiSHTi2k25_${safeEventName}.xlsx`;
                    }
                    tableBody.html(response);
                    ExportToExcel(tableToExport, filename);
                    bootstrap.Modal.getInstance(document.getElementById('downloadEventModal')).hide();
                },
                complete: function() {
                    button.prop('disabled', false).html('Download Excel');
                }
            });
        });

        // --- View Report Logic ---
        $('#view-report-btn').on('click', function() {
            const eventType = $('#reportTypeSelect').val();
            const eventName = (eventType === 'Paid') ? 'Paid Users Report' : $('#reportEventNameSelect').val();
            const resultsContainer = $('#event-report-results-container');
            const tableHeader = $('#report-table-header');
            const tableBody = $('#report-table-body');
            const reportTitle = $('#report-title');

            let headerHtml = '';
            let colspan = 7;
            if (eventType === 'Paid') {
                headerHtml = '<tr><th>ID</th><th>Name</th><th>Email</th><th>Mobile</th><th>College</th><th>Transaction ID</th><th>Amount</th><th>Payment Date</th></tr>';
                colspan = 8;
            } else {
                headerHtml = '<tr><th>ID</th><th>Name</th><th>Email</th><th>Mobile</th><th>College</th><th>Fee Status</th><th>Accommodation</th></tr>';
            }
            
            tableHeader.html(headerHtml);
            reportTitle.text(`Results for: ${eventName}`);
            tableBody.html(`<tr><td colspan="${colspan}" class="text-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></td></tr>`);
            resultsContainer.slideDown();

            $.ajax({
                url: 'download_eventwise.php',
                type: 'POST',
                data: { event_name: eventName, event_type: eventType },
                success: function(response) {
                    tableBody.html(response);
                }
            });
        });

        function ExportToExcel(table, filename) {
            var newDate = new Date();
            var wb = XLSX.utils.table_to_book(table, { sheet: "Sheet1" });
            XLSX.writeFile(wb, filename || ('SRiSHTi2k25_Export_' + newDate.toISOString().split('T')[0] + '.xlsx'));
        }
    });
    </script>
</body>
</html>

