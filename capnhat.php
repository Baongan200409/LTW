<?php
    require_once "config.php";
    include 'session.php';
    $maKH = $_SESSION['user'];

    $hoTen = $_POST['hoTen'];
    $soDienThoai = $_POST['soDienThoai'];
    $diaChi = $_POST['diaChi'];
    $huyen = $_POST['huyen'];
    $phuong = $_POST['phuong'];
    $tinh = $_POST['tinh'];
    $diaChiMacDinh = isset($_POST['diaChiMacDinh']) ? 1 : 0;
    $maDiaChi = $_POST['maDiaChi'];

    // Nếu địa chỉ mặc định được chọn, bỏ mặc định các địa chỉ khác
    if ($diaChiMacDinh == 1) {
        $unsetDefaultSQL = "UPDATE diachigiaohang SET diaChiMacDinh = 0 WHERE maKH = ?";
        $stmtUnset = $conn->prepare($unsetDefaultSQL);
        $stmtUnset->bind_param("s", $maKH);
        $stmtUnset->execute();
        $stmtUnset->close();
    }

    // Thêm mới hoặc cập nhật
    if (empty($maDiaChi)) {
        // Thêm mới địa chỉ
        $insertSQL = "INSERT INTO diachigiaohang (maKH, hoTen, soDienThoai, diaChi, huyen, phuong, tinh, diaChiMacDinh) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insertSQL);
        $stmt->bind_param("sssssssi", $maKH, $hoTen, $soDienThoai, $diaChi, $huyen, $phuong, $tinh, $diaChiMacDinh);
    } else {
        // Cập nhật địa chỉ
        $updateSQL = "UPDATE diachigiaohang SET hoTen = ?, soDienThoai = ?, diaChi = ?, huyen = ?, phuong = ?, tinh = ?, diaChiMacDinh = ? 
                    WHERE maKH = ? AND maDiaChi = ?";
        $stmt = $conn->prepare($updateSQL);
        $stmt->bind_param("ssssssisi", $hoTen, $soDienThoai, $diaChi, $huyen, $phuong, $tinh, $diaChiMacDinh, $maKH, $maDiaChi);
    }

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['error' => 'Có lỗi xảy ra khi lưu thông tin']);
    }

    $conn->close();
?>
