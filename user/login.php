<?php
session_start();
include '../includes/db.php'; // Database connection

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // ✅ Prevent undefined index warnings
    $login_input = isset($_POST['login_input']) ? trim($_POST['login_input']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    if ($login_input === '' || $password === '') {
        $error = "❌ Please fill in all fields.";
    } else {
        // ✅ Prepare statement for both username & email
        $stmt = $conn->prepare("SELECT id, username, email, password FROM users WHERE username = ? OR email = ?");
        if (!$stmt) {
            die("Prepare failed: " . $conn->error); // Debug info
        }

        $stmt->bind_param("ss", $login_input, $login_input);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $row = $result->fetch_assoc();

            // ✅ Verify hashed password
            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user'] = $row['username'];
                $_SESSION['email'] = $row['email'];

                header("Location: dashboard.php");
                exit();
            } else {
                $error = "❌ Invalid username/email or password!";
            }
        } else {
            $error = "❌ No account found with that username or email!";
        }

        $stmt->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>User Login</title>
<style>
    body {
        margin: 0;
        padding: 0;
        font-family: "Poppins", sans-serif;
        height: 100vh;
        background: url('https://images.unsplash.com/photo-1503264116251-35a269479413?auto=format&fit=crop&w=1500&q=80') 
            no-repeat center center/cover;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .login-box {
        width: 350px;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        border: 1px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 0 30px rgba(0, 0, 0, 0.3);
        padding: 40px;
        text-align: center;
    }
    .login-box h2 {
        color: #fff;
        margin-bottom: 30px;
    }
    .login-box input {
        width: 100%;
        padding: 12px;
        margin: 10px 0;
        border: none;
        border-radius: 8px;
        outline: none;
        background: rgba(255, 255, 255, 0.2);
        color: #fff;
        font-size: 16px;
    }
    .login-box input::placeholder {
        color: rgba(255, 255, 255, 0.7);
    }
    .login-box button {
        width: 100%;
        padding: 12px;
        border: none;
        border-radius: 8px;
        background-color: #00c6ff;
        background-image: linear-gradient(45deg, #0072ff, #00c6ff);
        color: #fff;
        font-size: 18px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }
    .login-box button:hover {
        background-image: linear-gradient(45deg, #00c6ff, #0072ff);
        transform: scale(1.05);
    }
    .login-box p {
        color: #fff;
        font-size: 14px;
        margin-top: 15px;
    }
    .login-box a {
        color: #00c6ff;
        text-decoration: none;
    }
    .login-box a:hover {
        text-decoration: underline;
    }
    .error {
        color: #ff4b5c;
        margin-bottom: 15px;
        font-weight: bold;
    }
</style>
</head>
<body>
<div class="login-box">
    <h2>Login</h2>
    <?php if($error != ''): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="post" action="">
        <!-- user can enter username or email -->
        <input type="text" name="login_input" placeholder="Username or Email" required />
        <input type="password" name="password" placeholder="Password" required />
        <button type="submit">Login</button>
        <p>Don't have an account? <a href="register.php">Sign up</a></p>
    </form>
</div>
</body>
</html>
