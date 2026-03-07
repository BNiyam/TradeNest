<?php
include_once("includes/config.php");
include_once("includes/header.php");
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

$error = ""; $success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $price = (float)$_POST['price'];
    $desc = $conn->real_escape_string($_POST['description']);
    $cats = $_POST['categories'] ?? [];

    if (empty($title) || empty($price) || empty($_FILES['image']['name'])) {
        $error = "Please fill in all required fields.";
    } else {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        
        $img_path = $target_dir . time() . "_" . basename($_FILES["image"]["name"]);
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $img_path)) {
            $conn->query("INSERT INTO items (user_id, title, price, description, image) 
                          VALUES ({$_SESSION['user_id']}, '$title', $price, '$desc', '$img_path')");
            
            $new_item_id = $conn->insert_id;

            // Link Multiple Categories
            foreach ($cats as $c_id) {
                $conn->query("INSERT INTO item_category_link (item_id, category_id) VALUES ($new_item_id, " . (int)$c_id . ")");
            }
            $success = "Item successfully listed in the Nest!";
        } else {
            $error = "Image upload failed.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Post Item | TradeNest</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .form-container { background: white; padding: 30px; border-radius: 15px; box-shadow: var(--shadow); max-width: 650px; }
        input[type="text"], input[type="number"], textarea, input[type="file"] {
            width: 100%; padding: 12px; margin-top: 5px; margin-bottom: 20px;
            border: 1px solid #ddd; border-radius: 8px; font-family: inherit;
        }
        label { font-weight: 600; color: #444; }
    </style>
</head>
<body>
<div class="layout">
    <?php include('sidebar.php'); ?>
    <div class="main">
        <h1>Post a New Item 🚀</h1>
        
        <div class="form-container">
            <?php if($error) echo "<div style='color:red; margin-bottom:15px; font-weight:bold;'>$error</div>"; ?>
            <?php if($success) echo "<div style='color:green; margin-bottom:15px; font-weight:bold;'>$success</div>"; ?>

            <form action="add_listing.php" method="POST" enctype="multipart/form-data">
                <label>Item Name</label>
                <input type="text" name="title" placeholder="e.g. iPhone 13 Pro Max" required>

                <label>Price (Rs.)</label>
                <input type="number" name="price" placeholder="e.g. 120000" required>

                <label style="display:block; margin-bottom:12px;">Categories (Select all that apply):</label>
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; background: #f8f8f8; padding: 20px; border-radius: 12px; border: 1px solid #eee; margin-bottom: 25px; max-height: 250px; overflow-y: auto;">
                    <?php 
                    $cat_list = $conn->query("SELECT * FROM categories ORDER BY name ASC");
                    while($c = $cat_list->fetch_assoc()): ?>
                        <label style="font-size: 13px; display: flex; align-items: center; gap: 8px; cursor: pointer;">
                            <input type="checkbox" name="categories[]" value="<?= $c['id'] ?>" style="accent-color: var(--brand-yellow);"> 
                            <?= htmlspecialchars($c['name']) ?>
                        </label>
                    <?php endwhile; ?>
                </div>

                <label>Description</label>
                <textarea name="description" rows="4" placeholder="Describe your item..."></textarea>

                <label>Item Photo</label>
                <input type="file" name="image" accept="image/*" required>

                <button type="submit" class="btn" style="width: 100%; padding: 15px; font-size: 16px;">Launch Listing</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>