<?php
session_start();

// Kiểm tra nếu có tham số 'maSP' trong URL và đảm bảo giá trị không rỗng
if (isset($_GET['maSP']) && !empty($_GET['maSP'])) {
    $maSP = htmlspecialchars($_GET['maSP']); // Làm sạch dữ liệu đầu vào để tránh XSS

    // Khởi tạo giỏ hàng nếu chưa tồn tại
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $product_exists = false;

    // Nhật ký để kiểm tra các giá trị bên trong giỏ hàng
    error_log("Giỏ hàng hiện tại: " . print_r($_SESSION['cart'], true));

    // Duyệt qua giỏ hàng để kiểm tra xem sản phẩm đã tồn tại chưa
    foreach ($_SESSION['cart'] as $item) {
        if ($item['product_id'] == $maSP) {
            $product_exists = true;
            error_log("Sản phẩm đã tồn tại trong giỏ hàng: " . $maSP); // Log sản phẩm tìm thấy
            break; 
        }
    }

    
    if (!preg_match('/^\w+$/', $maSP)) {
        header("Location: trangchu.php");
        exit();
    }
    function isProductInCart($maSP, $cart) {
        foreach ($cart as $item) {
            if (isset($item['product_id']) && (string)$item['product_id'] === (string)$maSP) {
                return true;
            }
        }
        return false;
    }
    $product_exists = isProductInCart($maSP, $_SESSION['cart']);

    if ($product_exists) {
        // Chuyển về giỏ hàng nếu sản phẩm đã tồn tại
        header("Location: giohang.php");
    } else {
        error_log("Sản phẩm không có trong giỏ hàng, chuyển hướng chi tiết."); // Log khi không tìm thấy sản phẩm
        header("Location: chitiet.php?maSP=" . urlencode($maSP));  
        exit();
    }
}  else {
    error_log("Không tìm thấy mã sản phẩm."); // Log lỗi nếu mã sản phẩm không có
    header("Location: trangchu.php");
    exit();
}

?>