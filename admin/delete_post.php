<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

require __DIR__ . '/../includes/db.php';

// ------------------ GET ID ------------------
if(!isset($_GET['id'])){
    die("No Post ID found!");
}

$post_id = intval($_GET['id']);  // sanitize

// --------------- SELECT IMAGE ---------------
$img_sql = $conn->prepare("SELECT image FROM posts WHERE id = ?");  // <-- replace id if different
if(!$img_sql){ die("SELECT Error: ".$conn->error); }

$img_sql->bind_param("i", $post_id);
$img_sql->execute();
$img_sql->bind_result($image);
$img_sql->fetch();
$img_sql->close();

// --------------- DELETE POST ----------------
$delete_sql = $conn->prepare("DELETE FROM posts WHERE id = ?");     // <-- replace id if needed
if(!$delete_sql){ die("DELETE Error: ".$conn->error); }

$delete_sql->bind_param("i", $post_id);
$delete_sql->execute();
$delete_sql->close();

// --------------- DELETE IMAGE FILE ----------
if(!empty($image)){
    $filePath = __DIR__ . '/../user/' . $image;  // <---- IMPORTANT path changed

    if(file_exists($filePath)){
        unlink($filePath);
    }
}

echo "<script>alert('Post Deleted Successfully!'); window.location='dashboard.php';</script>";
?>
