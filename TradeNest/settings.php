<?php
include_once("includes/config.php");
include_once("includes/header.php");

// Standard protection
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

$uid = $_SESSION['user_id'];
$success = "";

// 1. Logic for updating profile
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    
    // Update Text Fields
    $conn->query("UPDATE users SET username = '$user', email = '$email' WHERE id = $uid");

    // Handle Image Upload
    if (!empty($_FILES['pfp']['name'])) {
        // We add time() so the browser doesn't cache the old image
        $path = "uploads/profiles/pfp_" . $uid . "_" . time() . ".jpg";
        
        if (move_uploaded_file($_FILES['pfp']['tmp_name'], $path)) {
            $conn->query("UPDATE users SET profile_pic = '$path' WHERE id = $uid");
        }
    }
    $success = "Profile updated successfully!";
    
    // 2. Refresh userData from DB to show changes immediately
    $userData = $conn->query("SELECT * FROM users WHERE id = $uid")->fetch_assoc();
}

// Fallback for profile picture
$display_pfp = (!empty($userData['profile_pic']) && file_exists($userData['profile_pic'])) 
               ? $userData['profile_pic'] 
               : 'uploads/default.png';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Account Settings | TradeNest</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="layout">
    <?php include('sidebar.php'); ?>
    <div class="main">
        <div class="card" style="max-width: 500px; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
            <h2 style="margin-bottom: 20px;">Account Settings ⚙️</h2>
            
            <?php if($success) echo "<p style='color:green; font-weight:bold; margin-bottom:15px;'>$success</p>"; ?>
            
            <form method="POST" enctype="multipart/form-data">
                <div style="text-align: center; margin-bottom: 25px;">
                    <img src="<?= $display_pfp ?>" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid #eee;">
                    <div style="margin-top: 10px;">
                        <label style="font-size: 13px; color: #888;">Change Profile Picture</label>
                        <input type="file" name="pfp" style="display: block; margin: 10px auto; font-size: 12px;">
                    </div>
                </div>
                
                <label style="display:block; margin-bottom:5px; font-weight:bold;">Username</label>
                <input type="text" name="username" value="<?= htmlspecialchars($userData['username']) ?>" style="width:100%; padding:12px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box;">
                
                <label style="display:block; margin-bottom:5px; font-weight:bold;">Email Address</label>
                <input type="email" name="email" value="<?= htmlspecialchars($userData['email']) ?>" style="width:100%; padding:12px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box;">
                
                <button type="submit" class="btn" style="width:100%; padding: 12px; font-weight: bold;">Save Changes</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>