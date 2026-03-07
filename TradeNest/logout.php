<?php
// logout.php
session_start();
session_unset();
session_destroy();

// Redirect to your main landing page
header("Location: index.php");
exit();
?>