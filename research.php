<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: login.php");
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $field = $_POST['field'];
    $countries = $_POST['countries'];
    $status = $_POST['status'];
    $user_id = $_SESSION['user_id'];
    
    $file_name = '';
    if(isset($_FILES['research_file']) && $_FILES['research_file']['error'] == 0) {
        $file_name = time() . '_' . basename($_FILES['research_file']['name']);
        move_uploaded_file($_FILES['research_file']['tmp_name'], 'uploads/' . $file_name);
    }
    
    $conn->query("INSERT INTO research_projects (user_id, title, description, field_of_study, collaboration_countries, status, file_path) 
                  VALUES ($user_id, '$title', '$desc', '$field', '$countries', '$status', '$file_name')");
    header("Location: dashboard.php");
}
?>
<!DOCTYPE html>
<html>
<head><title>Add Research</title></head>
<body>
<h2>Propose a Cross-Border Research</h2>
<form method="post" enctype="multipart/form-data">
    Title: <input type="text" name="title" required><br>
    Description: <textarea name="description" rows="4" required></textarea><br>
    Field of Study: <input type="text" name="field"><br>
    Partner Countries: <input type="text" name="countries" placeholder="e.g., India, USA, Germany"><br>
    Status: 
    <select name="status">
        <option value="seeking">Seeking Partners</option>
        <option value="ongoing">Ongoing</option>
        <option value="completed">Completed</option>
    </select><br>
    Upload File (PDF/DOC): <input type="file" name="research_file"><br>
    <button type="submit">Submit Research</button>
</form>
</body>
</html>