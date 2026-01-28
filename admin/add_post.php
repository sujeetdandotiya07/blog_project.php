<?php
session_start();

// ---------- LOGIN GUARD ----------
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

// ---------- INCLUDE DATABASE ----------
require __DIR__ . '/../includes/db.php';  // admin से user/config.php include
if (!$conn) die("Database connection not established");

// ---------- HANDLE FORM SUBMISSION ----------
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $user_id = 1; // Admin user ID (change if needed)

    $imagePath = null;
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = __DIR__ . '/../uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $filename = basename($_FILES['image']['name']);
        $targetFile = $uploadDir . $filename;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $imagePath = 'uploads/' . $filename;
        } else {
            $message = "Image upload failed!";
        }
    }

    if ($title && $content) {
        $stmt = $conn->prepare("INSERT INTO posts (user_id, title, content, image, created_at) VALUES (?, ?, ?, ?, NOW())");
        if ($stmt) {
            $stmt->bind_param("isss", $user_id, $title, $content, $imagePath);
            if ($stmt->execute()) {
                $message = "Post added successfully!";
            } else {
                $message = "Database error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $message = "Prepare failed: " . $conn->error;
        }
    } else {
        $message = "Title and Content are required!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin - Add Post</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body { font-family: Arial, sans-serif; background: #f4f7f9; margin:0; }
header { background: #0072ff; color: white; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; }
header h1 { margin:0; font-size:24px; }
.logout-btn { background:#ff4b5c; border:none; color:white; padding:10px 16px; border-radius:6px; cursor:pointer; font-weight:bold; }
.container { max-width:700px; margin:40px auto; background:white; padding:25px 40px; border-radius:12px; box-shadow:0 5px 20px rgba(0,0,0,0.1); }
h2 { margin-top:0; color:#333; }
input[type=text], textarea { width:100%; padding:10px; margin:10px 0; border-radius:6px; border:1px solid #ccc; font-size:16px; }
input[type=file] { margin:10px 0; }
button { background:#0072ff; color:white; border:none; padding:10px 16px; border-radius:6px; cursor:pointer; font-size:16px; }
.message { margin:15px 0; padding:10px; border-radius:6px; background:#e2f0d9; color:#333; }
a.link { display:inline-block; margin-top:10px; text-decoration:none; color:#0072ff; }
</style>
</head>
<body>

<header>
  <h1>Welcome, <?= htmlspecialchars($_SESSION['admin']) ?></h1>
  <form method="post" action="logout.php">
    <button class="logout-btn" type="submit" name="logout">Logout</button>
  </form>
</header>

<div class="container">
  <h2>Add New Post</h2>

  <?php if($message): ?>
    <div class="message"><?= htmlspecialchars($message) ?></div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data">
    <label>Title:</label>
    <input type="text" name="title" required>

    <label>Content:</label>
    <textarea name="content" rows="8" required></textarea>

    <label>Image (optional):</label>
    <input type="file" name="image" accept="image/*">

    <button type="submit">Add Post</button>
  </form>

  <a class="link" href="all_posts.php">← View All Posts</a>
</div>

</body>
</html>
