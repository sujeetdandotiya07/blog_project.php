<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header('Location: ../login.php'); exit;
}
$uid = (int)$_SESSION['user_id'];

/* -------- CONFIG -------- */
$allowedExt = ['jpg','jpeg','png','gif','webp'];
$debug = isset($_GET['debug']); // ?debug=1 से चालू

/* -------- HELPERS -------- */
function url_join(...$parts) {
  $out = [];
  foreach ($parts as $i => $p) {
    $p = trim($p);
    $p = ($i === 0 && preg_match('~^https?://~i', $p)) ? rtrim($p, "/\\") : trim($p, "/\\");
    if ($p !== '') $out[] = $p;
  }
  return implode('/', $out);
}
function current_base_url() {
  $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['SERVER_PORT'] ?? '') == 443);
  $scheme = $https ? 'https' : 'http';
  $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
  $scriptDir = rtrim(str_replace('\\','/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
  return $scheme . '://' . $host . ($scriptDir ? $scriptDir : '');
}

/* -------- TRY PER-USER UPLOADS FOLDER FIRST -------- */
$tryFs = [
  __DIR__ . "/uploads/{$uid}",          // user/uploads/{uid}
  dirname(__DIR__) . "/uploads/{$uid}", // ../uploads/{uid} (fallback)
];
$uploadsFs = null;
$uploadsUrlBase = null;

foreach ($tryFs as $p) {
  if (is_dir($p)) {
    $uploadsFs = realpath($p);
    if (strpos($uploadsFs, realpath(__DIR__)) === 0) {
      $uploadsUrlBase = url_join(current_base_url(), 'uploads', (string)$uid);
    } else {
      $uploadsUrlBase = url_join(dirname(current_base_url()), 'uploads', (string)$uid);
    }
    break;
  }
}

$images = [];
$source = 'fs';

if (!$uploadsFs) {
  $source = 'db';
  include('../includes/db.php'); // sets $conn
  if (!$conn) { http_response_code(500); exit('DB connection missing'); }

  $stmt = $conn->prepare("SELECT image, created_at FROM posts WHERE user_id = ? AND image IS NOT NULL AND image <> '' ORDER BY created_at DESC");
  $stmt->bind_param("i", $uid);
  $stmt->execute();
  $res = $stmt->get_result();

  while ($row = $res->fetch_assoc()) {
    $file = trim((string)$row['image']);
    if ($file === '') continue;
    $images[] = $file;
  }
  $stmt->close();
}

if ($source === 'fs') {
  $files = @scandir($uploadsFs) ?: [];
  foreach ($files as $f) {
    if ($f === '.' || $f === '..') continue;
    $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
    if (in_array($ext, $allowedExt)) {
      $images[] = $f;
    }
  }

  usort($images, function($a, $b) use ($uploadsFs) {
    $ma = @filemtime($uploadsFs . DIRECTORY_SEPARATOR . $a) ?: 0;
    $mb = @filemtime($uploadsFs . DIRECTORY_SEPARATOR . $b) ?: 0;
    return $mb <=> $ma;
  });
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>My Uploaded Images</title>
<style>
  body { font-family: system-ui, sans-serif; background:#f5f5f7; margin:20px; }
  h2 { text-align:center; }
  .note { max-width:900px; margin:10px auto; color:#555; }
  .grid { max-width:1000px; margin:20px auto; display:grid; grid-template-columns: repeat(auto-fill,minmax(180px,1fr)); gap:16px; }
  .card { background:#fff; border:1px solid #eee; border-radius:10px; padding:10px; box-shadow:0 1px 6px rgba(0,0,0,.06); text-align:center; }
  .card img { width:100%; height:150px; object-fit:cover; border-radius:8px; }
  .card a { text-decoration:none; font-size:14px; margin:0 4px; color:#007bff; }
  .card a:hover { text-decoration:underline; }
  code { background:#fff; padding:2px 6px; border:1px solid #eee; border-radius:6px; }
  .debug { max-width:1000px; margin:16px auto; background:#fff; border:1px dashed #ccc; padding:12px; border-radius:8px; }
</style>
</head>
<body>
  <h2>📁 My Uploaded Images</h2>

  <div class="note">
    <div><b>Mode:</b> <code><?=htmlspecialchars($source)?></code></div>
    <?php if ($source === 'fs'): ?>
      <div><b>FS Path:</b> <code><?=htmlspecialchars($uploadsFs)?></code></div>
      <div><b>URL Base:</b> <code><?=htmlspecialchars($uploadsUrlBase)?></code></div>
    <?php else: ?>
      <div>Using database listing from <code>posts</code> for user_id = <?= (int)$uid ?></div>
    <?php endif; ?>
  </div>

  <?php if (empty($images)): ?>
    <p style="text-align:center;color:#666">No images found for your account.</p>
  <?php else: ?>
    <div class="grid">
      <?php foreach ($images as $img):
        if ($source === 'fs') {
          $imgUrl = url_join($uploadsUrlBase, rawurlencode($img));
        } else {
          $userPathFs  = __DIR__ . "/uploads/{$uid}/{$img}";
          $userPathUrl = "uploads/{$uid}/" . rawurlencode($img);
          if (is_file($userPathFs)) {
            $imgUrl = $userPathUrl;
          } else {
            $flatFs  = __DIR__ . "/uploads/{$img}";
            $flatUrl = "uploads/" . rawurlencode($img);
            if (is_file($flatFs)) {
              $imgUrl = $flatUrl;
            } else {
              $rootFs  = dirname(__DIR__) . "/uploads/{$img}";
              $rootUrl = "../uploads/" . rawurlencode($img);
              $imgUrl = is_file($rootFs) ? $rootUrl : $userPathUrl;
            }
          }
        }
      ?>
        <div class="card">
          <img src="<?= htmlspecialchars($imgUrl) ?>" alt="">
          <div style="margin-top:8px; font-size:13px; color:#444">
            <div><?= htmlspecialchars($img) ?></div>
            <div style="margin-top:6px;">
              <a href="edit-image.php?file=<?= urlencode($img) ?>">✏️ Edit</a>
              <a href="delete-image.php?file=<?= urlencode($img) ?>" onclick="return confirm('Are you sure you want to delete this image?');">🗑️ Delete</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <?php if ($debug): ?>
    <div class="debug">
      <b>DEBUG</b><br>
      SCRIPT_NAME: <code><?=htmlspecialchars($_SERVER['SCRIPT_NAME'] ?? '')?></code><br>
      BASE URL: <code><?=htmlspecialchars(current_base_url())?></code><br>
      Tried FS Paths (per-user):
      <ul>
        <li><code><?=htmlspecialchars(__DIR__ . "/uploads/{$uid}")?></code> <?= is_dir(__DIR__ . "/uploads/{$uid}") ? '✅' : '❌'; ?></li>
        <li><code><?=htmlspecialchars(dirname(__DIR__) . "/uploads/{$uid}")?></code> <?= is_dir(dirname(__DIR__) . "/uploads/{$uid}") ? '✅' : '❌'; ?></li>
      </ul>
    </div>
  <?php endif; ?>
</body>
</html>
