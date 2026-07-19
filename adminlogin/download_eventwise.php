<?php
session_start();
require_once __DIR__ . '/../includes/dbh.inc.php';

// Only allow access if the admin is logged in
if (!isset($_SESSION['admin_user'])) {
    exit('Access Denied');
}

if (isset($_POST['event_type'])) {
    $eventType = $_POST['event_type'];

    // --- NEW: Handle request for the list of all paid users ---
    if ($eventType === 'Paid') {
        $stmt = $conn->prepare(
            "SELECT m.id, m.name, m.email, m.mobile, m.cgname, p.transaction_id, p.amount, p.added_on 
             FROM members m 
             JOIN payment p ON m.id = p.id 
             WHERE p.payment_status = 'success' 
             ORDER BY p.added_on DESC"
        );
        $stmt->execute();
        $paymentResult = $stmt->get_result();

        if ($paymentResult->num_rows > 0) {
            while ($payment = $paymentResult->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($payment['id']) . "</td>";
                echo "<td>" . htmlspecialchars($payment['name']) . "</td>";
                echo "<td>" . htmlspecialchars($payment['email']) . "</td>";
                echo "<td>" . htmlspecialchars($payment['mobile']) . "</td>";
                echo "<td>" . htmlspecialchars($payment['cgname']) . "</td>";
                echo "<td>" . htmlspecialchars($payment['transaction_id']) . "</td>";
                echo "<td>" . htmlspecialchars($payment['amount']) . "</td>";
                echo "<td>" . htmlspecialchars($payment['added_on']) . "</td>";
                echo "</tr>";
            }
        } else {
            echo '<tr><td colspan="8" class="text-center">No successful payment records found.</td></tr>';
        }
        $stmt->close();
        exit; // End execution after handling the paid list
    }

    // --- Existing logic for event-wise downloads ---
    if (isset($_POST['event_name'])) {
        $eventName = $_POST['event_name'];

        // Determine the correct table and column based on the event type
        $table = '';
        $column = '';
        switch ($eventType) {
            case 'Technical':
            case 'Non-Technical':
            case 'Gaming':
                $table = 'events';
                $column = 'event_name';
                break;
            case 'Workshop':
                $table = 'workshops';
                $column = 'workshop';
                break;
            case 'Paper':
                $table = 'paperpres';
                $column = 'papers';
                break;
            case 'Flagship':
                $table = 'flagship';
                $column = 'flagname';
                break;
            default:
                exit('Invalid Event Type');
        }

        // 1. Get all emails for the specified event
        $stmt = $conn->prepare("SELECT email FROM `$table` WHERE `$column` = ?");
        $stmt->bind_param("s", $eventName);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $emails = [];
        while ($row = $result->fetch_assoc()) {
            $emails[] = $row['email'];
        }
        $stmt->close();

        if (empty($emails)) {
            echo '<tr><td colspan="7" class="text-center">No participants found for this event.</td></tr>';
            exit;
        }

        // 2. Fetch full member details for those emails
        $placeholders = implode(',', array_fill(0, count($emails), '?'));
        $types = str_repeat('s', count($emails));
        
        $stmt = $conn->prepare("SELECT * FROM members WHERE email IN ($placeholders)");
        $stmt->bind_param($types, ...$emails);
        $stmt->execute();
        $membersResult = $stmt->get_result();

        // 3. Build and output the HTML table rows
        if ($membersResult->num_rows > 0) {
            while ($member = $membersResult->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($member['id']) . "</td>";
                echo "<td>" . htmlspecialchars($member['name']) . "</td>";
                echo "<td>" . htmlspecialchars($member['email']) . "</td>";
                echo "<td>" . htmlspecialchars($member['mobile']) . "</td>";
                echo "<td>" . htmlspecialchars($member['cgname']) . "</td>";
                echo "<td>" . htmlspecialchars($member['genfee']) . "</td>";
                echo "<td>" . htmlspecialchars($member['accomodation']) . "</td>";
                echo "</tr>";
            }
        } else {
            echo '<tr><td colspan="7" class="text-center">No participant details found.</td></tr>';
        }
        $stmt->close();
    }
}
?>

