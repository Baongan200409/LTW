<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông Tin Khách Hàng</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #007BFF;
        }
        .notification {
            text-align: center;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 4px;
            font-size: 16px;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            margin-bottom: 8px;
            font-weight: bold;
        }
        input, select {
            margin-bottom: 15px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            width: 100%;
        }
        input:focus, select:focus {
            outline: none;
            border-color: #007BFF;
        }
        .form-actions {
            display: flex;
            justify-content: space-between;
        }
        button {
            padding: 10px 15px;
            font-size: 16px;
            color: #fff;
            background-color: #007BFF;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #0056b3;
        }
        .button-reset {
            background-color: #6c757d;
        }
        .button-reset:hover {
            background-color: #5a6268;
        }
        .button-return {
    position: absolute;
    top: 20px; /* Đặt khoảng cách từ trên */
    right: 20px; /* Đặt khoảng cách từ bên phải */
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}

.button-return img {
    width: 40px; /* Điều chỉnh kích thước của hình ảnh */
    height: 40px; /* Điều chỉnh kích thước của hình ảnh */
    transition: transform 0.3s ease;
}

.button-return img:hover {
    transform: scale(1.2); /* Phóng to hình ảnh khi hover */
}
    </style>
    <script>
        // Tự động ẩn thông báo sau 3 giây
        function hideNotification() {
            const notification = document.querySelector('.notification');
            if (notification) {
                setTimeout(() => {
                    notification.style.display = 'none';
                }, 3000); // 3 giây
            }
        }
        window.onload = hideNotification;
    </script>
</head>
<body>
    <!-- Thêm nút quay lại phía dưới form -->
<!-- Thêm hình ảnh quay lại vào cuối trang -->
<div class="form-actions">
    <!-- Hình ảnh quay lại ở góc phải -->
    <a href="dondathang.php" class="button-return">
    <img src="./quaylai.png" alt="Quay lại">
    </a>
</div>
<div class="container">
    <h1>Thông Tin Khách Hàng</h1>
    <?php
    // Kết nối cơ sở dữ liệu
    require 'config.php';
    // Lấy mã khách hàng từ URL
    $maKH = isset($_GET['maKH']) ? $_GET['maKH'] : '';
    if (!$maKH) {
        die("Mã khách hàng không được cung cấp!");
    }

    // Xử lý cập nhật thông tin
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $tenKH = $_POST['tenKH'];
        $gioiTinh = $_POST['gioiTinh'];
        $ngaySinh = $_POST['ngaySinh'];
        $diaChi = $_POST['diaChi'];
        $soDienThoai = $_POST['soDienThoai'];

        $updateSQL = "UPDATE khachhang SET tenKH = ?, gioiTinh = ?, ngaySinh = ?, diaChi = ?, soDienThoai = ? WHERE maKH = ?";
        $updateStmt = $conn->prepare($updateSQL);
        $updateStmt->bind_param("sissss", $tenKH, $gioiTinh, $ngaySinh, $diaChi, $soDienThoai, $maKH);

        if ($updateStmt->execute()) {
            echo "<div class='notification success'>Cập nhật thông tin thành công!</div>";
        } else {
            echo "<div class='notification error'>Lỗi: " . $updateStmt->error . "</div>";
        }
    }

    // Lấy thông tin khách hàng mới nhất
    $sql = "SELECT * FROM khachhang WHERE maKH = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $maKH);
    $stmt->execute();
    $result = $stmt->get_result();
    $khachhang = $result->fetch_assoc();

    if (!$khachhang) {
        die("Không tìm thấy khách hàng với mã $maKH.");
    }
    ?>
    <form method="POST">
        <label for="tenKH">Tên khách hàng:</label>
        <input type="text" id="tenKH" name="tenKH" value="<?php echo htmlspecialchars($khachhang['tenKH']); ?>" required>

        <label for="gioiTinh">Giới tính:</label>
        <select id="gioiTinh" name="gioiTinh">
            <option value="1" <?php echo $khachhang['gioiTinh'] == 1 ? 'selected' : ''; ?>>Nam</option>
            <option value="0" <?php echo $khachhang['gioiTinh'] == 0 ? 'selected' : ''; ?>>Nữ</option>
        </select>

        <label for="ngaySinh">Ngày sinh:</label>
        <input type="date" id="ngaySinh" name="ngaySinh" value="<?php echo $khachhang['ngaySinh']; ?>" required>

        <label for="diaChi">Địa chỉ:</label>
        <input type="text" id="diaChi" name="diaChi" value="<?php echo $khachhang['diaChi']; ?>" required>

        <label for="soDienThoai">Số điện thoại:</label>
        <input type="text" id="soDienThoai" name="soDienThoai" value="<?php echo htmlspecialchars($khachhang['soDienThoai']); ?>" required>

        <div class="form-actions">
            <button type="submit">Lưu Thay Đổi</button>
        
        </div>
    </form>
</div>
</body>
</html>
