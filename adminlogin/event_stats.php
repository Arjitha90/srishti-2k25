<?php

// --- BACKEND DATA FETCHING & CONFIGURATION ---
include("../includes/dbh.inc.php");
date_default_timezone_set('Asia/Kolkata');
$date = date('d/m/Y H:i:s', time());

// --- EVENT & WORKSHOP CONFIGURATION ---
// To change event names, just edit the text within the quotes below.
$technical_events = ['TRACE N’ TANGLE', 'LOCKDOWN LABS', 'TECHERSUITE', 'TECH TRONIX'];
$non_technical_events = ['RIDDLE RELAY', 'Think_Thrive', 'THE CLUE CHASE', 'BEYOND WORDS'];
$gaming_events = ['CHATURANGA', 'FF SAGA', 'CRICKCONQUEST'];
$bot_events = ['BOT BATTLE ARENA', 'F-ZERO PROTOCOL'];
$paper_presentations = ['ORBITRONIX', 'SUSTAINOVATE', 'IntelliSenseX', 'NEURONICHE', 'RIPPLE ROOM'];
$flagship_events = ['InnovXpo', 'CHROMA RUSH', 'TECH TRIALS'];
$workshops = ['AI ON THE EDGE', 'INTERNET OF THINGS', 'HANDS ON PLC AND SCADA', 'PROMPT ENGINEERING', 'NANOVERSE', 'MATLAB XPLORE', 'EDIT SMARTER WITH ADOBE', 'DATA MASTERY WITH EXCEL','CODE THE WEB'];

// Helper function to get counts for a list of items from a specific table
function get_counts($conn, $table, $column, $items) {
    $counts = [];
    foreach ($items as $item) {
        // Using prepared statements for security and consistency
        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM `$table` WHERE `$column` = ?");
        $stmt->bind_param("s", $item);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $counts[$item] = $result['count'];
        $stmt->close();
    }
    return $counts;
}

// Fetch all counts using the helper function
$technical_counts = get_counts($conn, 'events', 'event_name', $technical_events);
$non_technical_counts = get_counts($conn, 'events', 'event_name', $non_technical_events);
$gaming_counts = get_counts($conn, 'events', 'event_name', $gaming_events);
$bot_counts = get_counts($conn, 'flagship', 'flagname', $bot_events);
$paper_presentation_counts = get_counts($conn, 'paperpres', 'papers', $paper_presentations);
$flagship_counts = get_counts($conn, 'flagship', 'flagname', $flagship_events);

// Special case for workshops, as we only count paid ones
function get_paid_workshop_counts($conn, $workshops) {
    $counts = [];
    foreach ($workshops as $workshop) {
        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM `workshops` WHERE `workshop` = ? AND `fees` = 'paid'");
        $stmt->bind_param("s", $workshop);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $counts[$workshop] = $result['count'];
        $stmt->close();
    }
    return $counts;
}
$workshop_counts = get_paid_workshop_counts($conn, $workshops);


// General stats
$total_signups_result = $conn->query("SELECT COUNT(id) as count FROM members");
$total_signups = $total_signups_result->fetch_assoc()['count'];

$total_paid_result = $conn->query("SELECT COUNT(id) as count FROM members WHERE genfee = 'paid'");
$total_paid = $total_paid_result->fetch_assoc()['count'];

$total_workshop_paid_result = $conn->query("SELECT COUNT(id) as count FROM workshops WHERE fees = 'paid'");
$total_workshop_paid = $total_workshop_paid_result->fetch_assoc()['count'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SRiSHTi 2k25 | Live Statistics</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #6366f1;
            --dark-bg: #111827;
            --card-bg: #1f2937;
            --text-color: #d1d5db;
            --header-color: #ffffff;
            --border-color: #374151;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--dark-bg);
            color: var(--text-color);
        }
        .stat-card {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 0.75rem;
            padding: 1.5rem;
            display: flex;
            align-items: center;
        }
        .stat-card .icon {
            font-size: 2rem;
            padding: 1rem;
            border-radius: 50%;
            margin-right: 1.5rem;
            background-color: rgba(255, 255, 255, 0.05);
        }
        .stat-card .stat-title { font-size: 0.9rem; color: #9ca3af; }
        .stat-card .stat-value { font-size: 2rem; font-weight: 700; color: var(--header-color); }
        .category-card {
             background-color: var(--card-bg);
             border: 1px solid var(--border-color);
             border-radius: 0.75rem;
             height: 100%;
        }
        .category-card .card-header {
            font-weight: 600;
            font-size: 1.1rem;
            background-color: #374151;
            color: var(--header-color);
            border-bottom: 1px solid var(--border-color);
        }
        .category-card .table {
            --bs-table-bg: transparent;
            --bs-table-color: var(--text-color);
            --bs-table-border-color: var(--border-color);
            --bs-table-hover-color: var(--header-color);
        }
        .badge {
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <!-- Header -->
        <div class="text-center mb-5">
            <h1 class="display-5 fw-bold text-white">SRiSHTi 2k25 Live Statistics</h1>
            <p class="text-white-50">Last updated: <?php echo $date; ?></p>
        </div>

        <!-- Key Metrics -->
        <div class="row g-4 mb-5">
            <div class="col-lg-4 col-md-6">
                <div class="stat-card">
                    <div class="icon text-primary"><i class="bi bi-people-fill"></i></div>
                    <div>
                        <div class="stat-title">Total Sign-ups</div>
                        <div class="stat-value"><?php echo $total_signups; ?></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="stat-card">
                    <div class="icon text-success"><i class="bi bi-cash-stack"></i></div>
                    <div>
                        <div class="stat-title">General Fee Paid</div>
                        <div class="stat-value"><?php echo $total_paid; ?></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="stat-card">
                    <div class="icon text-info"><i class="bi bi-tools"></i></div>
                    <div>
                        <div class="stat-title">Workshop Registrations (Paid)</div>
                        <div class="stat-value"><?php echo $total_workshop_paid; ?></div>
                    </div>
                </div>
            </div>
        </div>
        
        <h2 class="text-center mb-4 text-white">Event Breakdown</h2>

        <!-- Event Cards -->
        <div class="row g-4">
            <?php
            function render_category_card($title, $events, $counts, $badge_class = 'bg-primary') {
                echo '<div class="col-lg-4 col-md-6">';
                echo '<div class="card category-card">';
                echo '<div class="card-header">' . htmlspecialchars($title) . '</div>';
                echo '<div class="table-responsive">';
                echo '<table class="table table-hover mb-0">';
                echo '<tbody>';
                foreach ($events as $event) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($event) . '</td>';
                    echo '<td class="text-end"><span class="badge ' . $badge_class . ' rounded-pill">' . $counts[$event] . '</span></td>';
                    echo '</tr>';
                }
                echo '</tbody></table></div></div></div>';
            }

            render_category_card('Technical Events', $technical_events, $technical_counts, 'bg-primary');
            render_category_card('Non-Technical Events', $non_technical_events, $non_technical_counts, 'bg-secondary');
            render_category_card('Gaming Events', $gaming_events, $gaming_counts, 'bg-danger');
            render_category_card('Paper Presentation', $paper_presentations, $paper_presentation_counts, 'bg-info text-dark');
            render_category_card('Flagship & Bot Events', array_merge($flagship_events, $bot_events), array_merge($flagship_counts, $bot_counts), 'bg-warning text-dark');
            ?>
        </div>
        
        <h2 class="text-center my-4 text-white">Workshop Registrations (Paid)</h2>

        <!-- Workshops -->
        <div class="row justify-content-center g-4">
            <div class="col-lg-8">
                 <div class="card category-card">
                    <div class="card-header">Workshops</div>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <tbody>
                                <?php foreach ($workshops as $workshop): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($workshop); ?></td>
                                        <td class="text-end"><span class="badge bg-success rounded-pill"><?php echo $workshop_counts[$workshop]; ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</body>
</html>

