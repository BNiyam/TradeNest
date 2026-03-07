<?php
include_once("includes/config.php");
if (isset($_SESSION['user_id'])) { header("Location: dashboard.php"); exit(); }

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if (password_verify($pass, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            header("Location: dashboard.php?msg=welcome");
            exit();
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "No account found with that email.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | TradeNest</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/png" href="uploads/tn.png">
    <style>
        body {
            background: var(--brand-black);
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
            <h1 style="margin-bottom: 10px; color: var(--brand-black);">Welcome Back</h1>
            <p style="color: var(--text-muted); margin-bottom: 25px;">Enter your details to access your nest.</p>

            <?php if($error): ?>
                <div style="color:#d63031; background:#fab1a0; padding:10px; border-radius:8px; margin-bottom:15px; font-size:13px; font-weight:800;">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="name@example.com"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>

                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required>

                <button type="submit" class="btn" style="width:100%; margin-top:10px; padding:14px; font-size:15px;">
                    Login Now
                </button>
            </form>

            <p style="margin-top:20px; text-align:center; font-size:14px; color:#666;">
                Don't have an account?
                <a href="register.php" style="color:var(--brand-black); font-weight:800;">Create one</a>
            </p>
        </div>
    </div>
</body>
</html>