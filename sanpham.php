<?php
    require_once "config.php";
    require_once "session.php";

    $product_code = isset($_GET['product_code']) ? $_GET['product_code'] : '';
    $product_name = isset($_GET['product_name']) ? $_GET['product_name'] : '';
    $category = isset($_GET['category']) ? $_GET['category'] : '';
    $stock_status = isset($_GET['stock_status']) ? $_GET['stock_status'] : '';

    $sql = "SELECT * FROM sanpham WHERE 1=1";
    
    if (!empty($product_code)) {
        $sql .= " AND maSP LIKE '%$product_code%'";
    }
    if (!empty($product_name)) {
        $sql .= " AND tenSP LIKE '%$product_name%'";
    }
    if (!empty($category)) {
        $sql .= " AND maLoai = '$category'";
    }
    if (!empty($stock_status)) {
        $sql .= " AND soLuongTonKho " . ($stock_status == '1' ? ">" : "=") . " 0";
    }
    $sql .= " ORDER BY maSP ASC";

    $result = $conn->query($sql);
    $list_sanpham = [];

    if ($result) {
        $list_sanpham = $result->fetch_all(MYSQLI_ASSOC);
        
        $product_code = '';
        $product_name = '';
        $category = '';
        $stock_status = '';
    }
    $tenNV = '';
    if (isset($_SESSION['user'])) {
        $soDienThoai = $_SESSION['user'];
        $sqlUser = "SELECT tenNV FROM nhanvien  WHERE maNV = ?";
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
    <div>
    <div class="header">
    <img style="width: 100px" src="logo.png">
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
                <li><a href="" class="active">Sản phẩm</a></li>
                <li><a href="">Khách hàng</a></li>
                <li><a href="donhang.php">Đơn hàng</a></li>
                <li><a href="">Báo cáo doanh thu</a></li>
            </ul>
        </div>
        <form method="GET" action=""autocomplete="off">
            <div class="filter-wrapper">
                <div class="filter-comboboxes">
                    <input type="text" name="product_code" id="product_code" placeholder="Mã sản phẩm" value="<?php echo $product_code; ?>">
                    <input type="text" name="product_name" id="product_name" placeholder="Tên sản phẩm" value="<?php echo $product_name; ?>">
                    <select name="category" id="category">
                        <option value="">Danh mục sản phẩm</option>
                        <option value="LS0001" <?php if ($category == '1') echo 'selected'; ?>>Đồ ăn</option>
                        <option value="LS0002" <?php if ($category == '2') echo 'selected'; ?>>Đồ uống</option>
                        <option value="LS0003" <?php if ($category == '3') echo 'selected'; ?>>Tiện ích gia đình</option>
                        <option value="LS0004" <?php if ($category == '4') echo 'selected'; ?>>Hàng gia dụng</option>
                        <option value="LS0005" <?php if ($category == '5') echo 'selected'; ?>>Văn phòng phẩm</option>
                        <option value="LS0006" <?php if ($category == '6') echo 'selected'; ?>>Đồ chơi</option>
                        <option value="LS0007" <?php if ($category == '7') echo 'selected'; ?>>Sản phẩm làm đẹp</option>
                        <option value="LS0008" <?php if ($category == '8') echo 'selected'; ?>>Thực phẩm đóng hộp</option>
                    </select>
                    <select name="stock_status" id="stock_status">
                        <option value="">Chọn trạng thái kho</option>
                        <option value="1" <?php if ($stock_status == '1') echo 'selected'; ?>>Còn hàng</option>
                        <option value="2" <?php if ($stock_status == '2') echo 'selected'; ?>>Hết hàng</option>
                    </select>
                </div>
                <div class="button-group">
                    <a href="themsanpham.php"><button class="btn" type="button">Thêm sản phẩm</button></a>
                    <button class="btn" type="submit">Lọc</button>
                    <button class="btn" type="button" onclick="resetPage()">Làm mới</button>
                </div>
            </div>
        </form>
        <script>
    function resetPage() {
        window.location.href = window.location.pathname;
    }

</script>

    <div class="product-table">
    <table class="sanpham">
        <tr>
            <th>Mã sản phẩm</th>    
            <th>Tên sản phẩm</th>
            <th>Giá nhập</th>
            <th>Giá bán</th>
            <th>Loại sản phẩm</th>
            <th>Số lượng tồn kho</th>
            <th>Ngày nhập</th>
            <th>Đơn vị</th>
            <th>Hình ảnh</th>
            <th>Hành động</th> 
        </tr>
        <?php
        if (!empty($list_sanpham)) {
            foreach ($list_sanpham as $sanpham) {
        ?>
            <tr>
                <td><?php echo $sanpham["maSP"]; ?></td>
                <td><?php echo $sanpham["tenSP"]; ?></td>
                <td><?php echo $sanpham["giaNhap"]; ?></td>
                <td><?php echo $sanpham["giaBan"]; ?></td>
                <td><?php echo $sanpham["maLoai"]; ?></td>
                <td><?php echo $sanpham["soLuongTonKho"]; ?></td>
                <td><?php echo $sanpham["ngayNhap"]; ?></td>
                <td><?php echo $sanpham["donVi"]; ?></td>
                <td>
                    <img src="./sanpham/<?php echo $sanpham['hinhanh']; ?>" 
                         alt="<?php echo $sanpham['tenSP']; ?>" 
                         style="width: 100px; height: 100px;">
                </td>
                <td>
                    <a href="capnhatsanpham.php?maSP=<?php echo $sanpham['maSP']; ?>" title="Chỉnh sửa">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </a>
                </td>
            </tr>
        <?php
            }
        } else {
            echo "<tr><td colspan='10'>Không có sản phẩm nào phù hợp.</td></tr>";
        }
        ?>
    </table>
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
