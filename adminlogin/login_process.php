<?php
session_start();
// The path to your database connection file.
require_once __DIR__ . '/../includes/dbh.inc.php';

header('Content-Type: application/json');

$response = ['status' => 'error', 'message' => 'An unknown error occurred.'];

// Validate that all required fields were submitted
if (empty($_POST['username']) || empty($_POST['password']) || empty($_POST['designation'])) {
    $response['message'] = 'Please fill in all fields.';
    echo json_encode($response);
    exit;
}

$user = $_POST['username'];
$password = $_POST['password'];
$designation = $_POST['designation'];

// Use prepared statements to prevent SQL injection.
$stmt = $conn->prepare("SELECT user, password, designation FROM admins WHERE user = ?");
if ($stmt === false) {
    $response['message'] = 'Database query preparation failed.';
    echo json_encode($response);
    exit;
}

$stmt->bind_param("s", $user);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();
    
    // --- MAJOR SECURITY UPGRADE ---
    // Instead of comparing plain text, we now use password_verify().
    // This function securely checks the user's input against the stored hash.
    if (password_verify($password, $row['password'])) {
        
        // Check if the designation matches what the user selected
        if ($designation === $row['designation']) {
            // Successful login: store user info in the session
            // Using different session keys to avoid conflicts with old system
            $_SESSION['admin_user'] = $row['user'];
            $_SESSION['admin_designation'] = $row['designation'];
            
            $response['status'] = 'success';
            $response['message'] = 'Login successful! Redirecting...';
        } else {
            $response['message'] = 'Incorrect designation for this username.';
        }
    } else {
        $response['message'] = 'Incorrect username or password.';
    }
} else {
    $response['message'] = 'Incorrect username or password.';
}

$stmt->close();
$conn->close();

echo json_encode($response);
?>

