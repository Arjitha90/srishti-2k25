<?php
session_start();

// Security check: If the user is not logged in, redirect to the login page.
if (!isset($_SESSION['admin_user'])) {
    header('Location: ad-login.php');
    exit;
}

// Include the database connection
require_once __DIR__ . '/../includes/dbh.inc.php';

$member = null;
$message = '';
$message_type = '';

// --- Handle Form Submission (POST Request) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];
    
    // Sanitize and retrieve all form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $cgname = $_POST['cgname'];
    $events = $_POST['events'];
    $workshops = $_POST['workshops'];
    $paperpres = $_POST['paperpres'];
    $flagship = $_POST['flagship'];
    $genfee = $_POST['genfee'];
    $accomodation = $_POST['accomodation'];

    // Prepare the UPDATE statement to prevent SQL injection
    $stmt = $conn->prepare(
        "UPDATE members SET 
            name = ?, email = ?, mobile = ?, cgname = ?, 
            events = ?, workshops = ?, paperpres = ?, flagship = ?, 
            genfee = ?, accomodation = ? 
        WHERE id = ?"
    );
    
    // Bind the parameters to the statement
    $stmt->bind_param(
        "ssssssssssi",
        $name, $email, $mobile, $cgname,
        $events, $workshops, $paperpres, $flagship,
        $genfee, $accomodation,
        $id
    );

    // Execute the statement and set a feedback message
    if ($stmt->execute()) {
        $message = "Member details updated successfully!";
        $message_type = "success";
    } else {
        $message = "Error updating record: " . $conn->error;
        $message_type = "danger";
    }
    $stmt->close();
}

// --- Fetch Member Data (GET Request or after POST) ---
$member_id = isset($_GET['id']) ? $_GET['id'] : (isset($_POST['id']) ? $_POST['id'] : null);

if ($member_id) {
    $stmt = $conn->prepare("SELECT * FROM members WHERE id = ?");
    $stmt->bind_param("i", $member_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $member = $result->fetch_assoc();
    } else {
        $message = "Member not found.";
        $message_type = "danger";
    }
    $stmt->close();
} else {
    $message = "No member ID provided.";
    $message_type = "danger";
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Member | SRiSHTi 2k25 Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --dark-bg: #111827;
            --card-bg: #1f2937;
            --text-color: #d1d5db;
            --header-color: #ffffff;
            --border-color: #374151;
            --primary-color: #6366f1;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--dark-bg);
            color: var(--text-color);
        }
        .form-control, .form-select {
            background-color: #374151;
            color: var(--text-color);
            border-color: #4b5563;
        }
        .form-control:focus, .form-select:focus {
            background-color: #374151;
            color: var(--text-color);
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(99, 102, 241, 0.25);
        }
        .form-control[readonly] {
            background-color: #4b5563;
            opacity: 0.7;
        }
        label {
            color: #9ca3af;
        }
    </style>
</head>
<body>
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card" style="background-color: var(--card-bg); border-color: var(--border-color);">
                    <div class="card-header" style="background-color: #374151; border-bottom-color: var(--border-color);">
                        <h4 class="mb-0 text-white"><i class="bi bi-pencil-square"></i> Edit Member Details</h4>
                    </div>
                    <div class="card-body">

                        <?php if ($message): ?>
                            <div class="alert alert-<?php echo $message_type; ?>"><?php echo $message; ?></div>
                        <?php endif; ?>

                        <?php if ($member): ?>
                        <form method="POST" action="update_member.php">
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($member['id']); ?>">
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Name</label>
                                    <input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($member['name']); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($member['email']); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Mobile</label>
                                    <input type="text" class="form-control" name="mobile" value="<?php echo htmlspecialchars($member['mobile']); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">College</label>
                                    <input type="text" class="form-control" name="cgname" value="<?php echo htmlspecialchars($member['cgname']); ?>">
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Events</label>
                                    <textarea class="form-control" name="events" rows="2"><?php echo htmlspecialchars($member['events']); ?></textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Workshops</label>
                                    <textarea class="form-control" name="workshops" rows="2"><?php echo htmlspecialchars($member['workshops']); ?></textarea>
                                </div>
                                 <div class="col-12">
                                    <label class="form-label">Paper Presentations</label>
                                    <textarea class="form-control" name="paperpres" rows="2"><?php echo htmlspecialchars($member['paperpres']); ?></textarea>
                                </div>
                                 <div class="col-12">
                                    <label class="form-label">Flagship Events</label>
                                    <textarea class="form-control" name="flagship" rows="2"><?php echo htmlspecialchars($member['flagship']); ?></textarea>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">General Fee Status</label>
                                    <select class="form-select" name="genfee">
                                        <option value="unpaid" <?php if ($member['genfee'] !== 'paid') echo 'selected'; ?>>Unpaid</option>
                                        <option value="paid" <?php if ($member['genfee'] === 'paid') echo 'selected'; ?>>Paid</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Accommodation</label>
                                     <select class="form-select" name="accomodation">
                                        <option value="No" <?php if ($member['accomodation'] !== 'Yes') echo 'selected'; ?>>No</option>
                                        <option value="Yes" <?php if ($member['accomodation'] === 'Yes') echo 'selected'; ?>>Yes</option>
                                    </select>
                                </div>
                            </div>

                            <hr style="border-color: var(--border-color);" class="my-4">

                            <div class="d-flex justify-content-between">
                                <a href="dashboard.php" class="btn btn-secondary"><i class="bi bi-arrow-left-circle"></i> Back to Dashboard</a>
                                <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle"></i> Save Changes</button>
                            </div>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
