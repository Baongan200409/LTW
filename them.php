<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>POCO</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            font-family: Arial, sans-serif;
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 24px;
            color: #333;
            text-transform: uppercase;
        }

        .form-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 15px;
        }

        .form-group {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }

        .form-group input,
        .form-group select {
            padding: 10px;
            font-size: 14px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #007bff;
            outline: none;
        }

        .form-group.full-width {
            width: 100%;
        }

        .btn {
            display: inline-block; 
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin: 15px; 
            text-align: center; 
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
        }

        .btn:hover {
            background-color: #0056b3;
        }

        .success {
            color: green;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .error {
            color: red;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .btn-container {
            display: flex;
            justify-content: center;
            align-items: center;
        }
    </style>
</head>
<body>
    <?php
    require_once "config.php";

    $successMessage = ''; 
    $errorMessage = '';   

    // Auto-generate product code
    define('PREFIX', 'SP'); 
    $newMaSP = '';

    $sql = "SELECT maSP FROM sanpham ORDER BY maSP DESC LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $lastMaSP = $row['maSP'];
        $number = (int)substr($lastMaSP, strlen(PREFIX));
        $newNumber = $number + 1;
        $newMaSP = PREFIX . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    } else {
        $newMaSP = PREFIX . '0001';
    }

    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
        $maSP = $newMaSP; 
        $tenSP = $_POST['tenSP'];
        $giaNhap = $_POST['giaNhap'];
        $giaBan = $_POST['giaBan'];
        $maLoai = $_POST['maLoai'];
        $soLuongTonKho = $_POST['soLuongTonKho'];
        $ngayNhap = $_POST['ngayNhap'];
        $donVi = $_POST['donVi'];
    if (!empty($_POST['ngayNhap'])) {
        $ngayNhap = $_POST['ngayNhap']; // Dữ liệu từ form (yyyy-mm-dd)
        $formattedDate = date("d/m/Y", strtotime($ngayNhap)); // Chuyển sang dd/mm/yyyy
        echo "Ngày nhập: " . $formattedDate;
    }

        if (empty($maLoai)) {
            $errorMessage = "Vui lòng chọn loại sản phẩm!";
        } elseif (isset($_FILES['hinhanh']) && $_FILES['hinhanh']['error'] === 0) {
            $fileName = $_FILES['hinhanh']['name'];
            $fileTmpName = $_FILES['hinhanh']['tmp_name'];
            $fileDestination = 'sanpham/' . basename($fileName);

            if (move_uploaded_file($fileTmpName, $fileDestination)) {
                $sql = "INSERT INTO sanpham (maSP, tenSP, giaNhap, giaBan, maLoai, soLuongTonKho, ngayNhap, donVi, hinhanh) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

                if ($stmt = $conn->prepare($sql)) {
                    $stmt->bind_param("ssiisssss", $maSP, $tenSP, $giaNhap, $giaBan, $maLoai, $soLuongTonKho, $ngayNhap, $donVi, $fileName);

                    if ($stmt->execute()) {
                        echo "<script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    if (confirm('Sản phẩm đã được thêm thành công!')) {
                                        window.location.href = 'them.php';
                                    }
                                });
                            </script>";
                    } else {
                        $errorMessage = "Có lỗi khi thêm sản phẩm!";
                    }
                    $stmt->close();
                }
            } else {
                $errorMessage = "Lỗi khi tải lên hình ảnh!";
            }
        } else {
            $errorMessage = "Vui lòng chọn hình ảnh!";
        }
    }
    ?>

    <div class="header">
        <img style="width: 100px" src="logo.png" alt="Logo">
        <ul>
            <li><a href=""><i class="fa-regular fa-bell"></i></a></li>
            <li><a href=""><i class="fa-solid fa-user"></i></a></li>
        </ul>            
    </div>

    <div class="bar">
        <ul>
            <li><a href="sanpham.php" class="active">Sản phẩm</a></li>
            <li><a href="">Khách hàng</a></li>
            <li><a href="donhang.php">Đơn hàng</a></li>
            <li><a href="">Báo cáo doanh thu</a></li>
        </ul>
    </div>
    <div class="form-container">
        <?php if (!empty($errorMessage)): ?>
            <div class="error"><?php echo $errorMessage; ?></div>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data" autocomplete="off">
            <h2>Thêm sản phẩm mới</h2>
            <div class="form-row">
                <div class="form-group">
                    <label for="maSP">Mã sản phẩm</label>
                    <input type="text" name="maSP" id="maSP" value="<?php echo $newMaSP; ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="tenSP">Tên sản phẩm</label>
                    <input type="text" name="tenSP" id="tenSP" placeholder="Nhập tên sản phẩm" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="giaNhap">Giá nhập</label>
                    <input type="number" name="giaNhap" id="giaNhap" placeholder="Nhập giá nhập" required>
                </div>
                <div class="form-group">
                    <label for="giaBan">Giá bán</label>
                    <input type="number" name="giaBan" id="giaBan" placeholder="Nhập giá bán" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="maLoai">Loại sản phẩm</label>
                    <select name="maLoai" id="maLoai" required>
                        <option value="">Danh mục sản phẩm</option>
                        <option value="LS0001">Đồ ăn</option>
                        <option value="LS0002">Đồ uống</option>
                        <option value="LS0003">Tiện ích gia đình</option>
                        <option value="LS0004">Hàng gia dụng</option>
                        <option value="LS0005">Văn phòng phẩm</option>
                        <option value="LS0006">Đồ chơi</option>
                        <option value="LS0007">Sản phẩm làm đẹp</option>
                        <option value="LS0008">Thực phẩm đóng hộp</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="soLuongTonKho">Số lượng tồn kho</label>
                    <input type="number" name="soLuongTonKho" id="soLuongTonKho" placeholder="Nhập số lượng" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="ngayNhap">Ngày nhập</label>
                    <input type="date" name="ngayNhap" id="ngayNhap" required>
                </div>
                <div class="form-group">
                    <label for="donVi">Đơn vị</label>
                    <input type="text" name="donVi" id="donVi" placeholder="Nhập đơn vị" required>
                </div>
            </div>

            <div class="form-group full-width">
                <label for="hinhanh">Hình ảnh</label>
                <input type="file" name="hinhanh" id="hinhanh" accept="image/*" required>
            </div>
            <div class="btn-container">
                <button class="btn" type="submit" name="submit">Thêm sản phẩm</button>
            </div>
        </form>
    </div>
</body>
</html>
