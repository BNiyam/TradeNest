<?php
include_once("includes/config.php");
include_once("includes/header.php");
// Get the ID of the seller we are viewing
$seller_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch Seller Info (including the new social fields)
$user_res = $conn->query("SELECT * FROM users WHERE id = $seller_id");
$seller = $user_res->fetch_assoc();

if (!$seller) { 
    header("Location: market.php"); 
    exit(); 
}

// Fetch Seller's available items
$items = $conn->query("SELECT * FROM items WHERE user_id = $seller_id AND status = 'available' ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($seller['username']) ?>'s Nest</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="layout">
    <?php include('sidebar.php'); ?>
    <div class="main">
        <div style="text-align: center; background: white; padding: 40px; border-radius: 20px; margin-bottom: 30px; border: 1px solid #eee;">
            <img src="<?= $seller['profile_pic'] ?: 'assets/default-pfp.png' ?>" style="width: 120px; height: 120px; border-radius: 50%; border: 5px solid var(--brand-yellow); object-fit: cover;">
            <h1 style="margin-top:15px;"><?= htmlspecialchars($seller['username']) ?></h1>
            <p style="color: #888;">Member since <?= date('M Y', strtotime($seller['created_at'] ?? 'now')) ?></p>
            
            <div style="display: flex; justify-content: center; gap: 15px; margin-top: 20px;">
                <?php if(!empty($seller['whatsapp'])): ?>
                    <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $seller['whatsapp']) ?>" target="_blank">🟢 WhatsApp</a>
                <?php endif; ?>
                <?php if(!empty($seller['instagram'])): ?>
                    <a href="<?= htmlspecialchars($seller['instagram']) ?>" target="_blank">📸 Instagram</a>
                <?php endif; ?>
            </div>
        </div>

        <h2 style="margin-bottom: 20px;">Active Listings</h2>
        <div class="market-grid">
            <?php if($items->num_rows > 0): ?>
                <?php while($item = $items->fetch_assoc()): ?>
                    <div class="item-card">
                        <img src="<?= htmlspecialchars($item['image']) ?>" class="card-img" style="height:180px; width:100%; object-fit:cover;">
                        <div style="padding: 15px;">
                            <h3 style="margin:0; font-size:16px;"><?= htmlspecialchars($item['title']) ?></h3>
                            <div style="color: #2ecc71; font-weight: bold; margin: 10px 0;">Rs. <?= number_format($item['price']) ?></div>
                            <a href="item_details.php?id=<?= $item['id'] ?>" class="btn" style="width:100%; display:block; text-align:center; padding:10px 0;">View Item</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="text-align:center; color:#999; width:100%; grid-column: 1/-1;">This seller has no active listings.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>