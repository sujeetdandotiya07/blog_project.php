<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php'); exit;
}
$uid = (int)$_SESSION['user_id'];

if (!isset($_GET['file'])) {
    die("No file specified!");
}

$oldFile = basename($_GET['file']); // सुरक्षा के लिए basename
$oldPath = __DIR__ . "/uploads/{$uid}/" . $oldFile;

if (!file_exists($oldPath)) {
    die("File does not exist!");
}

$allowedExt = ['jpg','jpeg','png','gif','webp'];
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['new_image'])) {
    $file = $_FILES['new_image'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowedExt)) {
        $msg = "Invalid file type!";
    } elseif ($file['error'] !== 0) {
        $msg = "Upload error!";
    } else {
        $newName = $oldFile; // replace the old file
        $dest = __DIR__ . "/uploads/{$uid}/" . $newName;

        if (move_uploaded_file($file['tmp_name'], $dest)) {
            header("Location: my-images.php?msg=updated");
            exit;
        } else {
            $msg = "Failed to replace the image!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Image</title>
<style>
body { font-family: system-ui, sans-serif; margin:40px; background:#f5f5f7; }
form { max-width:400px; margin:auto; padding:20px; background:#fff; border:1px solid #ddd; border-radius:8px; }
img { max-width:100%; margin-bottom:10px; }
button { padding:8px 16px; background:#007bff; color:#fff; border:none; border-radius:4px; cursor:pointer; }
button:hover { background:#0056b3; }
.msg { color:red; margin-bottom:10px; }
</style>
</head>
<body>
<h2 style="text-align:center;">Edit Image</h2>

<form method="POST" enctype="multipart/form-data">
    <?php if($msg): ?>
        <div class="msg"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <img src="uploads/<?= $uid ?>/<?= htmlspecialchars($oldFile) ?>" alt="Current Image">
    <label>Select new image to replace:</label><br><br>
    <input type="file" name="new_image" required><br><br>
    <button type="submit">Update Image</button>
</form>
</body>
</html>
