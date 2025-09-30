<?php
require_once "config.php";

header('Content-Type: application/json');

// Nhận dữ liệu từ AJAX
$data = json_decode(file_get_contents("php://input"), true);
$order_id = $data['order_id'] ?? '';
$new_status = $data['status'] ?? '';

// Kiểm tra dữ liệu
if (empty($order_id) || empty($new_status)) {
    echo json_encode(['success' => false, 'message' => 'Dữ liệu không hợp lệ.']);
    exit;
}

// Cập nhật tình trạng đơn hàng trong cơ sở dữ liệu
$sql = "UPDATE dondathang SET tinhTrang = ? WHERE maDH = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $new_status, $order_id);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'order_id' => $order_id,
        'status' => $new_status,
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Không thể cập nhật trạng thái.']);
}

$stmt->close();
$conn->close();
