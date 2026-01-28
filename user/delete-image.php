<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php'); exit;
}
$uid = (int)$_SESSION['user_id'];

if (!isset($_GET['file'])) {
    die("No file specified!");
}

$file = basename($_GET['file']); // सुरक्षा के लिए basename
$filepath = __DIR__ . "/uploads/{$uid}/" . $file;

if (!file_exists($filepath)) {
    die("File does not exist!");
}

// Delete the file
if (unlink($filepath)) {
    header("Location: my-images.php?msg=deleted"); // Redirect to images page
    exit;
} else {
    die("Failed to delete the file!");
}
