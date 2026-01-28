<?php include('includes/db.php'); ?>

<?php session_start(); ?>

<style>
body {
  font-family: 'Segoe UI', sans-serif;
  background: linear-gradient(135deg, #f5f7fcff, #fbfcffff);
  color: #e9f170ff;
  padding: 40px 10px;
}
h2 {
  text-align: center;
  margin-bottom: 40px;
  font-size: 2em;
}
.post {
  background: rgba(255,255,255,0.1);
  border-radius: 14px;
  margin: 30px auto;
  padding: 20px;
  max-width: 700px;
  text-align: center;
  backdrop-filter: blur(10px);
  box-shadow: 0 5px 20px rgba(0,0,0,0.3);
}
.post img {
  max-width: 100%;
  border-radius: 10px;
  cursor: pointer;
}
.like-comment {
  display: flex;
  justify-content: center;
  gap: 20px;
  margin-top: 10px;
}
button {
  background: #00b4db;
  color: white;
  border: none;
  padding: 10px 16px;
  border-radius: 6px;
  cursor: pointer;
  font-size: 15px;
}
button:hover { background: #0083b0; }
</style>



<?php
$query = "SELECT * FROM posts ORDER BY created_at DESC";
$result = $conn->query($query);

if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $post_id = $row['id'];

    // total likes & comments count
    $likes = $conn->query("SELECT COUNT(*) AS total FROM likes WHERE post_id = $post_id")->fetch_assoc()['total'];
    $comments = $conn->query("SELECT COUNT(*) AS total FROM comments WHERE post_id = $post_id")->fetch_assoc()['total'];

    echo "<div class='post'>";
    echo "<img src='uploads/".htmlspecialchars($row['image'])."' alt='".htmlspecialchars($row['title'])."'>";
    echo "<h3>".htmlspecialchars($row['title'])."</h3>";
    echo "<p>".substr(htmlspecialchars($row['content']),0,150)."...</p>";

    echo "<div class='like-comment'>";
    
    if (isset($_SESSION['user_id'])) {
      echo "<button onclick='likePost($post_id)'>❤️ Like ($likes)</button>";
      echo "<button onclick=\"window.location='post.php?id=$post_id'\">💬 Comments ($comments)</button>";
    } else {
      echo "<button onclick=\"alert('Please login to like posts!')\">❤️ Like ($likes)</button>";
      echo "<button onclick=\"window.location='post.php?id=$post_id'\">💬 Comments ($comments)</button>";
    }

    echo "</div>";
    echo "</div>";
  }
} else {
  echo "<p style='text-align:center;'>No posts available.</p>";
}
?>

<script>
// 🧡 Like Post (AJAX)
function likePost(postId) {
  fetch('like_post.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: 'post_id=' + postId
  })
  .then(res => res.text())
  .then(data => {
    alert(data);
    location.reload();
  });
}
</script>
