<?php
require_once "config.php";
session_start();

header('Content-Type: application/json');

// Đọc dữ liệu từ AJAX
$data = json_decode(file_get_contents('php://input'), true);
$maDiaChi = $data['maDiaChi'] ?? null;
include 'session.php';
$maKH = $maKH = $_SESSION['user'];

if ($maDiaChi && $maKH) {
    // Lấy thông tin địa chỉ đã chọn
    $sql = "SELECT maDiaChi, hoTen, soDienThoai, diaChi, tinh, huyen, phuong 
            FROM diachigiaohang 
            WHERE maDiaChi = ? AND maKH = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $maDiaChi, $maKH);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $address = $result->fetch_assoc();
        
        // Lưu địa chỉ vào session mà không thay đổi trạng thái mặc định
        $_SESSION['selected_address'] = $address;
        
        echo json_encode(['success' => true, 'address' => $address]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Địa chỉ không hợp lệ.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Dữ liệu không hợp lệ.']);
}
?>
