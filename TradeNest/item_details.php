<?php
include_once("includes/config.php");
include_once("includes/header.php");

// 1. Session & ID Check
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }
$viewer_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) { header("Location: market.php"); exit(); }
$iid = (int)$_GET['id'];

// 2. Fetch Item + Seller Info
$query = "SELECT i.*, u.id as seller_id, u.username, u.email 
          FROM items i 
          JOIN users u ON i.user_id = u.id 
          WHERE i.id = $iid";
$res = $conn->query($query);
$item = $res->fetch_assoc();

if (!$item) { echo "Item not found."; exit(); }

// 3. Email Link Prep (Encoded for safety)
$subject = rawurlencode("TradeNest: I'm interested in " . $item['title']);
$body = rawurlencode("Hi " . $item['username'] . ",\n\nI saw your listing for " . $item['title'] . ". Is it still available?");
$mailto_link = "mailto:" . $item['email'] . "?subject=" . $subject . "&body=" . $body;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($item['title']) ?> | TradeNest</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .details-container { display: grid; grid-template-columns: 1.2fr 1fr; gap: 40px; margin-top: 20px; }
        .product-img { width: 100%; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); object-fit: cover; max-height: 500px; }
        
        .info-card { background: white; padding: 30px; border-radius: 20px; border: 1px solid #eee; }
        .price-tag { font-size: 28px; font-weight: 900; color: #2ecc71; margin: 15px 0; }
        
        .contact-section { margin-top: 30px; padding-top: 25px; border-top: 1px solid #f5f5f5; }
        .email-btn { 
            display: block; background: #007bff; color: white; text-align: center; 
            padding: 15px; border-radius: 12px; text-decoration: none; font-weight: bold;
            transition: 0.3s; margin-bottom: 15px;
        }
        .email-btn:hover { background: #0056b3; transform: translateY(-2px); }
        
        .copy-box { 
            background: #f8f9fa; border: 1px dashed #ccc; padding: 12px; 
            border-radius: 10px; text-align: center; cursor: pointer; position: relative;
        }
        .copy-box:hover { background: #eef1f4; }
        .copy-tip { font-size: 11px; color: #888; margin-top: 5px; display: block; }
    </style>
</head>
<body>

<div class="layout">
    <?php include('sidebar.php'); ?>

    <div class="main">
        <a href="market.php" style="text-decoration: none; color: #888; font-size: 14px;">← Back to Market</a>

        <div class="details-container">
            <div>
                <img src="<?= htmlspecialchars($item['image']) ?>" class="product-img">
            </div>

            <div class="info-card">
                <span style="text-transform: uppercase; font-size: 11px; font-weight: 800; color: #bbb; letter-spacing: 1px;">Product Details</span>
                <h1 style="margin: 5px 0;"><?= htmlspecialchars($item['title']) ?></h1>
                <div class="price-tag">Rs. <?= number_format($item['price']) ?></div>
                
                <p style="color: #666; line-height: 1.6; margin-bottom: 30px;">
                    <?= nl2br(htmlspecialchars($item['description'])) ?>
                </p>

                <div class="contact-section">
                    <p style="margin-bottom: 15px;"><strong>Seller:</strong> <?= htmlspecialchars($item['username']) ?></p>

                    <?php if($viewer_id != $item['seller_id']): ?>
                        <a href="<?= $mailto_link ?>" class="email-btn" target="_blank">
                            ✉️ Send Email to Seller
                        </a>

                        <div class="copy-box" onclick="copyEmail('<?= $item['email'] ?>')">
                            <span id="emailText" style="font-weight: bold; font-family: monospace;"><?= $item['email'] ?></span>
                            <span class="copy-tip">Click address to copy to clipboard</span>
                        </div>
                    <?php else: ?>
                        <a href="edit_listings.php?id=<?= $item['id'] ?>" class="email-btn" style="background: #333;">
                            ⚙️ Manage My Listing
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyEmail(email) {
    // Standard copy to clipboard function
    navigator.clipboard.writeText(email).then(() => {
        const textSpan = document.getElementById('emailText');
        const originalText = textSpan.innerText;
        
        textSpan.innerText = "COPIED! ✅";
        textSpan.style.color = "#2ecc71";
        
        setTimeout(() => {
            textSpan.innerText = originalText;
            textSpan.style.color = "initial";
        }, 2000);
    });
}
</script>

</body>
</html>