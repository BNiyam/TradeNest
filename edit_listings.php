<?php
include_once("includes/config.php");
include_once("includes/header.php");

// 1. Protection
if (!isset($_SESSION['user_id'])) { 
    header("Location: index.php"); 
    exit(); 
}

$uid = $_SESSION['user_id'];
$item_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = "";

// 2. Fetch Data & Security Check
$stmt = $conn->prepare("SELECT * FROM items WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $item_id, $uid);
$stmt->execute();
$item = $stmt->get_result()->fetch_assoc();

if (!$item) {
    header("Location: my_listings.php");
    exit();
}

// 3. Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $price = (float)$_POST['price'];
    $desc = trim($_POST['description']);
    $cat_id = (int)$_POST['category'];
    $image_path = $item['image']; 

    // Handle New Image Upload to /uploads/
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            $folder = "uploads/"; // Points to your existing folder
            $new_filename = "item_" . time() . "_" . $uid . "." . $ext;
            $full_path = $folder . $new_filename;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $full_path)) {
                // Delete old image if it exists
                if (!empty($item['image']) && file_exists($item['image'])) {
                    unlink($item['image']);
                }
                $image_path = $full_path;
            }
        } else {
            $error = "Invalid image type. Use JPG, PNG or WEBP.";
        }
    }

    if (empty($error)) {
        $update = $conn->prepare("UPDATE items SET title=?, price=?, description=?, image=? WHERE id=? AND user_id=?");
        $update->bind_param("sdssii", $title, $price, $desc, $image_path, $item_id, $uid);
        
        if ($update->execute()) {
            $conn->query("REPLACE INTO item_category_link (item_id, category_id) VALUES ($item_id, $cat_id)");
            header("Location: my_listings.php?msg=updated");
            exit();
        } else {
            $error = "Update failed: " . $conn->error;
        }
    }
}

// Get current category
$cat_link = $conn->query("SELECT category_id FROM item_category_link WHERE item_id = $item_id")->fetch_assoc();
$current_cat_id = $cat_link['category_id'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Item | TradeNest</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="layout">
    <?php include('sidebar.php'); ?>
    <div class="main">
        <h1>Edit Listing ✏️</h1>
        <?php if($error): ?><p style="color:red;"><?= $error ?></p><?php endif; ?>

        <form method="POST" enctype="multipart/form-data" style="max-width: 500px; background: white; padding: 20px; border-radius: 10px;">
            <label>Title</label><br>
            <input type="text" name="title" value="<?= htmlspecialchars($item['title']) ?>" required style="width:100%; margin-bottom:15px;"><br>

            <label>Price (NPR)</label><br>
            <input type="number" name="price" value="<?= $item['price'] ?>" step="0.01" required style="width:100%; margin-bottom:15px;"><br>

            <label>Category</label><br>
            <select name="category" required style="width:100%; margin-bottom:15px;">
                <?php 
                $cats = $conn->query("SELECT * FROM categories ORDER BY name ASC");
                while($c = $cats->fetch_assoc()): ?>
                    <option value="<?= $c['id'] ?>" <?= ($c['id'] == $current_cat_id) ? 'selected' : '' ?>><?= $c['name'] ?></option>
                <?php endwhile; ?>
            </select><br>

            <label>Current Image</label><br>
            <img id="prev" src="<?= $item['image'] ?>" style="width:100px; height:100px; object-fit:cover; border-radius:5px;"><br>
            <input type="file" name="image" accept="image/*" onchange="document.getElementById('prev').src = window.URL.createObjectURL(this.files[0])" style="margin-bottom:15px;"><br>

            <label>Description</label><br>
            <textarea name="description" rows="5" style="width:100%; margin-bottom:15px;"><?= htmlspecialchars($item['description']) ?></textarea><br>

            <button type="submit" class="btn">Save Changes</button>
            <a href="my_listings.php">Cancel</a>
        </form>
    </div>
</div>
</body>
</html>