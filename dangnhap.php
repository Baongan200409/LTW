<?php
// Kết nối cơ sở dữ liệu
require_once "config.php";

// Kiểm tra hành động (action)
$action = isset($_GET['action']) ? $_GET['action'] : 'login';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'register') {
        // Xử lý đăng ký
        $username = $_POST['username'];
        $password = $_POST['password'];
        $email = $_POST['email'];
        // Mã hóa mật khẩu
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $quyen = "Khách hàng";

        // Thực hiện thêm dữ liệu
        $sql = "INSERT INTO taikhoan (soDienThoai, matKhau, email,quyen) VALUES (?, ?, ?,?)";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("ssss", $username, $hashedPassword, $email, $quyen);
            if ($stmt->execute()) {
                // Lấy mã khách hàng lớn nhất
                $sqlMaxMaKH = "SELECT MAX(maKH) AS maxMaKH FROM khachhang";
                $result = $conn->query($sqlMaxMaKH);
                if ($result) {
                    $row = $result->fetch_assoc();
                    $maxMaKH = $row['maxMaKH'] ?? 'KH0001'; // Nếu bảng rỗng, bắt đầu từ KH0000
                    // Lấy phần số từ mã khách hàng và tăng giá trị
                    $numericPart = (int) substr($maxMaKH, 2); // Bỏ đi "KH" và chuyển thành số
                    $newNumericPart = $numericPart + 1;
                    $newMaKH = 'KH' . str_pad($newNumericPart, 4, '0', STR_PAD_LEFT); // Thêm số 0 vào trước để đủ 4 chữ số
                } else {
                    throw new Exception("Error querying 'khachhang': " . $conn->error);
                }
                $startName = "chưa có tên";

                // Thêm dữ liệu vào bảng khachhang
                $sqlKhachHang = "INSERT INTO khachhang (maKH, soDienThoai,tenKH) VALUES (?, ?, ?)";
                $stmtKhachHang = $conn->prepare($sqlKhachHang);
                if ($stmtKhachHang) {
                    $stmtKhachHang->bind_param("sss", $newMaKH, $username, $startName);
                    $stmtKhachHang->execute();
                    $stmtKhachHang->close();
                } else {
                    throw new Exception("Error preparing statement for 'khachhang': " . $conn->error);
                }
            } else {
                $message = "Error: " . $conn->error;
            }
            echo "<script> alert('Bạn đã đăng ký thành công!'); 
                window.location.href = '?action=login'; // Chuyển hướng đến trang đăng nhập
                </script>";
            exit();
        } else {
            $message = "Error: " . $stmt->error;
        }
        $stmt->close();
    } elseif ($action === 'login') {
        // Xử lý đăng nhập
        $username = $_POST['username'];
        $password = $_POST['password'];
        $role = $_POST['role'];
        // Kiểm tra thông tin người dùng
        $sql = "SELECT * FROM taikhoan WHERE soDienThoai = ? AND quyen = ?";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("ss", $username, $role); // Kiểm tra cả tên đăng nhập và quyền
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();

            if ($user && password_verify($password, $user['matKhau'])) {
                // Đăng nhập thành công
                // Lưu thông tin đăng nhập vào session

                // Chuyển hướng dựa trên quyền

                if ($role == 'Nhân viên') {
                    $sql = "SELECT maNV FROM nhanvien WHERE soDienThoai = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("s", $username);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $maKH = $result->fetch_assoc();
                    $session = $maKH['maNV'];
                    session_start();
                    $_SESSION['user'] = $session;
                    $_SESSION['role'] = $role;             
                    echo "<script>alert('Đăng nhập thành công! Chào mừng nhân viên.'); window.location.href = 'sanpham.php';</script>";
                } else if ($role == 'Khách hàng') {
                    $sql = "SELECT maKH FROM khachhang WHERE soDienThoai = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("s", $username);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $maKH = $result->fetch_assoc();
                    $session = $maKH['maKH'];
                    session_start();
                    $_SESSION['user'] = $session;
                    $_SESSION['role'] = $role;
                    echo "<script>alert('Đăng nhập thành công! Chào mừng khách hàng.'); window.location.href = 'trangchu.php';</script>";
                }
                exit();
            } else {
                echo "<script>alert('Tên đăng nhập, mật khẩu hoặc phân quyền không đúng!'); window.history.back();</script>";
            }
            $stmt->close();
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}
?>

<html>

<head>
    <title>PHP Web App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-container {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 450px;
            height: 100%;
            max-height: 400px;
            align-items: center;
            text-align: center;
        }

        .password-container {
            position: relative;
            width: 100%;
            height: 50px;
            display: flex;
            align-items: center;
        }

        .password-container input {
            height: 40px;
            /* Chiều cao input */
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .password-container button {
            position: absolute;
            width: 50px;
            height: 50px;
            right: 0;
            top: -1;
            background: none;
            border: none;
            color: black;
        }

        .password-container button:hover {
            background: none;
            color: black;
        }


        h2 {
            text-align: center;
            margin-top: 10;
            /* Đảm bảo không có khoảng cách lớn trên đầu */
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            height: 50px;
            padding: 0.8em;
            margin: 0.8em 0;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .btnlogin {
            display: block;
            /* Chuyển button sang dạng block để dễ căn giữa */
            margin: 0.5cm auto 0 auto;
            ;
            /* Căn giữa theo chiều ngang */
            width: 60%;
            padding: 0.6em;
            border: none;
            background-color: #007bff;
            color: white;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        .radio-container {
            display: flex;
            gap: 10px;
            /* Khoảng cách giữa các radio button */
            align-items: center;
            /* Căn giữa theo trục dọc */
            justify-content: center;
            /* Căn giữa theo chiều ngang */
            margin-top: 10px;
            /* Khoảng cách phía trên */
        }

        .radio-container input[type="radio"] {
            margin-left: 5px;
            /* Khoảng cách giữa radio button và label */
        }

        .link {
            margin-top: 15px;
            display: block;
            font-size: 14px;
            color: #007bff;
            text-decoration: none;
        }

        .link:hover {
            text-decoration: underline;
        }

        .error {
            color: red;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <?php if (isset($message)): ?>
            <p><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <?php if ($action === 'login'): ?>
            <h2>Đăng nhập</h2>
            <form method="POST" action="?action=login">
                <!--  Tên đăng nhập  -->
                <input type="text" name="username" placeholder="Tên đăng nhập" required>
                <!-- Mật khẩu -->
                <div class="password-container">
                    <input type="password" id="password" name="password" placeholder="Mật khẩu" required>
                    <button type="button" id="togglePassword"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                            fill="currentColor" class="bi bi-eye-fill" viewBox="0 0 16 16">
                            <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0" />
                            <path
                                d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8m8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7" />
                        </svg></button>
                </div>
                <!-- Phân quyền -->
                <div class="form-group">
                    <div class="radio-container">
                        <input type="radio" id="employee" name="role" value="Nhân viên" required>
                        <label for="employee">Nhân viên</label>
                        <input type="radio" id="customer" name="role" value="Khách hàng" required>
                        <label for="customer">Khách hàng</label>
                    </div>
                </div>

                <button class="btnlogin" type="submit">Đăng nhập</button>
            </form>
            <a href="?action=register" class="link">Đăng ký tài khoản mới</a>
            <a href="?action=forgot_password" class="link">Quên mật khẩu?</a>
        <?php elseif ($action === 'register'): ?>
            <h2>Đăng ký</h2>
            <form method="POST" action="?action=register">
                <input type="text" name="username" placeholder="Số điện thoại" required>
                <input type="password" name="password" placeholder="Mật khẩu" required>
                <input type="text" name="email" placeholder="Email" required>
                <button class="btnlogin" type="submit">Đăng ký</button>
            </form>
            <a href="?action=login" class="link">Quay lại đăng nhập</a>
        <?php endif; ?>
    </div>
    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const passwordField = document.getElementById('password');
            const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordField.setAttribute('type', type);

            // Thay đổi icon trong nút
            this.innerHTML = type === 'password'
                ? '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye-fill" viewBox="0 0 16 16"><path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0"/><path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8m8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7"/></svg>'
                : '🙈';
            // Đổi biểu tượng khi ở trạng thái hiện mật khẩu
        });

    </script>
</body>

</html>