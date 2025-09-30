<?php
require_once "config.php";

// Nhận dữ liệu từ AJAX
$hoTen = $_POST['hoTen'];
$soDienThoai = $_POST['soDienThoai'];
$ngayLap = $_POST['ngayLap'];
$maKH = $_POST['maKH'];
$tinhTrang = $_POST['tinhTrang'];
$deliveryMethod = $_POST['deliveryMethod'];
$diaChi = $_POST['diaChi'];
$selectedProductsJSON = $_POST['selectedProducts'];
// Giải mã JSON thành mảng PHP
$selectedProducts = json_decode($selectedProductsJSON, true);
// Insert vào bảng dondathang
$sql = "INSERT INTO dondathang (tenKH, soDienThoai, ngayLap, maKH, tinhTrang, donVi, diaChi) 
        VALUES ('$hoTen', '$soDienThoai', '$ngayLap', '$maKH', '$tinhTrang', '$deliveryMethod', '$diaChi')";

if ($conn->query($sql) === TRUE) {
    // Lấy mã đơn hàng vừa tạo
    $maDH = $conn->insert_id;

    // Lưu thông tin sản phẩm vào bảng chitietdondat
    foreach ($selectedProducts as $product) {
        $maSP = $product['maSP'];
        $soLuong = $product['quantity'];
        $giaBan = $product['price'];

        $sql_details = "INSERT INTO chitietdondat (maDH, maSP, soLuong, giaBan) 
                        VALUES ('$maDH', '$maSP', '$soLuong', '$giaBan')";

        if (!$conn->query($sql_details)) {
            echo "Error: " . $conn->error;
        } else {
            // Xóa sản phẩm khỏi bảng giohang
            $sql_delete_cart = "DELETE FROM giohang WHERE maKH = '$maKH' AND maSP = '$maSP'";
            if (!$conn->query($sql_delete_cart)) {
                echo "Error deleting from giohang: " . $conn->error;
            }
        }
    }
    echo "Đặt hàng thành công";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
$conn->close();
?>
