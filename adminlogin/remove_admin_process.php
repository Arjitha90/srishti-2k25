<?php
session_start();
header('Content-Type: application/json');

// Security check: Only the master admin can perform this action.
if (!isset($_SESSION['admin_user']) || $_SESSION['admin_user'] !== 'Gannadheesh Raj') {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized access.']);
    exit;
}

// Include the database connection
require_once __DIR__ . '/../includes/dbh.inc.php';

$response = ['status' => 'error', 'message' => 'An unknown error occurred.'];

if (isset($_POST['user_to_delete'])) {
    $user_to_delete = $_POST['user_to_delete'];

    // Master admin cannot delete themselves.
    if ($user_to_delete === 'Gannadheesh Raj') {
        $response['message'] = 'Master admin account cannot be removed.';
        echo json_encode($response);
        exit;
    }

    // Use a prepared statement to securely delete the admin.
    $stmt = $conn->prepare("DELETE FROM admins WHERE user = ?");
    $stmt->bind_param("s", $user_to_delete);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            $response['status'] = 'success';
            $response['message'] = 'Admin ' . htmlspecialchars($user_to_delete) . ' has been removed.';
        } else {
            $response['message'] = 'Admin not found.';
        }
    } else {
        $response['message'] = 'Database error: ' . $conn->error;
    }
    $stmt->close();
} else {
    $response['message'] = 'No admin specified for deletion.';
}

$conn->close();
echo json_encode($response);
?>
