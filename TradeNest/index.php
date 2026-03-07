<?php
include_once("includes/config.php");
include_once("includes/header.php");
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TradeNest | The Future of Local Trading</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        :root {
            --brand-yellow: #f1c40f;
            --brand-black: #111111;
        }

        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            font-family: 'Inter', -apple-system, sans-serif;
            background: #fffdf9;
            color: var(--brand-black);
            overflow-x: hidden;
        }

        /* Hero Background Decor */
        .blob {
            position: absolute;
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(241, 196, 15, 0.15) 0%, rgba(255,255,255,0) 70%);
            top: -100px; right: -100px;
            z-index: -1;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 40px 10%;
        }

        .logo {
            font-size: 24px;
            font-weight: 900;
            text-decoration: none;
            color: var(--brand-black);
            letter-spacing: -1px;
        }

        .hero {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 40px 10% 100px 10%;
        }

        .badge {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #888;
            margin-bottom: 20px;
            display: block;
        }

        h1 {
            font-size: clamp(50px, 12vw, 100px);
            font-weight: 900;
            line-height: 0.8;
            margin: 0;
            letter-spacing: -5px;
        }

        h1 span {
            color: var(--brand-yellow);
        }

        p.sub-heading {
            font-size: 20px;
            color: #666;
            max-width: 550px;
            margin: 30px auto 50px auto;
            line-height: 1.5;
        }

        .cta-container {
            display: flex;
            gap: 15px;
        }

        .btn-primary {
            background: var(--brand-black);
            color: white;
            padding: 22px 45px;
            border-radius: 100px;
            text-decoration: none;
            font-weight: 700;
            font-size: 16px;
            transition: 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .btn-secondary {
            background: white;
            color: var(--brand-black);
            padding: 22px 45px;
            border-radius: 100px;
            text-decoration: none;
            font-weight: 700;
            font-size: 16px;
            border: 1px solid #ddd;
            transition: 0.3s;
        }

        .btn-primary:hover { transform: scale(1.05); background: #333; }
        .btn-secondary:hover { border-color: var(--brand-yellow); background: #fffdf0; }

        /* Modern Stats Bar */
        .stats-bar {
            margin-top: 100px;
            display: flex;
            gap: 50px;
            background: rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(10px);
            padding: 30px 60px;
            border-radius: 100px;
            border: 1px solid rgba(0,0,0,0.05);
        }

        .stat-box b { font-size: 22px; display: block; margin-bottom: 2px; }
        .stat-box span { font-size: 10px; color: #aaa; text-transform: uppercase; font-weight: 700; letter-spacing: 1px; }

        .bottom-tag {
            margin-top: 60px;
            font-size: 12px;
            color: #ccc;
            letter-spacing: 0.5px;
        }
    </style>
</head>
<body>

    <div class="blob"></div>

    <nav>
        <a href="index.php" class="logo">TradeNest<span style="color:var(--brand-yellow);">.</span></a>
        <a href="login.php" style="text-decoration: none; color: #888; font-size: 12px; font-weight: 700; text-transform: uppercase;">Login</a>
    </nav>

    <main class="hero">
        <span class="badge">The Member-Only Marketplace</span>
        
        <h1>Trade<br><span>Smarter.</span></h1>
        
        <p class="sub-heading">
            A secure, private nest for your community to buy and sell. No bots, no spam—just real people.
        </p>

        <div class="cta-container">
            <a href="register.php" class="btn-primary">Join the Nest</a>
            <a href="login.php" class="btn-secondary">Member Sign-In</a>
        </div>

        <div class="stats-bar">
            <div class="stat-box">
                <b>20+</b>
                <span>Categories</span>
            </div>
            <div class="stat-box">
                <b>100%</b>
                <span>Verified</span>
            </div>
            <div class="stat-box">
                <b>Local</b>
                <span>Pickups</span>
            </div>
        </div>
    </main>

</body>
</html>