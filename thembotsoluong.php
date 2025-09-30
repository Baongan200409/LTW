<?php
require 'config.php';

// Khởi tạo mảng phản hồi
$response = ['success' => false, 'newQuantity' => 0, 'message' => ''];

// Kiểm tra dữ liệu gửi từ form
if (isset($_POST['maSP'], $_POST['action'])) {
    $maSP = $_POST['maSP'];
    $action = $_POST['action'];

    // Giả sử mã khách hàng đã được xác định sau khi đăng nhập
    $maKH = 'KH0003';

    // Lấy số lượng hiện tại
    $sql = "SELECT soLuong FROM giohang WHERE maSP = ? AND maKH = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $maSP, $maKH);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $row = $result->fetch_assoc()) {
        $currentQuantity = $row['soLuong'];

        // Xử lý tăng hoặc giảm số lượng
        if ($action === 'increase') {
            $newQuantity = $currentQuantity + 1;
        } elseif ($action === 'decrease' && $currentQuantity > 1) {
            $newQuantity = $currentQuantity - 1;
        } else {
            $newQuantity = $currentQuantity;
        }

        // Cập nhật số lượng trong cơ sở dữ liệu
        $updateSql = "UPDATE giohang SET soLuong = ? WHERE maSP = ? AND maKH = ?";
        $updateStmt = $conn->prepare($updateSql);
        $updateStmt->bind_param("iss", $newQuantity, $maSP, $maKH);
        if ($updateStmt->execute()) {
            $response['success'] = true;
            $response['newQuantity'] = $newQuantity;
        } else {
            $response['message'] = "Không thể cập nhật số lượng.";
        }
    } else {
        $response['message'] = "Sản phẩm không tồn tại trong giỏ hàng.";
    }
} else {
    $response['message'] = "Dữ liệu không hợp lệ.";
}

// Trả về JSON
header('Content-Type: application/json');
echo json_encode($response);
exit;
