<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: login.php");
include 'db.php';
$user_id = $_SESSION['user_id'];
$projects = $conn->query("SELECT * FROM research_projects WHERE user_id=$user_id ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head><title>Dashboard</title></head>
<body>
<h2>Welcome, <?php echo $_SESSION['fullname']; ?></h2>
<h3>Your Research Projects</h3>
<a href="research.php">+ Add New Research</a>
<table border="1" cellpadding="10">
    <tr><th>Title</th><th>Field</th><th>Status</th><th>Countries</th><th>File</th></tr>
    <?php while($row = $projects->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row['title']; ?></td>
        <td><?php echo $row['field_of_study']; ?></td>
        <td><?php echo $row['status']; ?></td>
        <td><?php echo $row['collaboration_countries']; ?></td>
        <td><?php if($row['file_path']) echo "<a href='uploads/{$row['file_path']}'>Download</a>"; ?></td>
    </tr>
    <?php endwhile; ?>
</table>
</body>
</html>