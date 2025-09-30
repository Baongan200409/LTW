<?php
require 'config.php';

// Khởi tạo mảng phản hồi
$response = ['success' => false, 'message' => ''];

// Kiểm tra dữ liệu gửi từ form
if (isset($_POST['maSP'])) {
    $maSP = $_POST['maSP'];

    // Giả sử mã khách hàng đã được xác định sau khi đăng nhập
    $maKH = 'KH0003';

    // Xóa sản phẩm khỏi giỏ hàng
    $sql = "DELETE FROM giohang WHERE maSP = ? AND maKH = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $maSP, $maKH);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            $response['success'] = true;
            $response['message'] = "Sản phẩm đã được xóa khỏi giỏ hàng.";
        } else {
            $response['message'] = "Sản phẩm không tồn tại trong giỏ hàng hoặc đã được xóa trước đó.";
        }
    } else {
        $response['message'] = "Có lỗi xảy ra khi xóa sản phẩm.";
    }
} else {
    $response['message'] = "Dữ liệu không hợp lệ.";
}

// Trả về JSON
header('Content-Type: application/json');
echo json_encode($response);
exit;
?>