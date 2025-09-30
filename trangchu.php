<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>POCO</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .user-info {
            display: flex;
            align-items: center;
        }
        .user-name {
            margin-left: 5px;
            color: #333;
            font-weight: bold;
        }
        .products .item img {
            width: 100%; 
            height: 200px; 
            object-fit: cover; 
        }
        .products .item {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 300px; /* Tổng chiều cao của mỗi phần tử */
        }

        .product-name, .product-price {
            margin-top: 10px;
            text-align: center;
        }
        .no-products {
            text-align: center;
            color: #555;
        }
    </style>
</head>
<body>
    <?php
        require_once "config.php";
        require_once "session.php";

        $search = htmlspecialchars($_GET['search'] ?? '');
        $category = htmlspecialchars($_GET['category'] ?? '');

        $sql = "SELECT * FROM sanpham WHERE 1";
        if (!empty($search)) {
            $sql .= " AND tenSP LIKE ?";
        }
        if (!empty($category)) {
            $sql .= " AND maLoai = ?";
        }
        
        if (empty($search) && empty($category)) {
            $sql .= " LIMIT 15";
        }

        $stmt = $conn->prepare($sql);
        if (!empty($search) && !empty($category)) {
            $searchParam = "%$search%";
            $stmt->bind_param("ss", $searchParam, $category);
        } elseif (!empty($search)) {
            $searchParam = "%$search%";
            $stmt->bind_param("s", $searchParam);
        } elseif (!empty($category)) {
            $stmt->bind_param("s", $category);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $list_sanpham = $result->fetch_all(MYSQLI_ASSOC);

        $tenKH = '';
        if (isset($_SESSION['user'])) {
            $maKH = $_SESSION['user'];
            $sqlUser = "SELECT tenKH FROM khachhang WHERE maKH = ?";
            $stmt = $conn->prepare($sqlUser);
            $stmt->bind_param("s", $maKH);
            $stmt->execute();
            $stmt->bind_result($tenKH);
            $stmt->fetch();
            $stmt->close();
        }

    ?>


    <div>
        <div class="header">
            <img style="width: 100px" src="logo.png" alt="Logo">
            
            <form method="GET" action="" autocomplete="off">
                <input type="text" name="search" placeholder="Bạn tìm kiếm gì hôm nay?" value="<?php echo $search; ?>">
                <button type="submit">Tìm Kiếm</button>
            </form>
            
            <ul>
                <li><a href="trangchu.php"><i class="fa-solid fa-house"></i></a></li>
                <li>
                    <?php if (!empty($tenKH)): ?>
                        <div class="user-info">
                            <a href="dondathang.php"><i class="fa-solid fa-user"></i></a>
                            <span class="user-name"><?php echo htmlspecialchars($tenKH); ?></span>
                        </div>
                    <?php else: ?>
                        <a href="dangnhap.php"><i class="fa-solid fa-user"></i></a>
                    <?php endif; ?>
                </li>
                <li><a href="giohang.php"><i class="fa-solid fa-cart-shopping"></i></a></li>
            </ul>            
        </div>

        <div class="menu">
            <div>
                <a href="trangchu.php?category=LS0001"><i class="fa-solid fa-utensils"></i></a>
                <p>Đồ ăn</p>
            </div>
            <div>
                <a href="trangchu.php?category=LS0002"><i class="fa-solid fa-glass-cheers"></i></a>
                <p>Đồ uống</p>
            </div>
            <div>
                <a href="trangchu.php?category=LS0003"><i class="fa-solid fa-couch"></i></a>
                <p>Tiện ích gia đình</p>
            </div>
            <div>
                <a href="trangchu.php?category=LS0004"><i class="fa-solid fa-box"></i></a>
                <p>Hàng gia dụng</p>
            </div>
            <div>
                <a href="trangchu.php?category=LS0005"><i class="fa-solid fa-pencil"></i></a>
                <p>Văn phòng phẩm</p>
            </div>
            <div>
                <a href="trangchu.php?category=LS0006"><i class="fa-solid fa-gamepad"></i></a>
                <p>Đồ chơi</p>
            </div>
            <div>
                <a href="trangchu.php?category=LS0007"><i class="fa-solid fa-spray-can-sparkles"></i></a>
                <p>Sản phẩm làm đẹp</p>
            </div>
            <div>
                <a href="trangchu.php?category=LS0008"><i class="fa-solid fa-bread-slice"></i></a>
                <p>Thực phẩm đóng hộp</p>
            </div>
        </div>

        <div class="products grid-container">
            <?php
                if (!empty($list_sanpham)) {
                    foreach ($list_sanpham as $row) {
            ?>
                <a href="chitiet.php?maSP=<?php echo urlencode($row['maSP']); ?>" class="item">
                    <img src="./sanpham/<?php echo $row['hinhanh']; ?>" alt="<?php echo $row['tenSP']; ?>">
                    <div class="product-name"><?php echo $row["tenSP"]; ?></div>
                    <div class="product-price"><?php echo number_format($row["giaBan"]) . " VND"; ?></div>
                </a>
            <?php
                    }
                }
            ?>
        </div>
        
        <?php
            if (empty($list_sanpham)) {
                echo '<div class="no-products"><p>Không tìm thấy sản phẩm nào.</p></div>';
            }
        ?>
    
    </div>
</body>
</html>