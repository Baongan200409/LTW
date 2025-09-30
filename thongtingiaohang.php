<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông Tin Giao Hàng</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #b2f0b6, #b3e5fc);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .form-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 400px;
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .submit-btn {
            background: linear-gradient(to right, #ff9a9e, #fad0c4);
            color: white;
            border: none;
            padding: 10px;
            margin: 10px;
            border-radius: 5px;
            cursor: pointer;
            width: 250px;
            font-size: 16px;
        }

        .delete-btn {
            background: linear-gradient(to right, rgb(145, 254, 189), rgb(196, 250, 222));
            color: white;
            border: none;
            padding: 10px;
            margin: 10px;
            border-radius: 5px;
            cursor: pointer;
            width: 100px;
            font-size: 16px;
        }

        #diaChiMacDinh {
            width: 15px;
        }
    </style>
</head>

<body>
    <?php
     include 'session.php';
    ?>
    <div class="form-container">
        <h2>THÔNG TIN GIAO HÀNG</h2>
        <?php
        $maKH = $_SESSION['user'];
        $maDiaChi = '';
        // Kiểm tra nếu đang thêm địa chỉ mới
        if (isset($_GET['action']) && $_GET['action'] === 'add') {
            $isAddingNew = true;
            $diachigiaohang = [
                'maDiaChi' => '',
                'hoTen' => '',
                'soDienThoai' => '',
                'diaChi' => '',
                'huyen' => '',
                'phuong' => '',
                'tinh' => '',
                'diaChiMacDinh' => 0
            ];
        } else {
            $isAddingNew = false;
            $maDiaChi = $_GET['maDiaChi'];

            // Lấy thông tin địa chỉ từ cơ sở dữ liệu
            $sql = "SELECT * FROM diachigiaohang WHERE maKH = ? AND maDiaChi = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("si", $maKH, $maDiaChi);
            $stmt->execute();
            $result = $stmt->get_result();
            $diachigiaohang = $result->fetch_assoc();

            if (!$diachigiaohang) {
                die("Không tìm thấy địa chỉ với mã $maDiaChi.");
            }
        }
        ?>
        <form id="updateForm" method="POST" action="capnhat.php">
            <input type="hidden" name="maDiaChi" value="<?php echo htmlspecialchars($maDiaChi); ?>">
            <div class="form-group">
                <label for="hoTen"><b>Họ và tên</b></label>
                <input type="text" id="hoTen" name="hoTen"
                    value="<?php echo htmlspecialchars($diachigiaohang['hoTen']); ?>" required>
            </div>
            <div class="form-group">
                <label for="soDienThoai"><b>Số điện thoại</b></label>
                <input type="text" id="soDienThoai" name="soDienThoai"
                    value="<?php echo htmlspecialchars($diachigiaohang['soDienThoai']); ?>" required>
            </div>
            <div class="form-group">
                <label for="diaChi"><b>Địa chỉ</b></label>
                <input type="text" id="diaChi" name="diaChi"
                    value="<?php echo htmlspecialchars($diachigiaohang['diaChi']); ?>" required>
            </div>
            <div class="form-group">
                <label for="huyen"><b>Huyện</b></label>
                <input type="text" id="huyen" name="huyen"
                    value="<?php echo htmlspecialchars($diachigiaohang['huyen']); ?>" required>
            </div>
            <div class="form-group">
                <label for="phuong"><b>Phường/Xã </b></label>
                <input type="text" id="phuong" name="phuong"
                    value="<?php echo htmlspecialchars($diachigiaohang['phuong']); ?>" required>
            </div>
            <div class="form-group">
                <label for="tinh"><b>Tỉnh</b><i> (Viết hoa chữ cái đầu tiên, VD: Bạc Liêu)</i></label>
                <input type="text" id="tinh" name="tinh"
                    value="<?php echo htmlspecialchars($diachigiaohang['tinh']); ?>" required>
            </div>
            <div class="form-group">
                <label>
                    <input type="checkbox" id="diaChiMacDinh" name="diaChiMacDinh" <?php echo $diachigiaohang['diaChiMacDinh'] ? 'checked' : ''; ?>>
                    Đặt làm địa chỉ mặc định
                </label>
            </div>
            <button type="submit" class="submit-btn">Xác nhận</button>
            <!-- Nút xóa địa chỉ -->
            <button type="button" class="delete-btn" id="deleteAddressBtn">Xóa địa chỉ</button>
        </form>
    </div>

    <script>
        document.getElementById("updateForm").addEventListener("submit", function (event) {
            event.preventDefault(); // Chặn form submit tự động
            var isValid = true;
            var requiredFields = document.querySelectorAll("input[required]");

            requiredFields.forEach(function (field) {
                if (!field.value.trim()) {
                    isValid = false;
                    alert("Vui lòng điền đầy đủ các trường yêu cầu.");
                    return;
                }
            });

            if (!isValid) {
                return; // Nếu không hợp lệ, ngừng xử lý
            } else {
                var formData = new FormData(this);

                var xhr = new XMLHttpRequest();
                xhr.open("POST", "capnhat.php", true);
                xhr.onload = function () {
                    if (xhr.status === 200) {
                        var response = JSON.parse(xhr.responseText);
                        if (response.error) {
                            alert("Có lỗi xảy ra: " + response.error);
                        } else {
                            alert("Thông tin đã được cập nhật!");
                            // Chuyển hướng về trang danhsachdiachi.php để hiển thị danh sách mới
                            window.location.href = "danhsachdiachi.php";
                        }
                    } else {
                        alert("Có lỗi xảy ra khi cập nhật thông tin.");
                    }
                };
                xhr.send(formData);
            }
        });

        document.getElementById("deleteAddressBtn").addEventListener("click", function () {
            if (confirm("Bạn có chắc chắn muốn xóa địa chỉ này không?")) {
                var maDiaChi = "<?php echo htmlspecialchars($maDiaChi); ?>"; // lấy mã địa chỉ

                var xhr = new XMLHttpRequest();
                xhr.open("POST", "xoa_diachi.php", true);
                xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                xhr.onload = function () {
                    if (xhr.status === 200) {
                        var response = JSON.parse(xhr.responseText);
                        if (response.success) {
                            alert("Địa chỉ đã được xóa!");
                            window.location.href = "danhsachdiachi.php"; // Quay lại danh sách địa chỉ
                        } else {
                            alert("Có lỗi xảy ra khi xóa địa chỉ.");
                        }
                    } else {
                        alert("Có lỗi xảy ra khi xóa địa chỉ.");
                    }
                };
                xhr.send("maDiaChi=" + maDiaChi); // Gửi mã địa chỉ cần xóa
            }
        });
    </script>
</body>

</html>