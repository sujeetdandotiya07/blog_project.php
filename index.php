<?php
$posts = [
    [
        "category" => "Fort",
        "title" => "Gwalior Fort",
        "date" => "Nov 12, 2025",
        "image" => "image/1.jpg",
        "link" => "#"
    ],
    [
        "category" => "ANNOUNCEMENTS",
        "title" => "Instagram Teen Accounts Will Be Guided by PG-13 Ratings",
        "date" => "October 14, 2025",
        "image" => "image/2.jpg",
        "link" => "#"
    ],
    [
        "category" => "TIPS & TRICKS",
        "title" => "Instagram Notes Ideas For 2025",
        "date" => "October 7, 2025",
        "image" => "admin/image/1.jpg",
        "link" => "#"
    ],
    [
        "category" => "ANNOUNCEMENTS",
        "title" => "Protecting Teens & Schools: Instagram’s New Safety Programs",
        "date" => "September 26, 2025",
        "image" => "admin/image/2.jpg",
        "link" => "#"
    ],
    [
        "category" => "ANNOUNCEMENTS",
        "title" => "'The Summer I Turned Pretty' Cast on Instagram’s Close Friends Only Podcast",
        "date" => "September 18, 2025",
        "image" => "admin/image/3.jpg",
        "link" => "#"
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Blog</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fafafa;
            margin: 0;
            padding: 0;
        }

        header {
            background: #fff;
            padding: 20px 40px;
            border-bottom: 1px solid #ddd;
        }

        header h1 {
            margin: 0;
            color: #333;
        }

        .nav-links {
            text-align: center;
            margin-top: 10px;
        }

        .nav-links a {
            text-decoration: none;
            color: #0077cc;
            margin: 0 10px; /* 👈 यह spacing देगा */
            font-weight: bold;
        }

        .nav-links a:hover {
            color: #ff6600;
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .featured {
            text-align: center;
            background: #f7f3ff;
            border-radius: 10px;
            padding: 40px;
            margin-bottom: 40px;
        }

        .featured img {
            width: 900px;
            margin: 20px 0;
        }

        .featured h2 {
            font-size: 80px;
            color: #222;
        }

        .posts {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .card {
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }

        .card:hover {
            transform: scale(1.02);
        }

        .card img {
            width: 100%;
            height: 160px;
            object-fit: cover;
        }

        .card-content {
            padding: 15px;
        }

        .category {
            font-size: 12px;
            color: #7b3ff3;
            font-weight: bold;
        }

        .title {
            font-size: 16px;
            font-weight: bold;
            margin: 8px 0;
            color: #111;
        }

        .date {
            font-size: 13px;
            color: #888;
        }
    </style>
</head>
<body>

<header>
    <center><h1>Welcome To My Blog</h1></center>
    <div style="text-align: right;">
        <a href="admin/login.php">Admin</a>
    </div>
</header>

<div class="container">

    <!-- Navigation Links -->
    <div class="nav-links">
        <a href="#">🏠 Home</a>
        <a href="#">📝 Post</a>
        <a href="#">ℹ️ About</a>
        <a href="user/login.php">👤Login</a>
    </div>

    <!-- Featured Section -->
    <div class="featured">
        <h2>Introducing My Blog</h2>
        <img src="image/ChatGPT Image Dec 7, 2025, 09_53_41 PM.png" alt="travel image">
        <a href="main_index.php">Show all Posts</a>
    </div>

    <!-- Posts Grid -->
    <div class="posts">
        <?php foreach ($posts as $post): ?>
        <div class="card">
            <a href="<?php echo $post['link']; ?>">
                <img src="<?php echo $post['image']; ?>" alt="Post image">
            </a>
            <div class="card-content">
                <div class="category"><?php echo htmlspecialchars($post['category']); ?></div>
                <div class="title"><?php echo htmlspecialchars($post['title']); ?></div>
                <div class="date"><?php echo htmlspecialchars($post['date']); ?></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>
