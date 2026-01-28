<?php
session_start();
require __DIR__ . '/../includes/db.php'; // your DB connection

// Optional: Admin check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die('Access denied');
}

// Fetch all posts with user info
$sql = "SELECT posts.*, users.username 
        FROM posts 
        JOIN users ON posts.user_id = users.id 
        ORDER BY posts.id DESC";

$result = $conn->query($sql);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Admin - All Posts</title>
<style>
body { font-family: sans-serif; margin: 30px; }
table { border-collapse: collapse; width: 100%; }
th, td { border: 1px solid #ddd; padding: 8px; vertical-align: top; }
th { background: #f2f2f2; }
img { max-width: 120px; max-height: 120px; border-radius: 6px; }
.no-img { font-style: italic; color: #777; }
</style>
</head>
<body>

<h2>All User Posts</h2>

<table>
  <thead>
    <tr>
      <th>ID</th>
      <th>User</th>
      <th>Title</th>
      <th>Content</th>
      <th>Image</th>
      <th>Created At</th>
    </tr>
  </thead>
  <tbody>
    <?php if ($result && $result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): ?>
        <?php
            $userId = (int)$row['user_id'];
            $imageName = $row['image'];
            $imgPath = __DIR__ . '/../uploads/' . $userId . '/' . $imageName;
            $imgUrl  = '../uploads/' . $userId . '/' . rawurlencode($imageName);
        ?>
        <tr>
          <td><?= (int)$row['id'] ?></td>
          <td><?= htmlspecialchars($row['username']) ?> (ID: <?= $userId ?>)</td>
          <td><?= htmlspecialchars($row['title']) ?></td>
          <td><?= nl2br(htmlspecialchars($row['content'])) ?></td>
          <td>
            <?php if ($imageName && file_exists($imgPath)): ?>
              <img src="<?= htmlspecialchars($imgUrl) ?>" alt="Post image">
            <?php else: ?>
              <span class="no-img">No image</span>
            <?php endif; ?>
          </td>
          <td><?= htmlspecialchars($row['created_at'] ?? '-') ?></td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="6">No posts found.</td></tr>
    <?php endif; ?>
  </tbody>
</table>

</body>
</html>
