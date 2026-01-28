<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php'); exit;
}

require __DIR__ . '/../includes/db.php';
if (!$conn) die("Database connection not established");

if (!isset($_GET['id'])) die("No post ID specified!");

$post_id = (int)$_GET['id'];

// Fetch post
$stmt = $conn->prepare("SELECT * FROM posts WHERE id=?");
$stmt->bind_param("i", $post_id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$post) die("Post not found!");

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $imagePath = $post['image'];

    if (!empty($_FILES['image']['name'])) {
        $uploadDir = __DIR__ . '/../uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $filename = time() . "_" . basename($_FILES['image']['name']);
        $targetFile = $uploadDir . $filename;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            // पुरानी इमेज डिलीट करें
            if ($post['image'] && file_exists(__DIR__ . '/../' . $post['image'])) {
                unlink(__DIR__ . '/../' . $post['image']);
            }
            $imagePath = 'uploads/' . $filename;
        } else {
            $message = "Image upload failed!";
        }
    }

    if (!$message) {
        $stmt = $conn->prepare("UPDATE posts SET title=?, content=?, image=? WHERE id=?");
        $stmt->bind_param("sssi", $title, $content, $imagePath, $post_id);
        if ($stmt->execute()) {
            header("Location: all_posts.php");
            exit;
        } else {
            $message = "Database error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Post</title>
<style>
body { font-family: Arial, sans-serif; background:#f4f7f9; margin:20px; }
form { max-width:600px; margin:auto; background:white; padding:20px; border-radius:8px; }
input[type=text], textarea { width:100%; padding:8px; margin-bottom:10px; border:1px solid #ccc; border-radius:4px; }
button { padding:10px 16px; background:#28a745; color:white; border:none; border-radius:4px; cursor:pointer; }
img { max-width:200px; display:block; margin-bottom:10px; }
.message { color:red; margin-bottom:10px; }
</style>
</head>
<body>
<h2>Edit Post</h2>
<form method="post" enctype="multipart/form-data">
    <?php if($message) echo "<div class='message'>$message</div>"; ?>
    <label>Title:</label>
    <input type="text" name="title" value="<?= htmlspecialchars($post['title']) ?>" required>

    <label>Content:</label>
    <textarea name="content" rows="6" required><?= htmlspecialchars($post['content']) ?></textarea>

    <label>Current Image:</label><br>
    <?php if($post['image'] && file_exists(__DIR__ . '/../' . $post['image'])): ?>
        <img src="../<?= htmlspecialchars($post['image']) ?>" alt="">
    <?php else: ?>
        <p>No image uploaded.</p>
    <?php endif; ?>

    <label>Upload New Image (optional):</label>
    <input type="file" name="image">

    <br><br>
    <button type="submit">Update Post</button>
</form>
</body>
</html>
