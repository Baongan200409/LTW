<?php
require_once "config.php";
require_once "session.php";

// Lấy dữ liệu đầu vào từ GET hoặc đặt mặc định
$order_id = isset($_GET['order_id']) ? $_GET['order_id'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';
$product_name = isset($_GET['product_name']) ? $_GET['product_name'] : '';
$customer_name = isset($_GET['customer_name']) ? $_GET['customer_name'] : '';

// Truy vấn dữ liệu từ bảng dondathang
$sql_orders = "SELECT * FROM dondathang WHERE 1=1";

if (!empty($order_id)) {
    $sql_orders .= " AND maDH LIKE '%$order_id%'";
}
if (!empty($status)) {
    $sql_orders .= " AND tinhTrang LIKE '%$status%'";
}
if (!empty($customer_name)) {
    $sql_orders .= " AND tenKH LIKE '%$customer_name%'";
}

$result_orders = $conn->query($sql_orders);
$orders = [];
if ($result_orders) {
    $orders = $result_orders->fetch_all(MYSQLI_ASSOC);
}

// Truy vấn dữ liệu từ bảng chitietdondat và sanpham
$sql_details = "
    SELECT 
        ct.soLuong, 
        ct.maDH, 
        ct.giaBan, 
        sp.tenSP 
    FROM chitietdondat ct 
    JOIN sanpham sp ON ct.maSP = sp.maSP
";
$result_details = $conn->query($sql_details);

$details = [];
if ($result_details && $result_details->num_rows > 0) {
    $details = $result_details->fetch_all(MYSQLI_ASSOC); // Lấy toàn bộ dữ liệu dưới dạng mảng
}
$tenNV = '';
if (isset($_SESSION['user'])) {
    $soDienThoai = $_SESSION['user'];
    $sqlUser = "SELECT nv.tenNV FROM nhanvien nv 
                    JOIN taiKhoan tk ON nv.soDienThoai = tk.soDienThoai
                    WHERE nv.maNV = ?";
    $stmt = $conn->prepare($sqlUser);
    $stmt->bind_param("s", $soDienThoai);
    $stmt->execute();
    $stmt->bind_result($tenNV);
    $stmt->fetch();
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>POCO</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th,
        table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        table th {
            background-color: #f2f2f2;
        }

        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table tr:hover {
            background-color: #f1f1f1;
        }

        /* Thiết kế menu icon */
        .user-menu {
            position: relative;
            display: inline-block;
        }

        .menu-icon {
            width: 50px;
            /* Kích thước ảnh phù hợp */
            height: 50px;
            border-radius: 50%;
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .menu-icon:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        /* Thiết kế dropdown menu */
        .dropdown-content {
            display: none;
            /* Ẩn mặc định */
            position: absolute;
            top: 0 px;
            /* Khoảng cách ngay dưới icon */
            right: 2;
            /* Canh chỉnh sát bên phải */
            background-color: #fff;
            min-width: auto;
            /* Tự điều chỉnh theo nội dung */
            box-shadow: rgba(0, 0, 0, 0.2);
            border-radius: 5px;
            /* Bo góc nhẹ */
            z-index: 11;
            padding: 0;
            /* Xóa khoảng thừa bên trong menu */
        }

        .dropdown-content a {
            text-decoration: none;
            background-color: rgb(135, 207, 255);
            display: block;
            color: #333;
            padding: 0;
            /* Giảm padding để khung sát hơn */
            font-size: 12px;
            /* Giảm kích thước chữ */
            border-bottom: 1px solid #ddd;
            transition: background-color 0.3s, color 0.3s;
        }

        .dropdown-content a:hover {
            background-color: #3498db;
            color: #fff;
        }


        /* Hiển thị menu khi hover */
        .user-menu:hover .dropdown-content {
            display: block;
        }
    </style>
</head>

<body>
    <div class="header">
        <img style="width: 100px" src="hinh/logo.png">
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
    </div>
    </li>
    </ul>
    </div>
    <div class="bar">
        <ul>
            <li><a href="sanpham.php">Sản phẩm</a></li>
            <li><a href="">Khách hàng</a></li>
            <li><a href="" class="active">Đơn hàng</a></li>
            <li><a href="">Báo cáo doanh thu</a></li>
        </ul>
    </div>

    <script>
        const userIcon = document.getElementById('userIcon');
        const dropdown = document.querySelector('.dropdown-content');

        userIcon.addEventListener('click', function (event) {
            event.stopPropagation(); // Ngăn chặn sự kiện click lan ra ngoài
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


<form method="GET" action="" autocomplete="off">
    <div class="filter-wrapper">
        <div class="filter-comboboxes">
            <input type="text" name="order_id" placeholder="Mã đơn (ID)"
                value="<?php echo htmlspecialchars($order_id); ?>">
            <select name="status">
                <option value="">Tất cả</option>
                <option value="Chờ xác nhận" <?php if ($status == 'Chờ xác nhận')
                    echo 'selected'; ?>>Chờ xác nhận
                </option>
                <option value="Đang đóng gói" <?php if ($status == 'Đang đóng gói')
                    echo 'selected'; ?>>Đang đóng gói
                </option>
                <option value="Thành công" <?php if ($status == 'Thành công')
                    echo 'selected'; ?>>Thành công</option>
            </select>
            <input type="text" name="customer_name" placeholder="Khách hàng"
                value="<?php echo htmlspecialchars($customer_name); ?>">
            <input type="text" name="product_name" placeholder="Tên sản phẩm"
                value="<?php echo htmlspecialchars($product_name); ?>">
        </div>
    </div>
    <div class="button-group">
        <button class="btn" type="submit">Lọc</button>
        <button class="btn" type="button" onclick="resetPage()">Làm mới</button>
    </div>
</form>
<script>
    function resetPage() {
        window.location.href = window.location.pathname;
    }
    function exportFile() {
        let currentUrl = new URL(window.location.href);
        currentUrl.searchParams.set('export', 'csv');
        window.location.href = currentUrl.toString();
    }
</script>

<div class="product_table">
    <table class="donhang">
        <tr>
            <th>Mã đơn</th>
            <th>Khách hàng</th>
            <th>Sản phẩm</th>
            <th>Số lượng</th>
            <th>Giá trị</th>
            <th>Trạng thái</th>
            <th>Đơn vị vận chuyển</th>
        </tr>
        <?php if (!empty($orders)) {
            foreach ($orders as $order) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($order["maDH"]); ?></td>
                    <td>
                        <?php echo htmlspecialchars($order["soDienThoai"]); ?><br>
                        <?php echo htmlspecialchars($order["tenKH"]); ?><br>
                        <?php echo htmlspecialchars($order["diaChi"]); ?>
                    </td>
                    <td>
                        <?php
                        foreach ($details as $detail) {
                            if ($detail['maDH'] == $order['maDH']) {
                                echo htmlspecialchars($detail['tenSP']) . "<br>";
                            }
                        }
                        ?>
                    </td>
                    <td>
                        <?php
                        foreach ($details as $detail) {
                            if ($detail['maDH'] == $order['maDH']) {
                                echo htmlspecialchars($detail['soLuong']) . "<br>";
                            }
                        }
                        ?>
                    </td>
                    <td>
                        <?php
                        foreach ($details as $detail) {
                            if ($detail['maDH'] == $order['maDH']) {
                                echo number_format($detail['soLuong'] * $detail['giaBan'], 0, ',', '.') . " đ<br>";
                            }
                        }
                        ?>
                    </td>
                    <td>
                        <select class="status-select" data-order-id="<?php echo htmlspecialchars($order["maDH"]); ?>">
                            <option value="Chờ xác nhận" <?php if ($order["tinhTrang"] == 'Chờ xác nhận')
                                echo 'selected'; ?>>Chờ
                                xác nhận</option>
                            <option value="Đang đóng gói" <?php if ($order["tinhTrang"] == 'Đang đóng gói')
                                echo 'selected'; ?>>
                                Đang đóng gói</option>
                            <option value="Thành công" <?php if ($order["tinhTrang"] == 'Thành công')
                                echo 'selected'; ?>>Thành
                                công</option>
                        </select>
                    </td>
                    <td><?php echo htmlspecialchars($order["donVi"]); ?></td>
                </tr>
            <?php }
        } else { ?>
            <tr>
                <td colspan="8">Không có đơn hàng nào phù hợp.</td>
            </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>

<script>
    document.querySelectorAll('.status-select').forEach(select => {
    select.addEventListener('change', function () {
        const orderId = this.dataset.orderId; // Lấy mã đơn hàng
        const newStatus = this.value; // Lấy trạng thái mới

        // Gửi yêu cầu cập nhật đến server
        fetch('update_status.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                order_id: orderId,
                status: newStatus,
            }),
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(`Cập nhật tình trạng đơn hàng ${orderId} thành công: ${newStatus}`);
            } else {
                alert('Cập nhật thất bại: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Lỗi:', error);
            alert('Đã xảy ra lỗi khi cập nhật.');
        });
    });
});

</script>