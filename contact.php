<?php
session_start();
include 'db.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];
    $conn->query("INSERT INTO contact_messages (name, email, message) VALUES ('$name', '$email', '$message')");
    $msg = "Thank you! We'll respond soon.";
}
?>
<!DOCTYPE html>
<html>
<head><title>Contact Us</title></head>
<body>
<h2>Contact - BridgeResearch</h2>
<?php if($msg) echo "<p style='color:green'>$msg</p>"; ?>
<form method="post">
    Name: <input type="text" name="name" required><br>
    Email: <input type="email" name="email" required><br>
    Message: <textarea name="message" rows="5" required></textarea><br>
    <button type="submit">Send Message</button>
</form>
</body>
</html>