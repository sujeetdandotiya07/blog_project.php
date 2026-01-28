<?php include('includes/db.php'); ?>
<?php include('includes/header.php'); ?>

<?php
if (isset($_GET['query'])) {
  $search = $_GET['query'];
  echo "<h2>Search results for: " . htmlspecialchars($search) . "</h2>";

  $query = "SELECT * FROM posts WHERE title LIKE '%$search%' OR content LIKE '%$search%'";
  $result = $conn->query($query);

  if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
      echo "<div class='post'>";
      echo "<img src='uploads/".$row['image']."' alt='".$row['title']."'>";
      echo "<h3><a href='post.php?id=".$row['id']."'>".$row['title']."</a></h3>";
      echo "<p>".substr($row['content'], 0, 200)."...</p>";
      echo "</div>";
    }
  } else {
    echo "<p>No results found.</p>";
  }
} else {
  echo "<p>No search query entered.</p>";
}
?>

<?php include('includes/footer.php'); ?>
