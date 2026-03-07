<?php
include_once("includes/config.php");
if (isset($_SESSION['user_id'])) { header("Location: dashboard.php"); exit(); }

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user  = trim($_POST['username']);
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];

    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        $error = "This email is already registered!";
    } else {
        $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $user, $email, $hashed_pass);
        if ($stmt->execute()) {
            header("Location: login.php?msg=welcome");
            exit();
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join TradeNest</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/png" href="uploads/tn.png">
    <style>
        body {
            background: var(--brand-yellow);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="form-container">
            <h1 style="margin-bottom: 10px; color: var(--brand-black);">Create Account</h1>
            <p style="color: var(--text-muted); margin-bottom: 25px;">Start trading in the nest today.</p>

            <?php if($error): ?>
                <div style="color:#d63031; background:#fab1a0; padding:10px; border-radius:8px; margin-bottom:15px; font-size:13px; font-weight:800;">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <label>Username</label>
                <input type="text" name="username" placeholder="johndoe"
                       value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>

                <label>Email Address</label>
                <input type="email" name="email" placeholder="name@example.com"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>

                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required>

                <button type="submit" class="btn" style="width:100%; margin-top:10px; padding:14px; font-size:15px;">
                    Sign Up
                </button>
            </form>

            <p style="margin-top:20px; text-align:center; font-size:14px; color:#666;">
                Already have an account?
                <a href="login.php" style="color:var(--brand-black); font-weight:800;">Login</a>
            </p>
        </div>
    </div>
</body>
</html>