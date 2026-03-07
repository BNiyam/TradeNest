<?php
include_once("includes/config.php");
include_once("includes/header.php");

// 1. Protection: Redirect if not logged in
if (!isset($_SESSION['user_id'])) { 
    header("Location: index.php"); 
    exit(); 
}

$uid = $_SESSION['user_id'];

// 2. Fetch all items that this user has saved
// We JOIN with the items table to get the product details
$query = "SELECT i.*, 
          (SELECT GROUP_CONCAT(c.name SEPARATOR ', ') 
           FROM item_category_link icl 
           JOIN categories c ON icl.category_id = c.id 
           WHERE icl.item_id = i.id) as cat_names
          FROM saved_items s
          JOIN items i ON s.item_id = i.id
          WHERE s.user_id = $uid
          ORDER BY s.created_at DESC";

$saved_items = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Saved Nest | TradeNest</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="layout">
    <?php include('sidebar.php'); ?>

    <div class="main">
        <header style="margin-bottom: 40px;">
            <h1>Your Saved Nest ❤️</h1>
            <p style="color: var(--text-muted);">Quick access to all the items you're interested in.</p>
        </header>

        <div class="grid">
            <?php if($saved_items && $saved_items->num_rows > 0): ?>
                <?php while($row = $saved_items->fetch_assoc()): ?>
                    <div class="card" id="item-card-<?= $row['id'] ?>">
                        <button class="heart-btn saved" 
                                onclick="removeSaved(<?= $row['id'] ?>)">
                            ❤️
                        </button>
                        
                        <div onclick="window.location='item_details.php?id=<?= $row['id'] ?>'" style="cursor: pointer;">
                            <img src="<?= $row['image'] ?>" alt="Product">
                            
                            <div class="card-content">
                                <div class="price">Rs. <?= number_format($row['price']) ?></div>
                                <h3 class="title"><?= htmlspecialchars($row['title']) ?></h3>
                                <span class="badge"><?= htmlspecialchars($row['cat_names'] ?? 'General') ?></span>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="grid-column: 1/-1; text-align: center; padding: 100px; background: white; border-radius: 15px;">
                    <h2 style="color: #ccc; font-size: 50px;">🐣</h2>
                    <h3>Your Nest is empty</h3>
                    <p style="color: var(--text-muted); margin-bottom: 20px;">Browse the marketplace and heart items to save them here.</p>
                    <a href="market.php" class="btn">Explore Marketplace</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div id="toast"></div>

<script>
/**
 * Removes an item from the saved list using the same logic file
 */
function removeSaved(itemId) {
    if(!confirm("Remove this item from your Saved Nest?")) return;

    fetch('save_item_logic.php?id=' + itemId)
    .then(res => res.json())
    .then(data => {
        if(data.status === 'removed') {
            // Smoothly hide the card from the UI
            const card = document.getElementById('item-card-' + itemId);
            card.style.opacity = '0';
            card.style.transform = 'scale(0.9)';
            setTimeout(() => {
                card.remove();
                // If no cards left, refresh to show the "Empty" message
                if(document.querySelectorAll('.card').length === 0) {
                    location.reload();
                }
            }, 300);
            showToast("Removed from Nest.");
        }
    });
}

function showToast(msg) {
    const x = document.getElementById("toast");
    x.innerText = msg;
    x.className = "show";
    setTimeout(() => { x.className = ""; }, 3000);
}
</script>

</body>
</html>