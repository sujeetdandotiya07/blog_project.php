<?php
session_start();
include '../includes/db.php';

// ---------- LOGIN GUARD ----------
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

// ---------- Helper: Resolve Image URL ----------
function resolve_image_url(array $row): ?string {
    $raw = $row['image'] ?? '';
    if (!$raw) return null;

    $ownerId = isset($row['user_id']) ? (int)$row['user_id'] : 0;
    $filename = basename($raw);
    if (!$filename) return null;

    // Try multiple possible locations
    $paths = [
        ["../user/uploads/{$ownerId}/{$filename}", "uploads/{$ownerId}/{$filename}"], // per-user folder
        ["../uploads/{$ownerId}/{$filename}", "../uploads/{$ownerId}/{$filename}"],   // old folder
        ["../user/uploads/{$filename}", "uploads/{$filename}"],                       // fallback
        ["../uploads/{$filename}", "../uploads/{$filename}"]                          // fallback
    ];

    foreach ($paths as [$fs, $url]) {
        if (file_exists($fs)) return $url;
    }

    // Default fallback
    return "../uploads/{$ownerId}/{$filename}";
}

// ---------- Fetch All Posts ----------
$sql = "
    SELECT p.*, u.username
    FROM posts p
    LEFT JOIN users u ON u.id = p.user_id
    ORDER BY p.created_at DESC
";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>All Posts - Admin</title>
<style>
body { font-family: Arial, sans-serif; background: #f4f7f9; margin:0; }
header { background: #0072ff; color: white; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; }
header h1 { margin:0; font-size:24px; }
.logout-btn { background:#ff4b5c; border:none; color:white; padding:10px 16px; border-radius:6px; cursor:pointer; font-weight:bold; }
.container { max-width:1100px; margin:30px auto; background:white; padding:25px 40px; border-radius:12px; box-shadow:0 5px 20px rgba(0,0,0,0.1); }
h2 { margin-top:0; color:#333; }
.add-post { display:inline-block; background:#0072ff; color:white; text-decoration:none; padding:10px 18px; border-radius:8px; margin-bottom:20px; font-weight:600; }
.add-post:hover { background:#005ed1; }

table { width:100%; border-collapse: collapse; }
table th, table td { border:1px solid #ddd; padding:12px 14px; text-align:left; }
table th { background:#0072ff; color:white; }
.thumb { width:90px; height:80px; object-fit:cover; border-radius:8px; cursor:pointer; transition: transform 0.25s; }
.thumb:hover { transform: scale(1.05); }
.image-overlay { display:none; position:fixed; left:0; top:0; width:100%; height:100%; background: rgba(0,0,0,0.85); z-index:9999; justify-content:center; align-items:center; }
.image-overlay img { max-width:90%; max-height:90%; border-radius:10px; }
.image-overlay span { position:absolute; top:20px; right:40px; font-size:40px; color:#fff; font-weight:bold; cursor:pointer; }
.btn-edit { background:#0072ff; color:white; border:none; padding:6px 10px; border-radius:6px; cursor:pointer; }
.btn-delete { background:#ff4b5c; color:white; border:none; padding:6px 10px; border-radius:6px; cursor:pointer; }
.admin-post { background:#f0f8ff; } /* Admin posts highlight */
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
<h2>All Posts (Admin + Users)</h2>
<a href="add_post.php" class="add-post">+ Add New Post</a>

<table>
<thead>
<tr>
<th>Image</th>
<th>Title</th>
<th>Author</th>
<th>Date</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php if($result && $result->num_rows > 0): ?>
<?php while($row = $result->fetch_assoc()): ?>
<tr class="<?= ($row['user_id'] == 1) ? 'admin-post' : '' ?>">
<td>
<?php
$imgUrl = resolve_image_url($row);
if($imgUrl && file_exists(__DIR__ . '/' . $imgUrl)){
    echo "<img src='".htmlspecialchars($imgUrl)."' class='thumb' onclick=\"showImage('".htmlspecialchars($imgUrl)."')\">";
}else{
    echo "<span style='color:#999;'>No Image</span>";
}
?>
</td>
<td><?= htmlspecialchars($row['title']) ?></td>
<td><?= htmlspecialchars($row['username'] ?? 'Unknown') ?></td>
<td><?= date('d M Y', strtotime($row['created_at'])) ?></td>
<td>
<a href="edit_post.php?id=<?= $row['id'] ?>"><button class="btn-edit">Edit</button></a>
<a href="delete_post.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure?');"><button class="btn-delete">Delete</button></a>
</td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr><td colspan="5" style="text-align:center;">No posts found</td></tr>
<?php endif; ?>
</tbody>
</table>
</div>

<div id="overlay" class="image-overlay" onclick="closeImage()">
<span>&times;</span>
<img id="overlayImg" src="" alt="">
</div>

<script>
function showImage(src){
  const o = document.getElementById('overlay');
  const img = document.getElementById('overlayImg');
  img.src = src;
  o.style.display = 'flex';
}
function closeImage(){
  document.getElementById('overlay').style.display = 'none';
}
</script>

</body>
</html>
