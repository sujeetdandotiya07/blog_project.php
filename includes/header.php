<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Travel Blog</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header>
    <h1>🌏 Welcome To My  Blog</h1>
    <nav>
      <a href="index.php">Home</a>
      <a href="category.php?category=beach">Beach</a>
      <a href="category.php?category=mountain">Mountain</a>
      <a href="category.php?category=city">City</a>
       <a href="main_index.php">Post</a>
      <a href="about.php">About</a>
      <a href="admin/login.php">Admin</a>
      <a href="user/login.php">User</a>
    </nav>
    
    <form action="search.php" method="GET">
      <input type="text" name="query" placeholder="Search...">
      <button type="submit">Search</button>
    </form>
  </header>
  <main>
