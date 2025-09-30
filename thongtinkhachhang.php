<?php
require_once "config.php";

// Truy vấn thông tin khách hàng Nguyễn Văn A
$maKH = 'KH0001'; // ID của Nguyễn Văn A
$sql = "SELECT * FROM khachhang WHERE maKH = '$maKH'";
$result = $conn->query($sql);

// Hiển thị thông tin khách hàng
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    ?>
    <!DOCTYPE html>
    <html lang="vi">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Thông tin khách hàng</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                margin: 20px;
            }
            .info-box {
                border: 1px solid #ccc;
                padding: 20px;
                width: 400px;
                margin: auto;
                background-color: #f9f9f9;
                border-radius: 8px;
            }
            .info-box h2 {
                text-align: center;
                color: #333;
            }
            .info-row {
                margin-bottom: 10px;
            }
            .info-label {
                font-weight: bold;
                display: inline-block;
                width: 120px;
            }
        </style>
    </head>
    <body>
        <div class="info-box">
            <h2>Thông tin khách hàng</h2>
            <div class="info-row"><span class="info-label">Mã KH:</span> <?= $row['maKH'] ?></div>
            <div class="info-row"><span class="info-label">Tên KH:</span> <?= $row['tenKH'] ?></div>
            <div class="info-row"><span class="info-label">Giới tính:</span> <?= $row['gioiTinh'] == 1 ? 'Nam' : 'Nữ' ?></div>
            <div class="info-row"><span class="info-label">Ngày sinh:</span> <?= $row['ngaySinh'] ?></div>
            <div class="info-row"><span class="info-label">Địa chỉ:</span> <?= $row['diaChi'] ?></div>
            <div class="info-row"><span class="info-label">Số ĐT:</span> <?= $row['soDienThoai'] ?></div>
        </div>
    </body>
    </html>
    <?php
} else {
    echo "Không tìm thấy thông tin khách hàng.";
}

// Đóng kết nối
$conn->close();
?>