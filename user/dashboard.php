<?php
session_start();

// ---------- DB CONNECTION ----------
include('../includes/db.php'); // should set $conn (mysqli)
if (!$conn) die("DB connection not established");

// ---------- SET USERNAME IN SESSION ----------
if (isset($_SESSION['user_id']) && !isset($_SESSION['username'])) {
    $uid = (int)$_SESSION['user_id'];
    $stmtU = $conn->prepare("SELECT username FROM users WHERE id = ? LIMIT 1");
    $stmtU->bind_param("i", $uid);
    $stmtU->execute();
    $resU = $stmtU->get_result();
    if ($resU && $resU->num_rows > 0) {
        $user = $resU->fetch_assoc();
        $_SESSION['username'] = $user['username'];
    }
    $stmtU->close();
}

/* ---------- Helper: resolve image URL (supports per-user folders + admin) ---------- */
function resolve_image_url(array $row): ?string {
    $raw = trim((string)($row['image'] ?? ''));
    if ($raw === '') return null;

    $filename = basename($raw);
    $ownerId  = isset($row['user_id']) ? (int)$row['user_id'] : null;

    $candidates = [];

    // 1) Admin upload (flat ../uploads/)
    if ($ownerId === 1) {
        $fs = __DIR__ . "/../uploads/" . $filename;
        $url = "../uploads/" . rawurlencode($filename);
        $candidates[] = [$fs, $url];
    }

    // 2) per-user folder
    if (!empty($ownerId)) {
        $fs  = __DIR__ . "/uploads/{$ownerId}/{$filename}";
        $url = "uploads/{$ownerId}/" . rawurlencode($filename);
        $candidates[] = [$fs, $url];
    }

    // 3) legacy / root uploads
    $candidates[] = [__DIR__ . "/uploads/{$filename}", "uploads/" . rawurlencode($filename)];
    $candidates[] = [dirname(__DIR__) . "/uploads/{$filename}", "../uploads/" . rawurlencode($filename)];

    foreach ($candidates as [$fs, $url]) {
        if (is_file($fs)) return $url;
    }

    // fallback
    return !empty($ownerId) ? "uploads/{$ownerId}/" . rawurlencode($filename) : "uploads/" . rawurlencode($filename);
}
?>

<style>
body { font-family: 'Segoe UI', sans-serif; background: #f5f7fc; color: #333; margin-left:230px; padding:40px 10px; }
.sidebar { position: fixed; top:0; left:0; width:220px; height:100vh; background: rgba(255,255,255,0.6); backdrop-filter: blur(12px); padding:20px 15px; display:flex; flex-direction:column; gap:12px; overflow-y:auto; }
.user-box { background: rgba(0,180,219,0.1); border:1px solid rgba(0,180,219,0.4); border-radius:8px; padding:10px; text-align:center; font-weight:bold; color:#007bff; margin-bottom:20px; }
.sidebar a { color:#007bff; text-decoration:none; font-weight:500; padding:8px 10px; border-radius:6px; transition:.2s; }
.sidebar a:hover { background:#007bff; color:#fff; }
.post { background: rgba(255,255,255,0.2); border-radius:14px; margin:30px auto; padding:20px; max-width:700px; text-align:center; backdrop-filter: blur(10px); box-shadow:0 5px 20px rgba(0,0,0,0.2); }
.post img { max-width:100%; border-radius:10px; cursor:pointer; }
.meta { color:#666; font-size:13px; margin-top:6px; }
.like-comment { display:flex; gap:20px; margin-top:10px; justify-content:center; flex-wrap:wrap; }
button { background:#fdfdfdff; color:black; border:none; padding:10px 16px; border-radius:6px; cursor:pointer; font-size:15px; }
button:hover { background:#0083b0; color:#fff; }
</style>

<div class="sidebar">
  <div class="user-box">
    👋 Welcome,<br>
    <?= htmlspecialchars($_SESSION['username'] ?? 'Guest') ?>
  </div>
  <a href="#">🏠 Home</a>
  <a href="list_image.php">🖼️ My Post</a>
  <a href="add_post.php">📝 Add Post</a>
  <a href="logout.php">🚪 Logout</a>
</div>

<?php
// ---------- FETCH ALL POSTS ----------
$sql = "
  SELECT p.*, u.username
  FROM posts p
  LEFT JOIN users u ON u.id = p.user_id
  ORDER BY p.created_at DESC
";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    echo "<h2>Latest Posts (All Users)</h2>";

    $stmtLikes    = $conn->prepare("SELECT COUNT(*) AS total FROM likes WHERE post_id = ?");
    $stmtComments = $conn->prepare("SELECT COUNT(*) AS total FROM comments WHERE post_id = ?");

    while ($row = $result->fetch_assoc()) {
        $post_id = (int)$row['id'];

        // Likes
        $likes = 0;
        if ($stmtLikes) {
            $stmtLikes->bind_param("i", $post_id);
            $stmtLikes->execute();
            $resL = $stmtLikes->get_result();
            $likes = ($resL && $resL->num_rows) ? (int)$resL->fetch_assoc()['total'] : 0;
        }

        // Comments
        $comments = 0;
        if ($stmtComments) {
            $stmtComments->bind_param("i", $post_id);
            $stmtComments->execute();
            $resC = $stmtComments->get_result();
            $comments = ($resC && $resC->num_rows) ? (int)$resC->fetch_assoc()['total'] : 0;
        }

        // Image URL
        $imgUrl = resolve_image_url($row);

        echo "<div class='post'>";
        if (!empty($imgUrl)) {
            echo "<img src='".htmlspecialchars($imgUrl)."' alt='".htmlspecialchars($row['title'])."'>";
        }

        echo "<h3>".htmlspecialchars($row['title'])."</h3>";
        $uname = $row['username'] ?? 'User';
        $when  = $row['created_at'] ?? '';
        echo "<div class='meta'>By ".htmlspecialchars($uname)." • ".htmlspecialchars($when)."</div>";

        $content = trim((string)$row['content']);
        $snippet = mb_substr($content, 0, 150);
        echo "<p style='margin-top:8px;'>".nl2br(htmlspecialchars($snippet)).(mb_strlen($content) > 150 ? "..." : "")."</p>";

        echo "<div class='like-comment'>";
        echo "<button onclick='likePost($post_id)'>❤️ Like ($likes)</button>";
        echo "<button onclick=\"window.location='post.php?id=$post_id'\">💬 Comments ($comments)</button>";
        echo "</div>";
        echo "</div>";
    }

    if ($stmtLikes) $stmtLikes->close();
    if ($stmtComments) $stmtComments->close();

} else {
    echo "<p style='text-align:center;'>No posts available.</p>";
}
?>

<script>
function likePost(postId) {
  fetch('../like_post.php', {
    method: 'POST',
    headers: {'Content-Type':'application/x-www-form-urlencoded'},
    body: 'post_id=' + encodeURIComponent(postId)
  })
  .then(res => res.text())
  .then(data => { alert(data); location.reload(); });
}
</script>
