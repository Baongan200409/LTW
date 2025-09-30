<?php
session_start();

// Xóa các session cần thiết
unset($_SESSION['selected_address'], $_SESSION['selected_products'], $_SESSION['subtotal'], $_SESSION['totalQuantity']);

// Chuyển hướng về trang giỏ hàng
header("Location: giohang.php");
exit();
?>
