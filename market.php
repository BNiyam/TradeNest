<?php
include_once("includes/config.php");
include_once("includes/header.php");

// 1. Session Check
if (!isset($_SESSION['user_id'])) { 
    header("Location: index.php"); 
    exit(); 
}

$uid = $_SESSION['user_id'];

// 2. Search & Filter Inputs
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$cat_id = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;

// 3. The Big Market Query
// We join categories and check if the item is in the user's "Saved Nest"
$query = "SELECT i.*, 
          (SELECT name FROM categories c JOIN item_category_link icl ON c.id = icl.category_id WHERE icl.item_id = i.id LIMIT 1) as main_cat,
          (SELECT id FROM saved_items WHERE user_id = $uid AND item_id = i.id) as is_saved,
          u.username as seller_name
          FROM items i 
          JOIN users u ON i.user_id = u.id 
          WHERE 1=1";

if ($search != '') { 
    $query .= " AND (i.title LIKE '%$search%' OR i.description LIKE '%$search%')"; 
}

if ($cat_id > 0) { 
    $query .= " AND i.id IN (SELECT item_id FROM item_category_link WHERE category_id = $cat_id)"; 
}

// Sort: Available first, then newest first
$query .= " ORDER BY (i.status = 'sold') ASC, i.created_at DESC";
$items = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Marketplace | TradeNest</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Toast Notification Styling */
        #toast {
            all: unset; 
            visibility: hidden;
            position: fixed;
            z-index: 99999;
            left: 50%;
            bottom: 30px;
            transform: translateX(-50%);
            background: #333;
            color: #fff !important;
            padding: 12px 25px;
            border-radius: 50px;
            font-family: sans-serif;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
            white-space: nowrap;
            opacity: 0;
            transition: opacity 0.3s, bottom 0.3s;
        }
        #toast.show { visibility: visible; opacity: 1; bottom: 45px; }

        /* Filter & Grid Layout */
        .filter-bar { display: flex; gap: 12px; margin-bottom: 30px; align-items: center; background: white; padding: 15px; border-radius: 12px; border: 1px solid #eee; }
        .filter-bar input { flex: 3; padding: 12px; border-radius: 8px; border: 1px solid #ddd; outline: none; }
        .filter-bar select { flex: 1; padding: 12px; border-radius: 8px; border: 1px solid #ddd; cursor: pointer; }
        
        .market-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px; }
        
        /* Item Card Styling */
        .item-card { position: relative; background: #fff; border-radius: 15px; border: 1px solid #eee; overflow: hidden; transition: 0.3s; }
        .item-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.08); }

        .heart-btn {
            position: absolute; top: 12px; right: 12px;
            background: rgba(255,255,255,0.9); border: none;
            width: 35px; height: 35px; border-radius: 50%;
            cursor: pointer; z-index: 5; display: flex; align-items: center; justify-content: center;
            font-size: 18px; transition: 0.2s; box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .heart-btn:hover { transform: scale(1.1); }
        .heart-btn.active { color: #e74c3c; }
        .heart-btn.inactive { color: #bbb; }
        
        .sold-tag { position: absolute; top: 12px; left: 12px; background: #000; color: #fff; padding: 4px 10px; font-size: 10px; border-radius: 6px; font-weight: 900; z-index: 4; }
        
        .card-details { padding: 15px; }
        .price-text { font-weight: 900; font-size: 1.1rem; color: #333; margin-bottom: 4px; }
        .title-text { font-size: 14px; color: #666; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .meta-text { font-size: 11px; color: #999; margin-top: 8px; display: flex; justify-content: space-between; align-items: center; }
    </style>
</head>
<body>

<div class="layout">
    <?php include('sidebar.php'); ?>

    <div class="main">
        <div style="margin-bottom: 25px;">
            <h1 style="margin: 0;">Marketplace</h1>
            <p style="color: #888; font-size: 14px;">Find what you need or post your own items.</p>
        </div>

        <form action="market.php" method="GET" class="filter-bar">
            <input type="text" name="search" placeholder="What are you looking for?" value="<?= htmlspecialchars($search) ?>">
            <select name="cat">
                <option value="0">All Categories</option>
                <?php 
                $all_cats = $conn->query("SELECT * FROM categories ORDER BY name ASC");
                while($c = $all_cats->fetch_assoc()): ?>
                    <option value="<?= $c['id'] ?>" <?= $cat_id == $c['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <button type="submit" class="btn" style="padding: 12px 25px;">Search</button>
        </form>

        <div class="market-grid">
            <?php if($items && $items->num_rows > 0): ?>
                <?php while($row = $items->fetch_assoc()): 
                    $isSold = ($row['status'] == 'sold');
                    $isSaved = !empty($row['is_saved']);
                ?>
                    <div class="item-card">
                        <button class="heart-btn <?= $isSaved ? 'active' : 'inactive' ?>" 
                                id="heart-<?= $row['id'] ?>" 
                                onclick="toggleSave(<?= $row['id'] ?>)">
                            <?= $isSaved ? '❤️' : '🤍' ?>
                        </button>

                        <div onclick="window.location='item_details.php?id=<?= $row['id'] ?>'" style="cursor: pointer;">
                            <?php if($isSold): ?><div class="sold-tag">SOLD</div><?php endif; ?>
                            
                            <img src="<?= htmlspecialchars($row['image']) ?>" 
                                 style="width:100%; height:200px; object-fit:cover; <?= $isSold ? 'filter:grayscale(1); opacity:0.6;' : '' ?>">
                            
                            <div class="card-details">
                                <div class="price-text">Rs. <?= number_format($row['price']) ?></div>
                                <div class="title-text"><?= htmlspecialchars($row['title']) ?></div>
                                
                                <div class="meta-text">
                                    <span>📂 <?= htmlspecialchars($row['main_cat'] ?? 'General') ?></span>
                                    <span>👤 <?= htmlspecialchars($row['seller_name']) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="grid-column: 1/-1; text-align: center; padding: 100px 0; background: white; border-radius: 20px; border: 1px dashed #ccc;">
                    <span style="font-size: 40px;">🔍</span>
                    <h3 style="color: #666;">No items matched your search.</h3>
                    <a href="market.php" style="color: var(--brand-yellow); font-weight: bold;">Clear filters</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div id="toast"></div>

<script>
// AJAX Toggle Save
function toggleSave(itemId) {
    const btn = document.getElementById('heart-' + itemId);
    
    // Calls your logic file without refreshing the page
    fetch('save_item_logic.php?id=' + itemId)
    .then(res => res.json())
    .then(data => {
        if(data.status === 'saved') {
            btn.innerHTML = '❤️'; 
            btn.classList.replace('inactive', 'active');
            showToast("Added to your Nest!");
        } else if(data.status === 'removed') {
            btn.innerHTML = '🤍'; 
            btn.classList.replace('active', 'inactive');
            showToast("Removed from Nest.");
        } else {
            showToast("Please login again.");
        }
    })
    .catch(err => showToast("Connection error."));
}

// Show Notification
function showToast(msg) {
    const t = document.getElementById("toast");
    t.innerText = msg;
    t.classList.add("show");
    setTimeout(() => { t.classList.remove("show"); }, 2500);
}
</script>

</body>
</html>