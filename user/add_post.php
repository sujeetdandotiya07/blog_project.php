<?php
// add_post.php (FINAL REPLACEMENT)
session_start();
require __DIR__ . '/config.php';

// -------- LOGIN GUARD --------
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}
$ownerId = (int)$_SESSION['user_id'];

// -------- Ensure uploads/{user_id} exists --------
$uploadsRoot = __DIR__ . '/uploads';
if (!is_dir($uploadsRoot)) {
    mkdir($uploadsRoot, 0755, true);
}
$userDir = $uploadsRoot . '/' . $ownerId;
if (!is_dir($userDir)) {
    mkdir($userDir, 0755, true);
}

// -------- CSRF --------
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$errors = [];
$success = false;
$uploadedImage = null; // filename only (not path)
$uploadedImageUrl = null; // browser URL to show after success

// Sticky values
$title   = $title   ?? '';
$content = $content ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // CSRF Check
    if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
        $errors[] = 'Invalid form token.';
    }

    // Inputs
    $title   = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if ($title === '' || mb_strlen($title) > 200) {
        $errors[] = 'Title required (max 200 chars).';
    }
    if ($content === '') {
        $errors[] = 'Content required.';
    }

    // Optional image
    $imageName = null;

    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Error while uploading image.';
        } else {
            // Validate type & size
            $allowed = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/gif'  => 'gif',
                'image/webp' => 'webp',
            ];

            // MIME check
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime  = $finfo->file($_FILES['image']['tmp_name']) ?: '';

            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG, GIF, WEBP allowed.';
            }

            // Size <= 2MB
            if (($_FILES['image']['size'] ?? 0) > 2 * 1024 * 1024) {
                $errors[] = 'Max image size: 2MB.';
            }

            if (!$errors) {
                $ext = $allowed[$mime];
                $imageName = bin2hex(random_bytes(8)) . '.' . $ext;
                $dest = $userDir . '/' . $imageName;

                if (!move_uploaded_file($_FILES['image']['tmp_name'], $dest)) {
                    $errors[] = 'Failed to save image.';
                }
            }
        }
    }

    // Insert into DB (save owner)
    if (!$errors) {
        // IMPORTANT: posts table must have user_id column
        $stmt = $pdo->prepare("INSERT INTO posts (title, content, image, user_id) VALUES (:t, :c, :i, :uid)");
        $stmt->execute([
            ':t'   => $title,
            ':c'   => $content,
            ':i'   => $imageName, // can be null
            ':uid' => $ownerId,
        ]);

        $success = true;
        if ($imageName) {
            // URL will include user_id folder
            $uploadedImage = $imageName;
            $uploadedImageUrl = 'uploads/' . $ownerId . '/' . rawurlencode($imageName);
        }

        // New CSRF for next submit
        $_SESSION['csrf'] = bin2hex(random_bytes(32));

        // Clear form
        $title = '';
        $content = '';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Add Post</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
  body{font-family:system-ui, -apple-system, Segoe UI, Arial; margin:24px; max-width:760px}
  h2{margin-bottom:14px}
  .card{border:1px solid #eee; border-radius:12px; padding:16px}
  label{display:block; margin-top:10px; font-weight:600}
  input[type="text"], textarea, input[type="file"]{width:100%; padding:10px; border:1px solid #ccc; border-radius:8px}
  textarea{height:140px}
  .btn{margin-top:12px; padding:10px 16px; background:#111; color:#fff; border:0; border-radius:8px; cursor:pointer}
  .msg{padding:10px 14px; border-radius:10px; margin-bottom:12px}
  .error{background:#ffe9e9; color:#8a1a1a}
  .success{background:#eaffe5; color:#176b22}
  .preview-wrap{margin-top:12px}
  .preview-box{margin-top:6px; border:1px dashed #bbb; border-radius:12px; padding:10px; display:flex; align-items:center; justify-content:center; background:#fafafa; aspect-ratio:4/3; max-width:360px; overflow:hidden}
  .preview-box img{max-width:100%; max-height:100%; object-fit:cover}
  .uploaded{margin-top:18px}
</style>
</head>
<body>

<h2>Add New Post</h2>

<?php if ($errors): ?>
  <div class="msg error">
    <?php foreach ($errors as $e): ?>
      <div>• <?= htmlspecialchars($e) ?></div>
    <?php endforeach; ?>
  </div>
<?php elseif ($success): ?>
  <div class="msg success">✅ Post added successfully!</div>
<?php endif; ?>

<!-- Show the uploaded image after successful submit -->
<?php if ($success && !empty($uploadedImageUrl)): ?>
  <div class="uploaded">
    <strong>Your uploaded image:</strong>
    <div class="preview-box" style="max-width:420px;">
      <img src="<?= htmlspecialchars($uploadedImageUrl) ?>" alt="Uploaded image">
    </div>
  </div>
<?php endif; ?>

<form class="card" method="post" enctype="multipart/form-data" novalidate>
  <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">

  <label>Title</label>
  <input type="text" name="title" maxlength="200" value="<?= htmlspecialchars($title) ?>" required>

  <label>Content</label>
  <textarea name="content" required><?= htmlspecialchars($content) ?></textarea>

  <label>Image (optional)</label>
  <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.gif,.webp">

  <!-- Live preview (before upload) -->
  <div class="preview-wrap">
    <strong>Preview (before upload):</strong>
    <div class="preview-box">
      <img id="previewImg" alt="" style="display:none;">
      <span id="previewText" style="color:#666;">No image selected</span>
    </div>
  </div>

  <button class="btn" type="submit">Upload</button>
</form>

<p style="margin-top:14px;">
  <a href="list-posts.php">View My Posts</a>
</p>

<script>
  // Client-side live preview
  const input = document.getElementById('image');
  const img   = document.getElementById('previewImg');
  const text  = document.getElementById('previewText');

  const MAX_SIZE = 2 * 1024 * 1024;
  const ALLOWED  = ['image/jpeg','image/png','image/gif','image/webp'];

  input.addEventListener('change', function () {
    const file = this.files && this.files[0];
    if (!file) {
      img.style.display = 'none';
      img.src = '';
      text.style.display = 'block';
      return;
    }

    if (!ALLOWED.includes(file.type)) {
      alert('Only JPG, PNG, GIF, WEBP allowed.');
      this.value = '';
      img.style.display = 'none';
      img.src = '';
      text.style.display = 'block';
      return;
    }
    if (file.size > MAX_SIZE) {
      alert('Max image size: 5MB.');
      this.value = '';
      img.style.display = 'none';
      img.src = '';
      text.style.display = 'block';
      return;
    }

    const url = URL.createObjectURL(file);
    img.src = url;
    img.style.display = 'block';
    text.style.display = 'none';
  });
</script>

</body>
</html>
