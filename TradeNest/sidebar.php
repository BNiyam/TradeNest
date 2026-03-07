<?php
$current_page = basename($_SERVER['PHP_SELF']);
$pfpPath = $userData['profile_pic'] ?? '';
$hasPFP = !empty($pfpPath) && file_exists($pfpPath);
$initial = strtoupper(substr($userData['username'] ?? 'U', 0, 1));
?>

<!-- ── DESKTOP SIDEBAR ─────────────────────────────── -->
<aside class="sidebar">
    <div class="sidebar-header">
        <a href="dashboard.php" class="logo-text">TradeNest 🦅</a>
    </div>

    <div class="sidebar-profile">
        <div class="pfp-circle">
            <?php if($hasPFP): ?>
                <img src="<?= $pfpPath ?>" alt="Profile">
            <?php else: ?>
                <span><?= $initial ?></span>
            <?php endif; ?>
        </div>
        <div class="profile-info">
            <strong><?= htmlspecialchars($userData['username'] ?? 'User') ?></strong>
            <div class="status-indicator">
                <span class="dot"></span>
                <small>Active Now</small>
            </div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <a href="dashboard.php"    class="nav-item <?= $current_page=='dashboard.php'   ? 'active':'' ?>"><span class="nav-icon">📊</span><span>Dashboard</span></a>
        <a href="market.php"       class="nav-item <?= ($current_page=='market.php'||$current_page=='item_details.php') ? 'active':'' ?>"><span class="nav-icon">🛒</span><span>Marketplace</span></a>
        <a href="saved.php"        class="nav-item <?= $current_page=='saved.php'       ? 'active':'' ?>"><span class="nav-icon">❤️</span><span>Saved Nest</span></a>
        <a href="my_listings.php"  class="nav-item <?= $current_page=='my_listings.php' ? 'active':'' ?>"><span class="nav-icon">📦</span><span>My Listings</span></a>
        <a href="add_listing.php"  class="nav-item <?= $current_page=='add_listing.php' ? 'active':'' ?>"><span class="nav-icon">➕</span><span>Post Item</span></a>
        <hr class="sidebar-divider">
        <a href="settings.php"     class="nav-item <?= $current_page=='settings.php'    ? 'active':'' ?>"><span class="nav-icon">⚙️</span><span>Settings</span></a>
        <a href="logout.php"       class="nav-item logout-link"><span class="nav-icon">🚪</span><span>Logout</span></a>
    </nav>
</aside>

<!-- ── MOBILE TOP BAR EXTRAS ──────────────────────── -->
<button class="hamburger" id="hamburgerBtn" onclick="openMobileNav()" aria-label="Menu">
    <span></span><span></span><span></span>
</button>

<!-- ── MOBILE DRAWER ──────────────────────────────── -->
<div class="mobile-nav" id="mobileNav" onclick="closeMobileNav()">
    <div class="mobile-nav-inner" onclick="event.stopPropagation()">
        <a href="dashboard.php" class="logo-text">TradeNest 🦅</a>

        <a href="dashboard.php"    class="nav-item <?= $current_page=='dashboard.php'   ? 'active':'' ?>"><span class="nav-icon">📊</span> Dashboard</a>
        <a href="market.php"       class="nav-item <?= ($current_page=='market.php'||$current_page=='item_details.php') ? 'active':'' ?>"><span class="nav-icon">🛒</span> Marketplace</a>
        <a href="saved.php"        class="nav-item <?= $current_page=='saved.php'       ? 'active':'' ?>"><span class="nav-icon">❤️</span> Saved Nest</a>
        <a href="my_listings.php"  class="nav-item <?= $current_page=='my_listings.php' ? 'active':'' ?>"><span class="nav-icon">📦</span> My Listings</a>
        <a href="add_listing.php"  class="nav-item <?= $current_page=='add_listing.php' ? 'active':'' ?>"><span class="nav-icon">➕</span> Post Item</a>
        <hr class="sidebar-divider">
        <a href="settings.php"     class="nav-item <?= $current_page=='settings.php'    ? 'active':'' ?>"><span class="nav-icon">⚙️</span> Settings</a>
        <a href="logout.php"       class="nav-item logout-link"><span class="nav-icon">🚪</span> Logout</a>
    </div>
</div>

<script>
// Only show hamburger on mobile
function openMobileNav()  { document.getElementById('mobileNav').classList.add('open'); }
function closeMobileNav() { document.getElementById('mobileNav').classList.remove('open'); }

// Hide hamburger on desktop
const hamburger = document.getElementById('hamburgerBtn');
function checkHamburger() {
    hamburger.style.display = window.innerWidth <= 768 ? 'flex' : 'none';
}
checkHamburger();
window.addEventListener('resize', checkHamburger);
</script>