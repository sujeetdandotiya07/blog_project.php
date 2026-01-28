<?php
session_start();

// अगर यूज़र ने confirm किया है logout
if (isset($_GET['confirm']) && $_GET['confirm'] === 'yes') {
    session_unset();
    session_destroy();

    // ✅ Redirect to main index (root folder)
    header("Location: ../index.php");
    exit();
}

// अगर confirm नहीं किया गया है तो HTML दिखाएं
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Confirm Logout</title>
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #f8f8f8ff, #ffffffff);
        color: red;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }
    .logout-box {
        background: rgba(255,255,255,0.1);
        padding: 40px;
        border-radius: 12px;
        text-align: center;
        box-shadow: 0 0 25px rgba(0,0,0,0.3);
        backdrop-filter: blur(10px);
    }
    h2 {
        margin-bottom: 20px;
    }
    a {
        display: inline-block;
        margin: 10px;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
        color: white;
        border: 3px solid;
        background: transparent;
        transition: background-color 0.4s ease, color 0.4s ease;
        cursor: pointer;
        user-select: none;
    }
    a:hover {
        color: white;
        background-color: currentColor; /* Fill background with border color */
    }
    .yes {
        border-color: #ff4b5c;
        color: #fc4fedff;
    }
    .no {
        border-color: #00c6ff;
        color: #00c6ff;
    }
</style>
</head>
<body>
    <div class="logout-box">
        <h2>Are you sure you want to logout?</h2>
        <a href="logout.php?confirm=yes" class="yes">Yes, Logout</a>
        <a href="dashboard.php" class="no">No, Go Back</a>
    </div>

<script>
    // Colors to cycle through for each button
    const yesColors = ['#ff4b5c', '#ff2a3f', '#ff6f91', '#ff9472'];
    const noColors = ['#00c6ff', '#0072ff', '#0099ff', '#33ccff'];

    let yesIndex = 0;
    let noIndex = 0;

    const yesBtn = document.querySelector('a.yes');
    const noBtn = document.querySelector('a.no');

    function updateColors() {
        // Update yes button color
        yesBtn.style.borderColor = yesColors[yesIndex];
        yesBtn.style.color = yesColors[yesIndex];

        // Update no button color
        noBtn.style.borderColor = noColors[noIndex];
        noBtn.style.color = noColors[noIndex];

        yesIndex = (yesIndex + 1) % yesColors.length;
        noIndex = (noIndex + 1) % noColors.length;
    }

    // Initial color update
    updateColors();

    // Change colors every 2 seconds
    setInterval(updateColors, 2000);
</script>

</body>
</html>
