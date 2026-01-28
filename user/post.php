<?php
// Start the session to get user data
session_start();

// Database connection
$servername = "localhost";
$username = "root"; // Your DB username
$password = ""; // Your DB password
$dbname = "blog_project";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "You must be logged in to comment!";
    exit;
}

$userId = $_SESSION['user_id'];
$userName = $_SESSION['username']; // Assuming the username is stored in the session

// Insert comment
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
    $comment = $_POST['comment'];

    if (!empty($comment)) {
        // Insert comment into the database
        $sql = "INSERT INTO comments (user_id, name, comment) VALUES ('$userId', '$userName', '$comment')";
        if ($conn->query($sql) === TRUE) {
            echo "New comment added successfully.";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } else {
        echo "Comment cannot be empty!";
    }
}

// Fetch comments
$sql = "SELECT * FROM comments ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comment Section</title>
</head>
<body>
    <h1>Leave a Comment</h1>

    <!-- Comment Form -->
    <form method="POST" action="">
        <textarea name="comment" placeholder="Your Comment" required></textarea><br><br>
        <button type="submit" name="submit">Post Comment</button>
    </form>

    <hr>

    <!-- Display Comments -->
    <h2>Comments:</h2>
    <?php
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<p><strong>" . htmlspecialchars($row['name']) . "</strong> said:</p>";
            echo "<p>" . nl2br(htmlspecialchars($row['comment'])) . "</p>";
            echo "<p><em>Posted on: " . $row['created_at'] . "</em></p>";
            echo "<hr>";
        }
    } else {
        echo "No comments yet.";
    }

    $conn->close();
    ?>
</body>
</html>
