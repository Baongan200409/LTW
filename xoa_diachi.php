<?php
require_once "config.php";
include 'session.php';

$maDiaChi = $_POST['maDiaChi'];
$maKH = getCustomerID();

// Kiểm tra xem địa chỉ có tồn tại hay không
$sql = "SELECT * FROM diachigiaohang WHERE maKH = ? AND maDiaChi = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $maKH, $maDiaChi);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Thực hiện xóa địa chỉ
    $deleteSQL = "DELETE FROM diachigiaohang WHERE maKH = ? AND maDiaChi = ?";
    $stmtDelete = $conn->prepare($deleteSQL);
    $stmtDelete->bind_param("si", $maKH, $maDiaChi);
    
    if ($stmtDelete->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['error' => 'Có lỗi xảy ra khi xóa địa chỉ.']);
    }
} else {
    echo json_encode(['error' => 'Không tìm thấy địa chỉ để xóa.']);
}

$stmt->close();
$conn->close();
?>
