<?php
session_start();
header('Content-Type: application/json');

$response = ['status' => 'error', 'message' => 'An unauthorized action occurred.'];

// Security check: only users with 'admin' designation can add new admins.
if (!isset($_SESSION['admin_designation']) || $_SESSION['admin_designation'] !== 'admin') {
    $response['message'] = 'You do not have permission to perform this action.';
    echo json_encode($response);
    exit;
}

require_once __DIR__ . '/../includes/dbh.inc.php';

if (empty($_POST['user']) || empty($_POST['password']) || empty($_POST['designation'])) {
    $response['message'] = 'All fields are required.';
    echo json_encode($response);
    exit;
}

$user = $_POST['user'];
$password = $_POST['password']; // Get the raw password from the form
$designation = $_POST['designation'];

// --- CHANGE: Hash the password securely ---
// We now use password_hash(), the modern standard for protecting passwords in PHP.
$hashed_password = password_hash($password, PASSWORD_DEFAULT);


// Use prepared statement to check if user already exists
$stmt_check = $conn->prepare("SELECT user FROM admins WHERE user = ?");
$stmt_check->bind_param("s", $user);
$stmt_check->execute();
$stmt_check->store_result();

if ($stmt_check->num_rows > 0) {
    $response['message'] = 'An admin with this username already exists.';
} else {
    // Insert the new admin into the database with the HASHED password
    $stmt_insert = $conn->prepare("INSERT INTO admins (user, password, designation) VALUES (?, ?, ?)");
    // --- CHANGE: Bind the hashed password, not the plain text one ---
    $stmt_insert->bind_param("sss", $user, $hashed_password, $designation);
    
    if ($stmt_insert->execute()) {
        $response['status'] = 'success';
        $response['message'] = 'New admin has been added successfully with a secure password!';
    } else {
        $response['message'] = 'Database error: Could not add the new admin.';
    }
    $stmt_insert->close();
}

$stmt_check->close();
$conn->close();

echo json_encode($response);
?>

