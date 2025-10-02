<?php
session_start();
session_destroy();
header("Location: login.html");
echo "<script>localStorage.removeItem('cartCount'); window.location.href = 'products.php';</script>";
exit();
?>