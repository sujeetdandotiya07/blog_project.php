<?php include('includes/db.php'); ?>
<?php include('includes/header.php'); ?>

<?php
if (isset($_GET['id'])) {
  $id = $_GET['id'];
  $query = "SELECT * FROM posts WHERE id=$id";
  $result = $conn->query($query);

  if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo "<div class='single-post'>";
    echo "<h2>".$row['title']."</h2>";
    echo "<img src='uploads/".$row['image']."' alt='".$row['title']."'>";
    echo "<p>".$row['content']."</p>";
    echo "<p><b>Category:</b> ".$row['category']."</p>";
    echo "<p><i>Published on: ".$row['created_at']."</i></p>";
    echo "</div>";
  } else {
    echo "<p>Post not found!</p>";
  }
} else {
  echo "<p>No post selected.</p>";
}
?>

<?php include('includes/footer.php'); ?>
