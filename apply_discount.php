<?php
require_once "config.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subtotal = (double)($_POST['subtotal'] ?? 0);
    $selectedDiscountId = $_POST['discount_code'] ?? '';

    $response = [
        'success' => false,
        'discountAmount' => '0 đ',
        'totalPayment' => number_format($subtotal, 0, ',', '.'),
    ];

    if (!empty($selectedDiscountId) && $subtotal > 0) {
        // Truy vấn để lấy thông tin mã giảm giá
        $stmt = $conn->prepare("SELECT * FROM magiamgia WHERE idMaGG = ? AND dieuKienDonHangToiThieu <= ?");
        $stmt->bind_param("id", $selectedDiscountId, $subtotal);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $selectedDiscount = $result->fetch_assoc();
            $discountAmount = $selectedDiscount['soTienGiam'];
            $totalPayment = $subtotal - $discountAmount;

            $response['success'] = true;
            $response['discountAmount'] = '-' . number_format($discountAmount, 0, ',', '.') . ' đ';
            $response['totalPayment'] = number_format($totalPayment, 0, ',', '.');
        }

        $stmt->close();
    }

    echo json_encode($response);
}
?>
