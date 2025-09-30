<?php
// Khởi tạo phiên làm việc

// Kết nối cơ sở dữ liệu
require_once "config.php";
require_once "session.php";


// Xử lý hủy đơn hàng
if (isset($_POST['cancel_order']) && isset($_POST['maDH'])) {
    $maDH = $_POST['maDH'];
    
    // Kiểm tra nếu đơn hàng có tình trạng là "Chờ xác nhận"
    $sqlCheck = "SELECT tinhtrang FROM dondathang WHERE maDH = ? AND tinhtrang = 'Chờ xác nhận'";
    if ($stmtCheck = $conn->prepare($sqlCheck)) {
        $stmtCheck->bind_param("s", $maDH);
        $stmtCheck->execute();
        $resultCheck = $stmtCheck->get_result();

        if ($resultCheck && $resultCheck->num_rows > 0) {
            // Cập nhật tình trạng đơn hàng thành "Hủy đơn"
            $sqlCancel = "UPDATE dondathang SET tinhtrang = 'Hủy đơn' WHERE maDH = ?";
            if ($stmtCancel = $conn->prepare($sqlCancel)) {
                $stmtCancel->bind_param("s", $maDH);
                $stmtCancel->execute();
                $stmtCancel->close();
            }

            // Thông báo hủy đơn thành công
            echo "<script>alert('Đơn hàng đã được hủy thành công!'); window.location.reload();</script>";
        } else {
            echo "<script>alert('Không thể hủy đơn hàng này!');</script>";
        }

        $stmtCheck->close();
    }
}


// Kiểm tra xem người dùng đã đăng nhập chưa
if (!isset($_SESSION['user']) || empty($_SESSION['user'])) {
    // Chuyển hướng đến trang đăng nhập nếu chưa đăng nhập
    header("Location: dangnhap.php");
    exit;
}


// Lấy mã khách hàng từ session
$maKH = $_SESSION['user'];

// Tiêu đề HTTP UTF-8
header('Content-Type: text/html; charset=utf-8');

// Xử lý các biến action, tìm kiếm và tình trạng đơn hàng
$action = isset($_GET['action']) ? $_GET['action'] : 'orders';
$search = isset($_GET['search']) ? $_GET['search'] : '';
$tinhtrang = isset($_GET['tinhtrang']) ? $_GET['tinhtrang'] : '';

// Khởi tạo danh sách đơn hàng
$orders = [];

// Lấy danh sách đơn hàng của khách hàng
if ($action === 'orders') {
    $sql = "
        SELECT 
            dh.maDH, dh.ngayLap, dh.tinhtrang, 
            ctd.maSP, sp.tenSP, sp.hinhAnh, sp.giaBan, ctd.soLuong 
        FROM dondathang dh
        JOIN chitietdondat ctd ON dh.maDH = ctd.maDH
        JOIN sanpham sp ON ctd.maSP = sp.maSP
        WHERE dh.maKH = ?
    ";

    // Thêm điều kiện tìm kiếm nếu có
   if (!empty($search)) {
    $sql .= " AND (dh.maDH LIKE ? OR sp.tenSP LIKE ?)";
}

    // Thêm điều kiện lọc theo tình trạng đơn hàng nếu có
    if (!empty($tinhtrang)) {
        $sql .= " AND dh.tinhtrang = ?";
    }

    $sql .= " ORDER BY dh.ngayLap DESC";
    if ($stmt = $conn->prepare($sql)) {
        // Xử lý tham số
        if (!empty($search) && !empty($tinhtrang)) {
            $searchParam = "%" . $search . "%";
            $stmt->bind_param("ssss", $maKH, $searchParam, $searchParam, $tinhtrang);
        } elseif (!empty($search)) {
            $searchParam = "%" . $search . "%";
            $stmt->bind_param("sss", $maKH, $searchParam, $searchParam);
        } elseif (!empty($tinhtrang)) {
            $stmt->bind_param("ss", $maKH, $tinhtrang);
        } else {
            $stmt->bind_param("s", $maKH);
        }

        $stmt->execute();
        $result = $stmt->get_result();

         // Kiểm tra và lưu dữ liệu vào danh sách đơn hàng
         if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $orders[$row['maDH']]['details'][] = $row;
                $orders[$row['maDH']]['ngayLap'] = $row['ngayLap'];
                $orders[$row['maDH']]['tinhtrang'] = $row['tinhtrang'];
            }
        }
        $stmt->close();
    }
} else {
    die("Action không hợp lệ.");
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý đơn hàng</title>
    <style>
        /* CSS thiết kế */
    
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Arial', sans-serif;
}

body {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
    background-color: #f4f6f9;
    color: #333;
}

.container {
    display: flex;
    flex-direction: column;
    width: 100%;
}

/* Thiết kế menu icon */
.user-menu {
    position: relative;
    display: inline-block;
}

.menu-icon {
    width: 50px; /* Kích thước ảnh phù hợp */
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
    display: none; /* Ẩn mặc định */
    position: absolute;
    top: 60px;
    right: 0; /* Canh chỉnh sang phải */
    background-color: #fff;
    min-width: 160px;
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    border-radius: 8px;
    z-index: 1;
}

.dropdown-content a {
    text-decoration: none;
    background-color: rgb(52, 183, 219);
    display: block;
    color: #333;
    padding: 10px 15px;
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

/* Thanh điều hướng trạng thái đơn hàng */
.status-nav {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: linear-gradient(90deg, #cdffd8, #94b9ff);
    padding: 10px 20px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

.status-nav .logo {
    margin-right: 20px;
    margin-left: 0; /* Đảm bảo logo sát mép trái */
}

.status-nav .logo img {
    max-width: 120px;
    height: auto;
}

.status-nav a {
    text-decoration: none;
    color: #ecf0f1;
    font-size: 16px;
    padding: 10px 20px;
    margin: 0 10px;
    border-radius: 4px;
    transition: background-color 0.3s, color 0.3s;
}

.status-nav a:hover,
.status-nav a.active {
    background-color:none;
    color: #fff;
}

.nav-buttons {
    margin-left: auto;
    display: flex;
    align-items: center;
    gap: 30px; /* Tăng khoảng cách giữa các nút */
    transform: translateX(-45px); /* Xê dịch toàn bộ cụm nút sang trái */
}

.nav-buttons .btn-nav img {
    width: 50px; /* Tăng kích thước */
    height: 50px; /* Tăng kích thước */
    cursor: pointer;
    border-radius: 50%;
    transition: transform 0.3s ease, opacity 0.3s ease;
}

.nav-buttons .btn-nav img:hover {
    transform: scale(1.2);
    opacity: 0.9;
}

.extra-buttons {
    margin-left: 20px;
    display: flex;
    gap: 10px;
}

.extra-buttons a {
    text-decoration: none;
    color: #ffffff;
    background-color: #3498db;
    padding: 10px 15px;
    border-radius: 4px;
    font-size: 14px;
    font-weight: bold;
    transition: background-color 0.3s;
}

.extra-buttons a:hover {
    background-color: #2980b9;
}

/* Thanh tìm kiếm */
.search-bar {
    display: flex;
    justify-content: center;
    margin: 15px 0;
    padding: 15px;
}

.search-bar input {
    flex: 1;
    padding: 12px;
    font-size: 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
    outline: none;
    margin-right: 10px;
}

.search-bar input:focus {
    border-color: rgb(52, 110, 219);
}

.search-bar button {
    padding: 12px 20px;
    background-color: rgb(52, 202, 219);
    color: #fff;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: background-color 0.3s;
}

.search-bar button:hover {
    background-color: rgb(65, 41, 185);
}

/* Các đơn hàng */
.orders {
    
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
    margin-top: 20px;
    padding: 0 20px;
}
.order-item {
    background-color: #f9f9f9;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 12px;
    margin-bottom: 16px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    transition: transform 0.2s ease-in-out;
    max-width: 600px; /* Giới hạn bề ngang */
    margin-left: auto; /* Căn giữa */
    margin-right: auto;
    
   
}

.order-item:hover {
    transform: scale(1.02);
}



.order-summary {
    display: flex;
    flex-direction: column;
    gap: 6px;
    align-items: center; /* Căn giữa các phần tử con theo chiều ngang */
    text-align: center; /* Căn giữa văn bản */
}

.order-summary h3 {
    margin: 0;
    font-size: 1.2rem;
    font-weight: bold;
    color: #333;
}

.order-summary p {
    margin: 0;
    font-size: 0.9rem;
    color: #555;
}

/* Nút toggle */
.btn-toggle {
    display: inline-block;
    padding: 8px 16px;
    font-size: 0.9rem;
    font-weight: bold;
    color: #fff;
    background-color: #3498db;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
    text-align: center;
}

.btn-toggle:hover {
    background-color: #2980b9;
}

/* Nút hủy đơn */
.btn-toggle[style*="background-color: #e74c3c;"] {
    background-color: #e74c3c;
}

.btn-toggle[style*="background-color: #e74c3c;"]:hover {
    background-color: #c0392b;
}

.order-details {
    display: none;
    padding: 20px;
    background-color: #f9f9f9;
    border-top: 1px solid #ddd;
}

.order-table {
    width: 100%;
    border-collapse: collapse;
}

.order-table th, .order-table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

.order-table th {
    background-color: #f2f2f2;
    font-weight: bold;
}

.product-image-small {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 8px;
    margin-right: 10px;
}

.order-details .btn-toggle {
    background-color: #2ecc71;
    padding: 8px 15px;
    text-decoration: none;
    color: white;
    border-radius: 4px;
    display: inline-block;
    transition: background-color 0.3s;
}

.order-details .btn-toggle:hover {
    background-color: #27ae60;
}       

/* Responsive design */
@media (max-width: 768px) {
    .orders {
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    }
}

@media (max-width: 480px) {
    .orders {
        grid-template-columns: 1fr;
    }

    .status-nav {
        flex-direction: column;
        text-align: center;
    }

    .status-nav a {
        margin: 5px 0;
    }
}

    </style>
</head>
<body>
<div class="container">
    <!-- Thanh điều hướng trạng thái đơn hàng với logo -->
    <div class="status-nav">
            <div class="logo">
            <img src="./logo.png" alt="POCO Logo">
            </div>
            <a href="?tinhtrang=Chờ xác nhận">Chờ xác nhận</a>
            <a href="?tinhtrang=Đang đóng gói">Đang đóng gói</a>
            <a href="?tinhtrang=Chờ xử lý">Chờ xử lý</a>
            <a href="?tinhtrang=Vận chuyển">Vận chuyển</a>
            <a href="?tinhtrang=Thành công">Thành công</a>
            <a href="?tinhtrang=Hủy đơn">Hủy đơn</a>
            <div class="nav-buttons">
                <a href="trangchu.php" class="btn-nav">
                <img src="./trove.png" alt="Trở về">
                </a>
                <a href="javascript:history.back()" class="btn-nav">
                <img src="./quaylai.png" alt="Quay lại">
                </a>
            </div>
            <div class="user-menu">
    <img src="user.png" alt="User Menu" class="menu-icon">
    <div class="dropdown-content">
        <a href="dondathang.php">Đơn hàng</a>
        <a href="thongtinkh.php?maKH=<?php echo htmlspecialchars($maKH); ?>">Khách hàng</a>
        <a href="xulydangxuat.php">Đăng xuất</a>
    </div>
</div>
        </div>
        <script>
    document.querySelector('.menu-icon').addEventListener('click', function () {
        const dropdown = document.querySelector('.dropdown-content');
        dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
    });

    // Đóng menu khi click bên ngoài
    document.addEventListener('click', function (e) {
        const dropdown = document.querySelector('.dropdown-content');
        const menuIcon = document.querySelector('.menu-icon');
        if (!menuIcon.contains(e.target)) {
            dropdown.style.display = 'none';
        }
    });
</script>

    <div class="search-bar">
        <form method="get" action="">
            <input type="text" name="search"  value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">Tìm kiếm</button>
        </form>
    </div>

    <div class="orders">
    <?php if (!empty($orders)): ?>
        <?php foreach ($orders as $maDH => $order): ?>
            <div class="order-item">
                <div class="order-summary">
                    <h3>Đơn hàng #<?php echo htmlspecialchars($maDH); ?></h3>
                    <p>Ngày đặt: <?php echo date("H:i d/m/Y", strtotime($order['ngayLap'])); ?></p>
                    <p>Trạng thái: <?php echo htmlspecialchars($order['tinhtrang']); ?></p>
                    <button class="btn-toggle" onclick="toggleDetails('<?php echo $maDH; ?>')">Xem chi tiết</button>
                    <?php if ($order['tinhtrang'] === 'Chờ xác nhận'): ?>
                        <form method="post" action="">
                            <input type="hidden" name="maDH" value="<?php echo htmlspecialchars($maDH); ?>">
                            <button type="submit" name="cancel_order" class="btn-toggle" style="background-color: #e74c3c; border: none;">Hủy đơn</button>
                        </form>
                    <?php endif; ?>
                </div>
                <div id="details-<?php echo $maDH; ?>" class="order-details">
                    <table class="order-table">
                        <thead>
                            <tr>
                                <th>Sản phẩm</th>
                                <th>Mã sản phẩm</th>
                                <th>Số lượng</th>
                                <th>Giá bán</th>
                                <th>Thành tiền</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($order['details'] as $detail): ?>
                                <tr>
                                    <td>
                                        <img src="./sanpham/<?php echo htmlspecialchars($detail['hinhAnh']); ?>" alt="<?php echo htmlspecialchars($detail['tenSP']); ?>" class="product-image-small">
                                        <strong><?php echo htmlspecialchars($detail['tenSP']); ?></strong>
                                    </td>
                                    <td><?php echo htmlspecialchars($detail['maSP']); ?></td>
                                    <td><?php echo htmlspecialchars($detail['soLuong']); ?></td>
                                    <td><?php echo number_format($detail['giaBan'], 0, ',', '.'); ?>đ</td>
                                    <td><?php echo number_format($detail['soLuong'] * $detail['giaBan'], 0, ',', '.'); ?>đ</td>
                                    <td><a href="chitiet.php?maSP=<?php echo urlencode($detail['maSP']); ?>" class="btn-toggle">Mua lại</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>Không có đơn hàng nào phù hợp.</p>
    <?php endif; ?>
</div>

<script>
    function toggleDetails(maDH) {
        const details = document.getElementById('details-' + maDH);
        if (details.style.display === 'block') {
            details.style.display = 'none';
        } else {
            details.style.display = 'block';
        }
    }
</script>

</body>
</html>

