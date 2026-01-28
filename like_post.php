<?php
include('includes/db.php');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo "Please login to like posts.";
    exit();
}

$user_id = $_SESSION['user_id'];
$post_id = intval($_POST['post_id']);

$check = $conn->prepare("SELECT * FROM likes WHERE user_id=? AND post_id=?");
$check->bind_param("ii", $user_id, $post_id);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    // unlike
    $delete = $conn->prepare("DELETE FROM likes WHERE user_id=? AND post_id=?");
    $delete->bind_param("ii", $user_id, $post_id);
    $delete->execute();
    echo "Like removed.";
} else {
    // add like
    $insert = $conn->prepare("INSERT INTO likes (user_id, post_id) VALUES (?, ?)");
    $insert->bind_param("ii", $user_id, $post_id);
    $insert->execute();
    echo "Liked!";
}
?>
