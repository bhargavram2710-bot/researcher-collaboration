<?php
session_start();
include 'db.php';
$posts = $conn->query("SELECT awareness_posts.*, users.fullname FROM awareness_posts JOIN users ON users.id = awareness_posts.posted_by ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head><title>Awareness - Collaboration Barriers</title></head>
<body>
<h2>📢 Awareness: Why Cross-Border Research Fails</h2>
<?php while($post = $posts->fetch_assoc()): ?>
    <div style="border:1px solid #ccc; margin:20px; padding:15px;">
        <h3><?php echo $post['title']; ?></h3>
        <p><?php echo nl2br($post['content']); ?></p>
        <small>Posted by <?php echo $post['fullname']; ?> on <?php echo $post['created_at']; ?></small>
    </div>
<?php endwhile; ?>
</body>
</html>