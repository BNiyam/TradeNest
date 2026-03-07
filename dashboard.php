<?php
include_once("includes/config.php");
include_once("includes/header.php");

// Protect the page
if (!isset($_SESSION['user_id'])) { 
    header("Location: index.php"); 
    exit(); 
}

$uid = $_SESSION['user_id'];

// 1. Get Stats
$my_items_count = $conn->query("SELECT COUNT(*) as total FROM items WHERE user_id = $uid")->fetch_assoc()['total'];
$saved_count = $conn->query("SELECT COUNT(*) as total FROM saved_items WHERE user_id = $uid")->fetch_assoc()['total'];

// 2. Get 4 Recent Items
$recent_items = $conn->query("SELECT * FROM items WHERE user_id = $uid ORDER BY created_at DESC LIMIT 4");

// Helper function in case it's not in your config.php
if (!function_exists('formatPrice')) {
    function formatPrice($price) {
        return "Rs. " . number_format($price);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | TradeNest</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Dashboard Specific Styles */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .stat-card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: 0.3s; }
        .stat-card:hover { transform: translateY(-5px); }
        
        .recent-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px; }
        .mini-card { background: white; border-radius: 12px; overflow: hidden; border: 1px solid #eee; transition: 0.2s; }
        .mini-card:hover { box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .mini-card img { width: 100%; height: 140px; object-fit: cover; }
        .mini-card-body { padding: 12px; }
        
        .quick-actions { display: flex; gap: 15px; margin-bottom: 30px; }
        .action-btn { flex: 1; padding: 15px; text-align: center; background: #f8f9fa; border-radius: 10px; text-decoration: none; color: #333; font-weight: bold; border: 1px solid #eee; transition: 0.2s; }
        .action-btn:hover { background: var(--brand-yellow); border-color: var(--brand-yellow); }
    </style>
</head>
<body>

<div class="layout">
    <?php include('sidebar.php'); ?>

    <div class="main">
        <div class="dashboard-header" style="margin-bottom: 30px;">
            <h1 style="margin:0;">Dashboard 🦅</h1>
            <p style="color: #888;">Welcome back, <strong><?= htmlspecialchars($userData['username']) ?></strong>.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card" style="border-left: 5px solid var(--brand-yellow);">
                <p style="text-transform: uppercase; font-size: 11px; font-weight: 700; color: #888; margin: 0;">My Active Listings</p>
                <h2 style="font-size: 32px; margin: 10px 0 0 0;"><?= $my_items_count ?></h2>
            </div>
            <div class="stat-card" style="border-left: 5px solid #ff7675;">
                <p style="text-transform: uppercase; font-size: 11px; font-weight: 700; color: #888; margin: 0;">Saved in Nest</p>
                <h2 style="font-size: 32px; margin: 10px 0 0 0;"><?= $saved_count ?></h2>
            </div>
        </div>

        <h3>Quick Actions</h3>
        <div class="quick-actions">
            <a href="add_listing.php" class="action-btn">➕ Post New Item</a>
            <a href="market.php" class="action-btn">🛒 Browse Market</a>
            <a href="settings.php" class="action-btn">⚙️ Edit Profile</a>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="margin:0;">Your Latest Posts</h3>
            <a href="my_listings.php" style="font-size: 14px; color: var(--brand-yellow); font-weight: 700; text-decoration: none;">Manage All →</a>
        </div>

        <div class="recent-grid">
            <?php if($recent_items->num_rows > 0): ?>
                <?php while($item = $recent_items->fetch_assoc()): ?>
                    <div class="mini-card" onclick="window.location='item_details.php?id=<?= $item['id'] ?>'" style="cursor:pointer;">
                        <img src="<?= $item['image'] ?>" alt="Item">
                        <div class="mini-card-body">
                            <div style="font-weight: 900; color: #2ecc71;"><?= formatPrice($item['price']) ?></div>
                            <div style="font-size: 13px; color: #555; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                <?= htmlspecialchars($item['title']) ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="grid-column: 1/-1; text-align: center; padding: 60px; background: white; border-radius: 15px; border: 2px dashed #ddd;">
                    <p style="color: #888;">You haven't posted any items yet.</p>
                    <a href="add_listing.php" class="btn" style="margin-top: 10px; display: inline-block; padding: 10px 25px;">Start Selling</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>