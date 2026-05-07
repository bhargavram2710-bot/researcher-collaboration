<?php
session_start();
include 'db.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $country = $_POST['country'];
    $institution = $_POST['institution'];
    
    $check = $conn->query("SELECT id FROM users WHERE email='$email'");
    if ($check->num_rows > 0) {
        $error = "Email already registered!";
    } else {
        $conn->query("INSERT INTO users (fullname, email, password, country, institution) 
                      VALUES ('$fullname', '$email', '$password', '$country', '$institution')");
        header("Location: login.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Register</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<h2>Researcher Registration</h2>
<form method="post">
    <input type="text" name="fullname" placeholder="Full Name" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <input type="text" name="country" placeholder="Country" required><br>
    <input type="text" name="institution" placeholder="Institution"><br>
    <button type="submit">Register</button>
    <p style="color:red"><?php echo $error; ?></p>
</form>
<p>Already have an account? <a href="login.php">Login</a></p>
</body>
</html>