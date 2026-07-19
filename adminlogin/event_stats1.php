<?php

// --- BACKEND DATA FETCHING (UNCHANGED) ---
include("../includes/dbh.inc.php");
date_default_timezone_set('Asia/Kolkata');
$date = date('d/m/Y H:i:s', time());
//sign in
$sign_query = "SELECT * FROM members ";
$sign_result = mysqli_query($conn, $sign_query) or die(mysqli_error($conn));
$sign = mysqli_num_rows($sign_result);
//paid
$query = "SELECT * FROM members WHERE genfee='paid' ";
$result = mysqli_query($conn, $query) or die(mysqli_error($conn));
$paid = mysqli_num_rows($result);

$queryw = "SELECT * FROM workshops WHERE fees='paid' ";
$resultw = mysqli_query($conn, $queryw) or die(mysqli_error($conn));
$paidw = mysqli_num_rows($resultw);

// --- All event and workshop count queries remain the same as before ---
$technical_events = ['TRACE N’ TANGLE', 'LOCKDOWN LABS', 'TECHERSUITE', 'TECH TRONIX'];
$non_technical_events = ['RIDDLE RELAY', 'Think_Thrive', 'THE CLUE CHASE', 'BEYOND WORDS'];
$gaming_events = ['CHATURANGA', 'FF SAGA', 'CRICKCONQUEST'];
$bot_events = ['BOT BATTLE ARENA', 'F-ZERO PROTOCOL'];
$paper_presentations = ['ORBITRONIX', 'SUSTAINOVATE', 'IntelliSenseX', 'NEURONICHE', 'RIPPLE ROOM'];
$flagship_events = ['InnovXpo', 'CHROMA RUSH', 'TECH TRIALS'];
$workshops = ['AI ON THE EDGE', 'INTERNET OF THINGS', 'HANDS ON PLC AND SCADA', 'PROMPT ENGINEERING', 'NANOVERSE', 'MATLAB XPLORE', 'EDIT SMARTER WITH ADOBE', 'DATA MASTERY WITH EXCEL'];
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SRiSHTi 2k25 STATS [TERMINAL]</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=VT323&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #0c0c0c;
            color: #00ff41;
            font-family: 'VT323', monospace;
            font-size: 20px;
            overflow-x: hidden;
            line-height: 1.4;
        }
        .terminal {
            padding: 1rem;
            border: 2px solid #00ff41;
            border-radius: 5px;
            margin: 1rem;
            box-shadow: 0 0 25px rgba(0, 255, 65, 0.3);
            background-color: rgba(0, 20, 0, 0.6);
            position: relative;
        }
        .terminal::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(rgba(18, 16, 16, 0) 50%, rgba(0, 0, 0, 0.25) 50%), linear-gradient(90deg, rgba(255, 0, 0, 0.06), rgba(0, 255, 0, 0.02), rgba(0, 0, 255, 0.06));
            z-index: 2;
            background-size: 100% 2px, 3px 100%;
            pointer-events: none;
            animation: flicker 0.15s infinite;
        }
        @keyframes flicker {
            0% { opacity: 1; }
            50% { opacity: 0.8; }
            100% { opacity: 1; }
        }
        .line {
            white-space: pre-wrap;
            word-break: break-all;
            margin: 0;
            opacity: 0;
        }
        .prompt::before {
            content: 'srishti2k25@stats:~$ ';
            color: #15f3ff;
        }
        .output {
            padding-left: 2.5em;
            color: #f0f0f0;
        }
        .output-green {
            padding-left: 2.5em;
            color: #00ff41;
        }
        .output-highlight {
            color: #f9d516;
            font-weight: bold;
        }
        .separator {
            color: #00ff41;
        }
        .cursor {
            display: inline-block;
            width: 12px;
            height: 1.4em;
            background-color: #00ff41;
            animation: blink 1s step-end infinite;
            vertical-align: bottom;
            box-shadow: 0 0 5px #00ff41;
        }
        @keyframes blink {
            50% { opacity: 0; }
        }
    </style>
</head>
<body>

<div class="terminal" id="terminal-content">
    <!-- Content will be dynamically generated by JavaScript -->
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const content = [
            { text: `Booting SRiSHTi 2k25 Statistics Interface v2.5...`, type: 'prompt' },
            { text: `Connection established. Authenticating...`, type: 'output' },
            { text: `Access Granted.`, type: 'output-green' },
            { text: `Last System Sync: <?php echo $date; ?>`, type: 'output' },
            { text: `==========================================================`, type: 'separator' },
            { text: `Executing query: GET_OVERALL_METRICS`, type: 'prompt' },
            { text: `[+] Total Sign-ups .............. <span class="output-highlight"><?php echo $sign; ?></span>`, type: 'output' },
            { text: `[+] General Fee Paid ............ <span class="output-highlight"><?php echo $paid; ?></span>`, type: 'output' },
            { text: `[+] Workshop Registrations (Paid) <span class="output-highlight"><?php echo $paidw; ?></span>`, type: 'output' },
            { text: `==========================================================`, type: 'separator' },
            { text: `Executing query: GET_EVENT_BREAKDOWN`, type: 'prompt' },
            { text: ``, type: 'output' },
            { text: `// TECHNICAL EVENTS`, type: 'output-green' },
            { text: `   1 ................... <span class="output-highlight"><?php echo $technical_events; ?></span>`, type: 'output' },
            { text: `   2 ................... <span class="output-highlight"><?php echo $tech_travel; ?></span>`, type: 'output' },
            { text: `   3 ................ <span class="output-highlight"><?php echo $electro_engage; ?></span>`, type: 'output' },
            { text: `   4 ................. <span class="output-highlight"><?php echo $SYNERGY_SURGE; ?></span>`, type: 'output' },
            { text: ``, type: 'output' },
            { text: `// NON-TECHNICAL EVENTS`, type: 'output-green' },
                       { text: ``, type: 'output' },
            { text: `// GAMING EVENTS`, type: 'output-green' },
            { text: ``, type: 'output' },
            { text: `// PAPER PRESENTATION`, type: 'output-green' },
            { text: ``, type: 'output' },
            { text: `// FLAGSHIP EVENTS`, type: 'output-green' },
           { text: `==========================================================`, type: 'separator' },
            { text: `Executing query: GET_WORKSHOP_BREAKDOWN_PAID`, type: 'prompt' },
            { text: `// WORKSHOPS (PAID)`, type: 'output-green' },
            
            { text: `==========================================================`, type: 'separator' },
            { text: `SYSTEM STATUS: All queries executed successfully. STANDING BY.`, type: 'prompt' }
        ];

        const terminalContent = document.getElementById('terminal-content');
        let lineIndex = 0;

        function type() {
            if (lineIndex < content.length) {
                const currentLine = content[lineIndex];
                const p = document.createElement('p');
                p.className = 'line ' + currentLine.type;
                p.innerHTML = currentLine.text;
                terminalContent.appendChild(p);

                // Animate opacity to make the line appear
                setTimeout(() => {
                    p.style.transition = 'opacity 0.5s';
                    p.style.opacity = 1;
                }, 50);

                lineIndex++;
                setTimeout(type, 100); // Adjust delay between lines
                window.scrollTo(0, document.body.scrollHeight);
            } else {
                // When done, add cursor to the last prompt
                const lastLine = terminalContent.querySelector('.line.prompt:last-child');
                if (lastLine) {
                    const cursor = document.createElement('span');
                    cursor.className = 'cursor';
                    lastLine.appendChild(cursor);
                }
            }
        }

        // Start the typing animation
        type();
    });
</script>

</body>
</html>

