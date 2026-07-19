<?php
require_once __DIR__ . '/../includes/dbh.inc.php';

if (isset($_POST['query'])) {
    $searchQuery = $_POST['query'];
    $searchTerm = "%" . $searchQuery . "%";

    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("SELECT * FROM members WHERE name LIKE ? OR email LIKE ? OR mobile LIKE ? OR id LIKE ? ORDER BY id DESC");
    $stmt->bind_param("ssss", $searchTerm, $searchTerm, $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $feeStatus = htmlspecialchars(ucfirst($row['genfee']));
            $badgeClass = ($row['genfee'] === 'paid') ? 'bg-success' : 'bg-warning text-dark';
            
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
            echo "<td>" . htmlspecialchars($row['mobile']) . "</td>";
            echo "<td>" . htmlspecialchars($row['cgname']) . "</td>";
            echo "<td><span class='badge " . $badgeClass . "'>" . $feeStatus . "</span></td>";
            echo "<td><a href='update_member.php?id=" . $row['id'] . "' class='btn btn-sm btn-primary'><i class='bi bi-pencil-square'></i> Edit</a></td>";
            echo "</tr>";
        }
    } else {
        echo '<tr><td colspan="7" class="text-center">No members found matching your search.</td></tr>';
    }
    $stmt->close();
    $conn->close();
}
?>
