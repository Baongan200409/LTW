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
        .close-btn {
            float: right;
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: #555;
            transition: color 0.3s ease;
            margin: -50px -05px 10px 0; 
        }
        .close-btn:hover {
            color: #007bff;
        }
        .user-menu {
            position: relative;
        }

        .user-menu .dropdown-content {
            display: none;
            position: absolute;
            top: 30px;
            right: 0;
            background-color: #fff;
            box-shadow: 0 8px 1px rgba(0, 0, 0, 0.2);
            min-width: 150px;
            z-index: 1;
            border-radius: 5px;
        }

        .user-menu:hover .dropdown-content {
            display: block;
        }

        .dropdown-content span {
            display: block;
            padding: 5px;
            text-align: center;
            font-weight: bold;
            color: #333;
        }

        .dropdown-content a {
            display: block;
            text-align: center;
            color: #333;
            padding: 5px;
            text-decoration: none;
            font-size: 10px;
            transition: background-color 0.3s, color 0.3s;
        }

        .dropdown-content a:hover {
            background-color: #3498db;
            color: #fff;
        }

    </style>
</head>
<body>
<?php
    require_once "config.php";
    require_once "session.php";

    $errorMessage = '';
    $successMessage = '';

    // Lấy mã sản phẩm từ URL
    $maSP = isset($_GET['maSP']) ? $_GET['maSP'] : '';

    if (!$maSP) {
        die("Mã sản phẩm không hợp lệ!");
    }

    // Lấy thông tin sản phẩm từ cơ sở dữ liệu
    $sql = "SELECT * FROM sanpham WHERE maSP = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $maSP);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        die("Sản phẩm không tồn tại!");
    }

    $sanpham = $result->fetch_assoc();

    // Xử lý cập nhật sản phẩm
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $tenSP = $_POST['tenSP'];
        $giaNhap = $_POST['giaNhap'];
        $giaBan = $_POST['giaBan'];
        $maLoai = $_POST['maLoai'];
        $soLuongTonKho = $_POST['soLuongTonKho'];
        $ngayNhap = $_POST['ngayNhap'];
        $donVi = $_POST['donVi'];
        $hinhanh = $sanpham['hinhanh']; // Hình ảnh cũ

        // Kiểm tra và cập nhật hình ảnh
        if (isset($_FILES['hinhanh']) && $_FILES['hinhanh']['error'] === 0) {
            $fileName = $_FILES['hinhanh']['name'];
            $fileTmpName = $_FILES['hinhanh']['tmp_name'];
            $fileDestination = 'sanpham/' . basename($fileName);

            if (move_uploaded_file($fileTmpName, $fileDestination)) {
                $hinhanh = $fileName;
            } else {
                $errorMessage = "Lỗi khi tải lên hình ảnh!";
            }
        }

        // Cập nhật cơ sở dữ liệu
        if (empty($errorMessage)) {
            $sql = "UPDATE sanpham SET tenSP = ?, giaNhap = ?, giaBan = ?, maLoai = ?, soLuongTonKho = ?, ngayNhap = ?, donVi = ?, hinhanh = ? WHERE maSP = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssissssss", $tenSP, $giaNhap, $giaBan, $maLoai, $soLuongTonKho, $ngayNhap, $donVi, $hinhanh, $maSP);

            if ($stmt->execute()) {
                echo "<script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    if (confirm('Sản phẩm đã được cập nhật thành công!')) {
                                        window.location.href = 'sanpham.php';
                                    }
                                });
                            </script>";
            } else {
                $errorMessage = "Có lỗi khi cập nhật sản phẩm!";
            }
        }
    }
    $tenNV = '';
    if (isset($_SESSION['user'])) {
        $soDienThoai = $_SESSION['user'];
        $sqlUser = "SELECT nv.tenNV FROM nhanvien nv 
                    JOIN taiKhoan tk ON nv.soDienThoai = tk.soDienThoai 
                    WHERE nv.soDienThoai = ?";
        $stmt = $conn->prepare($sqlUser);
        $stmt->bind_param("s", $soDienThoai);
        $stmt->execute();
        $stmt->bind_result($tenNV);
        $stmt->fetch();
        $stmt->close();
    } 
    ?>

    <div class="header">
        <img style="width: 100px" src="logo.png" alt="Logo">
        <ul>
        <li><a href=""><i class="fa-regular fa-bell"></i></a></li>
        <li class="user-menu">
            <a href="javascript:void(0);" id="userIcon"><i class="fa-solid fa-user"></i></a>
            <span><?php echo htmlspecialchars($tenNV); ?></span>
            <div class="dropdown-content">
                <?php if (!empty($tenNV)): ?>
                    <a href="xulydangxuat.php">Đăng xuất</a>
                <?php else: ?>
                    <a href="dangnhap.php">Đăng nhập</a>
                <?php endif; ?>
            </div>
        </li>
    </ul>            
    </div>

    <div class="bar">
        <ul>
            <li><a href="sanpham.php">Sản phẩm</a></li>
            <li><a href="">Khách hàng</a></li>
            <li><a href="donhang.php">Đơn hàng</a></li>
            <li><a href="">Báo cáo doanh thu</a></li>
        </ul>
    </div>

    <div class="form-container">
        <?php if ($errorMessage): ?>
            <div class="error"><?php echo $errorMessage; ?></div>
        <?php elseif ($successMessage): ?>
            <div class="success"><?php echo $successMessage; ?></div>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data" autocomplete="off">
            <h2>Cập nhật sản phẩm</h2>
            <a class="close-btn" href="sanpham.php">
                <i class="fa-solid fa-circle-xmark"></i>
            </a>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="maSP">Mã sản phẩm</label>
                    <input type="text" name="maSP" id="maSP" value="<?php echo $sanpham['maSP']; ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="tenSP">Tên sản phẩm</label>
                    <input type="text" name="tenSP" id="tenSP" value="<?php echo $sanpham['tenSP']; ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="giaNhap">Giá nhập</label>
                    <input type="number" name="giaNhap" id="giaNhap" value="<?php echo $sanpham['giaNhap']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="giaBan">Giá bán</label>
                    <input type="number" name="giaBan" id="giaBan" value="<?php echo $sanpham['giaBan']; ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="maLoai">Loại sản phẩm</label>
                    <select name="maLoai" id="maLoai" required>
                        <option value="">Chọn loại sản phẩm</option>
                        <option value="LS0001" <?php echo $sanpham['maLoai'] == 'LS0001' ? 'selected' : ''; ?>>Đồ ăn</option>
                        <option value="LS0002" <?php echo $sanpham['maLoai'] == 'LS0002' ? 'selected' : ''; ?>>Đồ uống</option>
                        <option value="LS0003" <?php echo $sanpham['maLoai'] == 'LS0003' ? 'selected' : ''; ?>>Tiện ích gia đình</option>
                        <option value="LS0004" <?php echo $sanpham['maLoai'] == 'LS0004' ? 'selected' : ''; ?>>Hàng gia dụng</option>
                        <option value="LS0005" <?php echo $sanpham['maLoai'] == 'LS0005' ? 'selected' : ''; ?>>Văn phòng phẩm</option>
                        <option value="LS0006" <?php echo $sanpham['maLoai'] == 'LS0006' ? 'selected' : ''; ?>>Đồ chơi</option>
                        <option value="LS0007" <?php echo $sanpham['maLoai'] == 'LS0007' ? 'selected' : ''; ?>>Sản phẩm làm đẹp</option>
                        <option value="LS0008" <?php echo $sanpham['maLoai'] == 'LS0008' ? 'selected' : ''; ?>>Thực phẩm đóng hộp</option>
                    </select>

                </div>
                <div class="form-group">
                    <label for="soLuongTonKho">Số lượng tồn kho</label>
                    <input type="number" name="soLuongTonKho" id="soLuongTonKho" value="<?php echo $sanpham['soLuongTonKho']; ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="ngayNhap">Ngày nhập</label>
                    <input type="date" name="ngayNhap" id="ngayNhap" value="<?php echo $sanpham['ngayNhap']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="donVi">Đơn vị</label>
                    <input type="text" name="donVi" id="donVi" value="<?php echo $sanpham['donVi']; ?>" required>
                </div>
            </div>
            <div class="form-group full-width">
                <label for="hinhanh">Hình ảnh</label>
                <input type="file" name="hinhanh" id="hinhanh">
                <p>Hình ảnh hiện tại: <img src="sanpham/<?php echo $sanpham['hinhanh']; ?>" style="width: 100px;"></p>
            </div>
            <div class="btn-container">
                <button class="btn" type="submit">Cập nhật sản phẩm</button>
            </div>
        </form>
    </div>
    <script>
    const userIcon = document.getElementById('userIcon');
    const dropdown = document.querySelector('.dropdown-content');

    userIcon.addEventListener('click', function (event) {
        event.stopPropagation(); 
        dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
    });

    document.addEventListener('click', function (event) {
        if (!dropdown.contains(event.target) && event.target !== userIcon) {
            dropdown.style.display = 'none';
        }
    });
</script>
</body>
</html>
