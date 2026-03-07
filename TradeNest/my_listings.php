<?php
include_once("includes/config.php");
include_once("includes/header.php");

// 1. Session Protection
if (!isset($_SESSION['user_id'])) { 
    header("Location: index.php"); 
    exit(); 
}

$uid = $_SESSION['user_id'];
$msg = isset($_GET['msg']) ? $_GET['msg'] : "";

// --- COMBINED LOGIC SECTION ---

// 2. Handle "Mark as Sold" Logic
if (isset($_GET['sold'])) {
    $sid = (int)$_GET['sold'];
    $stmt = $conn->prepare("UPDATE items SET status = 'sold' WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $sid, $uid);
    
    if ($stmt->execute()) {
        header("Location: my_listings.php?msg=sold");
        exit();
    }
}

// 3. Handle Deletion Logic (Unified from your separate file)
if (isset($_GET['delete'])) {
    $did = (int)$_GET['delete'];
    
    // Fetch image path first to clean up the /uploads folder
    $stmt = $conn->prepare("SELECT image FROM items WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $did, $uid);
    $stmt->execute();
    $res = $stmt->get_result();
    
    if ($row = $res->fetch_assoc()) {
        // Physical file cleanup
        if (!empty($row['image']) && file_exists($row['image'])) {
            unlink($row['image']);
        }

        // Database cleanup (Item, Category Links, and Saved status)
        $conn->query("DELETE FROM items WHERE id = $did AND user_id = $uid");
        $conn->query("DELETE FROM item_category_link WHERE item_id = $did");
        $conn->query("DELETE FROM saved_items WHERE item_id = $did");
        
        header("Location: my_listings.php?msg=deleted");
        exit();
    }
}

// 4. Fetch user's listings for the display below
$my_items = $conn->query("SELECT * FROM items WHERE user_id = $uid ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Listings | TradeNest</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .msg-banner { padding: 12px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-weight: bold; }
        .card { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.06); position: relative; border: 1px solid #eee; }
        .card.is-sold { opacity: 0.75; filter: grayscale(0.5); }
        .card img { width: 100%; height: 160px; object-fit: cover; }
        .sold-badge { position: absolute; top: 10px; right: 10px; background: #e74c3c; color: white; padding: 4px 10px; border-radius: 4px; font-size: 11px; font-weight: 900; z-index: 10; }
        .card-body { padding: 15px; }
        .price { color: #27ae60; font-weight: 800; font-size: 17px; margin-bottom: 4px; }
        .title { font-size: 15px; color: #333; margin: 0 0 12px 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .actions { display: flex; gap: 8px; border-top: 1px solid #f5f5f5; padding-top: 12px; }
        .btn-sm { font-size: 11px; text-decoration: none; padding: 6px 10px; border-radius: 6px; font-weight: 600; text-align: center; flex: 1; }
        .btn-edit { background: #f8f9fa; color: #444; border: 1px solid #ddd; }
        .btn-sold { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .btn-del { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
    </style>
</head>
<body>

<div class="layout">
    <?php include('sidebar.php'); ?>

    <div class="main">
        <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
            <h1>My Listings</h1>
            <a href="add_listing.php" class="btn">Add New Listing +</a>
        </header>

        <?php if($msg == 'deleted'): ?>
            <div class="msg-banner" style="background:#fee2e2; color:#991b1b;">Listing permanently removed.</div>
        <?php elseif($msg == 'sold'): ?>
            <div class="msg-banner" style="background:#dcfce7; color:#166534;">Great job! Item marked as sold.</div>
        <?php elseif($msg == 'updated'): ?>
            <div class="msg-banner" style="background:#e0f2fe; color:#0369a1;">Changes saved successfully.</div>
        <?php endif; ?>

        <div class="grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px;">
            <?php if($my_items->num_rows > 0): ?>
                <?php while($row = $my_items->fetch_assoc()): 
                    $isSold = ($row['status'] == 'sold');
                ?>
                    <div class="card <?= $isSold ? 'is-sold' : '' ?>">
                        <?php if($isSold): ?>
                            <div class="sold-badge">SOLD</div>
                        <?php endif; ?>
                        
                        <img src="<?= htmlspecialchars($row['image']) ?>">
                        
                        <div class="card-body">
                            <div class="price">Rs. <?= number_format($row['price']) ?></div>
                            <h3 class="title"><?= htmlspecialchars($row['title']) ?></h3>
                            
                            <div class="actions">
                                <a href="edit_listings.php?id=<?= $row['id'] ?>" class="btn-sm btn-edit">Edit</a>
                                
                                <?php if(!$isSold): ?>
                                    <a href="my_listings.php?sold=<?= $row['id'] ?>" 
                                       onclick="return confirm('Mark this item as Sold?')" 
                                       class="btn-sm btn-sold">Mark Sold</a>
                                <?php endif; ?>

                                <a href="my_listings.php?delete=<?= $row['id'] ?>" 
                                   onclick="return confirm('Delete this listing permanently?')" 
                                   class="btn-sm btn-del">Delete</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="grid-column: 1/-1; text-align: center; padding: 60px; color: #888;">
                    <p>No items found. Time to list something!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>