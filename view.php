<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "student_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM student_records WHERE id=$id");
    header("Location: view.php"); // Refresh page
}

// Fetch records
$result = $conn->query("SELECT * FROM student_records");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registered Students</title>
</head>
<body>
    <h2>Registered Students</h2>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Department</th>
            <th>Matric Number</th>
            <th>Action</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['full_name']; ?></td>
            <td><?= $row['email']; ?></td>
            <td><?= $row['department']; ?></td>
            <td><?= $row['matric_number']; ?></td>
            <td><a href="view.php?delete=<?= $row['id']; ?>" onclick="return confirm('Delete this student?');">Delete</a></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <br>
    <a href="index.php">Register New Student</a>
</body>
</html>

<?php $conn->close(); ?>