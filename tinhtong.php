<?php
// Kết nối cơ sở dữ liệu
require 'config.php';

// Giả sử mã khách hàng đã được xác định sau khi đăng nhập
$maKH = 'KH0003';

// Khởi tạo mảng giỏ hàng và biến tổng
$cartItems = [];
$total = 0;
$selectedProducts = isset($_POST['selectedProducts']) ? $_POST['selectedProducts'] : [];

// Truy vấn lấy dữ liệu giỏ hàng của khách hàng
$sql = "SELECT s.maSP, s.tenSP, s.hinhanh, s.giaBan, g.soLuong, (s.giaBan * g.soLuong) AS thanhTien  
    FROM giohang g
    JOIN sanpham s ON g.maSP = s.maSP
    WHERE g.maKH = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $maKH);
$stmt->execute();
$result = $stmt->get_result();

if ($result) {
    while ($row = $result->fetch_assoc()) {
        if (empty($selectedProducts) || in_array($row['maSP'], $selectedProducts)) {
            $cartItems[] = $row; // Thêm sản phẩm vào mảng giỏ hàng
            $total += $row['thanhTien']; // Cộng tổng giá trị sản phẩm vào tổng giá
        }
    }
}

// Áp dụng mã giảm giá nếu giá trị giỏ hàng vượt quá 150,000 VNĐ
$discount = ($total > 150000) ? 30000 : 0;
$finalTotal = $total - $discount;
?>
