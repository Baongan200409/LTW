<?php
session_start();
require_once "config.php";
include 'session.php';
$maKH = $maKH = $_SESSION['user'];
// Lấy thông tin địa chỉ từ session
$address = $_SESSION['selected_address'] ?? null;

// Lưu thông tin sản phẩm vào session khi nhận từ giohang.php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['products'])) {
        $_SESSION['selected_products'] = json_decode($_POST['products'], true);
        $_SESSION['subtotal'] = (double)str_replace('.', '', $_POST['total']);
        $_SESSION['totalQuantity'] = $_POST['totalQuantity'];
    }
}

$shippingFee=0;

// Lấy thông tin mã giảm giá (nếu có)
$selectedDiscount = null;
$discountAmount = 0;
$totalPayment = $_SESSION['subtotal'] - $discountAmount + $shippingFee;
// Lấy thông tin địa chỉ giao hàng mặc định dựa trên maKH
if (!$address) {
    $query = "SELECT * FROM diachigiaohang WHERE maKH = ? AND diaChiMacDinh = 1";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $maKH);
    $stmt->execute();
    $result = $stmt->get_result();
    $address = $result->fetch_assoc();
    $stmt->close();

    // Nếu không có địa chỉ mặc định, lấy địa chỉ đầu tiên và set làm địa chỉ mặc định
    if (!$address) {
        $queryFirstAddress = "SELECT * FROM diachigiaohang WHERE maKH = ? LIMIT 1"; // Lấy địa chỉ đầu tiên
        $stmtFirst = $conn->prepare($queryFirstAddress);
        $stmtFirst->bind_param("s", $maKH);
        $stmtFirst->execute();
        $resultFirst = $stmtFirst->get_result();
        $firstAddress = $resultFirst->fetch_assoc();
        
        if ($firstAddress) {
            // Cập nhật địa chỉ đầu tiên thành mặc định
            $updateDefaultQuery = "UPDATE diachigiaohang SET diaChiMacDinh = 1 WHERE maDiaChi = ?";
            $stmtUpdate = $conn->prepare($updateDefaultQuery);
            $stmtUpdate->bind_param("s", $firstAddress['maDiaChi']);
            $stmtUpdate->execute();
            $stmtUpdate->close();

            // Cập nhật thông tin địa chỉ mặc định vào biến $address
            $address = $firstAddress;
        }
        $stmtFirst->close();
    }

    // Lưu địa chỉ mặc định vào session nếu có
    if ($address) {
        $_SESSION['selected_address'] = $address;
    }
}

$hoTen = $address['hoTen'] ?? '';
$soDienThoai = $address['soDienThoai'] ?? '';
$diaChi = isset($address) 
    ? $address['diaChi'] . ', ' . $address['phuong'] . ', ' . $address['huyen'] . ', ' . $address['tinh']
    : '';
$tinh = isset($address['tinh']) ? htmlspecialchars($address['tinh']) : '';
?>

<!DOCTYPE html>
<html lang="vn">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>POCO Đặt hàng</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script>
        <link rel="stylesheet" href="stylethanhtoan.css">
        <link rel="stylesheet" href="stylethieuungroi.css">
        <style>
            /* CSS cho popup */
            #cartDetailsModal {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.7);
                justify-content: center;
                align-items: center;
            }
            .cart-modal-content {
                background: white;
                padding: 20px;
                width: 80%;
                border-radius: 8px;
                max-height: 80vh; /* Giới hạn chiều cao của popup */
                display: flex;
                flex-direction: column;
            }
            .cart-modal-content table {
                width: 100%;
                border-collapse: collapse;
            }
            .cart-modal-content table th, .cart-modal-content table td {
                padding: 10px;
                text-align: left;
                border: 1px solid #ccc;
            }
            .cart-modal-content .table-container {
                max-height: 60vh; /* Giới hạn chiều cao của danh sách sản phẩm */
                overflow-y: auto; /* Cho phép cuộn dọc nếu danh sách quá dài */
                margin-bottom: 20px;
            }
            .table-container table td:nth-child(4), /* Cột Số lượng */
            .table-container table td:nth-child(1) /* Cột Hình */ {
                text-align: center;
            }
            #okBtn {
                background-color: #28a745;
                color: white;
                padding: 10px;
                border: none;
                cursor: pointer;
                margin-top: 20px;
                display: block;
                width: 100px;
                margin-left: auto;
                margin-right: auto;
            }
            body {
                font-family: Arial, sans-serif;
                margin: 0;
                padding: 0;
                background-color: #f7f9fc;
                color: #333;
                min-height: 100vh;
            }
            table td{
                text-align:right; 
                height: 50px;
            }
            table th{
                text-align:left; 
                height: 50px;
            }
            .container {
                display: flex;
                flex-wrap: wrap;
                /* Cho phép các phần tử con xuống dòng nếu không đủ không gian */
                justify-content: space-between;
                background: #fff;
                border-radius: 10px;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                max-width: 100%;
                margin: 0px auto;
                box-sizing: border-box;
            }
            .header {
                width: 100%;
                height: 120px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin: 0;
                padding: 10px 20px;
                background-color: #fff;
                box-sizing: border-box;
            }
            .header-left {
                display: flex;
                align-items: center;
            }
            .header-text {
                font-size: 3.2em;
                font-weight: bold;
                margin-left: 10px;
            }
            .header-text span {
                font-family: Arial, sans-serif;
                color: #333;
            }
            .header ul {
                list-style: none;
                display: flex;
                gap: 30px;
                margin: 0;
                padding: 0;
            }
            .header ul li a {
                color: #333;
                font-size: 3em;
                text-decoration: none;
            }
            .header ul li a:hover {
                color:rgb(255, 255, 255);
            }
            .form-row {
                flex: 1 1 calc(33.33% - 20px);
                /* Các form-row chiếm 1/3 chiều rộng của container */
                min-width: 300px;
                /* Giới hạn độ rộng tối thiểu */
                padding: 15px;
                font-size: 23px;
                font-family: Arial, sans-serif;
                border-radius: 8px;
                background-color: #f7f9fc;
                /* Màu nền của khung */
                box-sizing: border-box;
                margin: 40px 40px 40px 40px;
                /* Thêm khoảng cách giữa các khung */
                /* Gradient border */
                border: 4px solid transparent;
                /* Đường viền trong suốt để áp dụng gradient */
                background-image: linear-gradient(white, white),
                    linear-gradient(#cafbda, #95bbfe);
                background-origin: border-box;
                background-clip: padding-box, border-box;
            }
            select,
            input {
                width: 100%;
                padding: 10px;
                border-radius: 5px;
                border: 1px solid #ddd;

            }
            input[type="radio"] {
                margin: 0;
                /* Đặt lại margin để tránh ảnh hưởng của kiểu mặc định */
                vertical-align: middle;
                width: 22px;
                /* Đảm bảo kích thước nút radio phù hợp */
                height: 22px;
            }
            label {
                display: inline-flex;
                /* Sử dụng inline-flex để dễ căn chỉnh */
                align-items: center;
                /* Đảm bảo căn giữa nội dung */
                gap: 15px;
                /* Thêm khoảng cách giữa radio và chữ */
                line-height: 1.2;
                /* Đặt chiều cao dòng để đồng nhất */
                font-size: 23px;
                font-family: Arial, sans-serif;
            }
            #discount_code, #delivery {
                width: 500px; /* Đặt chiều rộng nhỏ hơn */
                padding: 5px;
                margin: 5px 0;
                font-size: 23px;
                font-family: Arial, sans-serif;
            }
            #discount_value_display {
                font-weight: bold;
                color: green;
                margin: 0; /* Loại bỏ khoảng cách mặc định */
                white-space: nowrap; /* Tránh xuống dòng */
            }
            .order-summary p {
                display: flex;
                justify-content: space-between;
            }
            .order-summary .total {
                font-weight: bold;
                font-size: 1.1em;
                color: #e53935;
            }
            button {
                width: 100%;
                padding: 10px;
                background-color: #FFC0CB;
                color: #333;
                border: none;
                border-radius: 5px;
                cursor: pointer;
                font-weight: bold;
            }
            button:hover {
                background-color:rgb(0, 255, 98);
                color:rgb(255, 255, 255);
            }
            #viewCartBtn:hover {
                background-color:rgb(0, 255, 98);
                color:rgb(255, 255, 255);
            }
            a {
                color:rgb(0, 89, 255);
                text-decoration: none;
            }
            a:hover {
                text-decoration: underline;
            }
            /* Căn chỉnh các phần tử trong container */
            .left-column {
                flex: 1 1 47%;
                /* Cột trái chiếm 55% chiều rộng */
                margin-left: 30px;
            }
            .right-column {
                flex: 1 1 43%;
                /* Cột phải chiếm 35% chiều rộng */
                margin-right: 30px;
            }
        </style>
    </head>
<body>
    <?php
        // Truy vấn lấy dữ liệu mã giảm giá
        $sql = "SELECT * FROM magiamgia";
        $result = $conn->query($sql);

        // Tạo một mảng để lưu các mã giảm giá
        $discounts = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $discounts[] = $row;
            }
        }

        $discountAmount = null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $selectedDiscountId = $_POST['discount_code'] ?? '';
            if (!empty($selectedDiscountId)) {
                // Truy vấn để lấy thông tin mã giảm giá
                $stmt = $conn->prepare("SELECT * FROM magiamgia WHERE idMaGG = ?");
                $stmt->bind_param("i", $selectedDiscountId);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result->num_rows > 0) {
                    $selectedDiscount = $result->fetch_assoc();
                    $discountAmount = "-".number_format($selectedDiscount['soTienGiam'])."đ";
                }
                $stmt->close();
            }
        }
    ?>
    <div class="container" id="container">
        <div class="header">
            <div class="header-left">
                <img style="width: 150px" src="./logo.png">
                <img style="width: 30px" src="./duongthang.png">
                <div class="header-text"><span>Đặt hàng</span></div>
            </div>
            <ul>
                <li><a href="trangchu.php"><i class="fa-solid fa-house"></i></a></li>
                <li><a href=""><i class="fa-solid fa-user"></i></a></li>
                <img style="width: 20px" src="./duongthang.png">
                <li><a href="clear_session.php"><i class="fa fa-mail-reply" ></i></a></li>
            </ul>
        </div>

        <div class="left-column">
            <div class="form-row">
                <h2>Hình thức vận chuyển</h2><br>
                <div class="delivery-container">
                    <table style="width: 100%;"> 
                        <tr>
                            <td style="text-align:left;"> 
                                <select id="delivery">
                                    <option>Chọn hình thức vận chuyển </option>
                                    <option>Giao hàng Nhanh </option>
                                    <option>Hỏa tốc </option>
                                </select>
                            </td>
                            <td style="text-align:right;"><b><p id="shipping-fee-display"></p></b></td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="form-row">
                <h2>Hình thức thanh toán</h2> <br>
                <label>
                    <input type="radio" id="cod" name="payment"><i class='fas fa-money-bill' style='font-size:30px'></i>
                      Thanh toán khi nhận hàng
                </label><br> <br>
                <label>
                    <input type="radio" id="payonl" name="payment"><i class='fas fa-landmark' style='font-size:30px'></i>
                      Thanh toán bằng chuyển khoản
                </label>
            </div>
            
            <div class="form-row">
                <h2>Mã giảm giá</h2><br>
                <div class="discount-container">
                    <table style="width: 100%;"> 
                        <tr>
                            <td style="text-align:left;"> 
                                <select id="discount_code" name="discount_code">
                                    <option value="">Chọn mã giảm giá</option>
                                    <?php foreach ($discounts as $discount): ?>
                                        <?php if ($_SESSION['subtotal'] >= $discount['dieuKienDonHangToiThieu']): ?>
                                            <option value="<?= $discount['idMaGG']; ?>">
                                                <?= htmlspecialchars($discount['moTaMaGiamGia']); ?> 
                                            </option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td style="text-align:right;"><p id="discount_value_display"><?= $discountAmount ?? ''; ?></p></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>


        <div class="right-column">
            <div class="form-row">
                <table style="width: 100%;">
                    <tr>
                        <th><h2>Giao đến</h2></th>
                        <?php if ($address): ?>
                            <td style="text-align:right;"><a href="danhsachdiachi.php">Thay đổi</a></td>
                        <?php else: ?>
                            <td style="text-align:right;"><a href="danhsachdiachi.php">Nhập thông tin</a></td>
                        <?php endif; ?>
                    </tr>
                </table>
                <?php if ($address): ?>
                    <p style="margin-top:10px;"><b><?= htmlspecialchars($hoTen); ?></b> | <b><?= htmlspecialchars($soDienThoai); ?></b></p><br>
                    <p><?= htmlspecialchars($diaChi); ?></p>
                <?php else: ?>
                    <p style="margin-top:10px;">Chưa có thông tin giao hàng.</p>
                <?php endif; ?>
            </div>

            <div class="form-row">
            <h2>Đơn hàng</h2>
                <table style="width: 100%;">
                    <tr>
                        <th>Số lượng: <?= htmlspecialchars($_SESSION['totalQuantity']); ?> sản phẩm</th>
                        <td><button id="viewCartBtn" style="font-size: 22px;">Xem thông tin</button></td>
                    </tr>
                    <tr>
                        <th>Tạm tính:</th><br>
                        <td><span><?= number_format($_SESSION['subtotal'], 0, ',', '.'); ?> đ</span></td>
                    </tr>
                    <tr>
                        <th>Phí vận chuyển:</th>
                        <td><span id="order_shippingfee"><?= $shippingFee ?? '0'; ?> đ</span></td>
                    </tr>
                    <tr>
                        <th>Giảm giá:</th>
                        <td><span id="order_discount_value"><?= $discountAmount ?? '0 đ'; ?></span></td>
                    </tr>
                    <tr class="total">
                        <th style="color:#e53935; font-size:26px">Tổng thanh toán:</th>
                        <td style="color:#e53935; font-size:26px"><span><b><?= number_format($totalPayment, 0, ',', '.'); ?> đ</b></span></td>
                    </tr>
                </table>
                <!-- Popup hiển thị thông tin sản phẩm -->
                <div id="cartDetailsModal">
                    <div class="cart-modal-content">
                        <h3>Các sản phẩm đã chọn:</h3><br>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th style="text-align: center;">Hình</th>
                                        <th style="text-align: center;">Tên sản phẩm</th>
                                        <th style="text-align: center;">Giá</th>
                                        <th style="text-align: center;">Số lượng</th>
                                        <th style="text-align: center;">Thành tiền</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($_SESSION['selected_products'] as $product): ?>
                                        <tr>
                                            <td><img src="<?php echo htmlspecialchars($product['image']); ?>" alt="Product Image" width="150" height="100"></td>
                                            <td><?= htmlspecialchars($product['name']); ?></td>
                                            <td><?= number_format($product['price'], 0, ',', '.'); ?> đ</td>
                                            <td><?= $product['quantity']; ?></td>
                                            <td><?= number_format($product['totalPrice'], 0, ',', '.'); ?> đ</td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <button id="okBtn">OK</button>
                    </div>
                </div>
            </div>
        </div>
        <button id="submitOrder" style="font-size: 25px;">Đặt hàng</button>
    </div>
	<script src="scripthieuungroi.js"></script> 
    <script>
        document.getElementById("delivery").addEventListener("change", updateShippingFee);

        document.getElementById("discount_code").addEventListener("change", updateShippingFee);

        document.getElementById("discount_code").addEventListener("change", function () {
            const selectedDiscountId = this.value;
            const subtotal = <?= $_SESSION['subtotal']; ?>;  // Chuyển giá trị từ PHP sang JavaScript

            if (selectedDiscountId) {
                // Nếu có mã giảm giá được chọn, tiến hành áp dụng mã giảm giá
                const xhr = new XMLHttpRequest();
                xhr.open("POST", "apply_discount.php", true);
                xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                xhr.onreadystatechange = function () {
                    if (xhr.readyState === 4 && xhr.status === 200) {
                        const response = JSON.parse(xhr.responseText);
                        if (response.success) {
                            // Cập nhật giá trị giảm giá trong form-row mã giảm giá
                            document.getElementById("discount_value_display").innerText = response.discountAmount;
                            document.getElementById("discount_value_display").style.display = "block";  // Hiển thị phần mã giảm giá
                            // Cập nhật giá trị giảm giá trong form-row đơn hàng
                            document.getElementById("order_discount_value").innerText = response.discountAmount;
                            // Cập nhật tổng thanh toán
                            updateTotalPayment(response.discountAmount);
                        }
                    }
                };
                xhr.send("discount_code=" + selectedDiscountId + "&subtotal=" + subtotal);
            } else {
                const discountAmount = document.getElementById("order_discount_value").innerText.replace(/\D/g, '') || 0;
                updateTotalPayment(discountAmount);
            }
        });

        function updateShippingFee() {
            const deliveryElement = document.getElementById("delivery");
            const deliveryMethod = deliveryElement.value; // Lấy hình thức giao hàng
            const selectedProvince = "<?php echo isset($tinh) ? $tinh : ''; ?>"; // Lấy tỉnh từ PHP
            const locations = <?php echo json_encode(json_decode(file_get_contents('locations.json'), true)); ?>;
            const hcmLat = locations["TP. Hồ Chí Minh"].lat;
            const hcmLng = locations["TP. Hồ Chí Minh"].lng;

            // Kiểm tra nếu chưa chọn địa chỉ giao hàng ($tinh không có giá trị)
            if (!selectedProvince || !locations[selectedProvince]) {
                alert("Vui lòng chọn địa chỉ giao hàng trước.");
                document.getElementById("shipping-fee-display").innerText = "0 đ"; // Đặt phí vận chuyển thành 0
                document.getElementById("order_shippingfee").innerText = "0 đ"; // Cập nhật phí vận chuyển trong form-row
                return;
            }

            // Kiểm tra nếu chọn lại "Chọn hình thức vận chuyển"
            if (deliveryMethod === "Chọn hình thức vận chuyển") {
                // Tự động chọn hình thức vận chuyển là "Giao hàng Nhanh"
                deliveryElement.value = "Giao hàng Nhanh";
                // Cập nhật phí vận chuyển cho hình thức "Giao hàng Nhanh"
                updateShippingFee();
                return;
            }

            // Lấy tọa độ tỉnh được chọn
            const provinceLat = locations[selectedProvince].lat;
            const provinceLng = locations[selectedProvince].lng;

            // Hàm tính khoảng cách (Haversine)
            function calculateDistance(lat1, lng1, lat2, lng2) {
                const earthRadius = 6371; // Bán kính Trái Đất (km)
                const latDiff = (lat2 - lat1) * Math.PI / 180;
                const lngDiff = (lng2 - lng1) * Math.PI / 180;
                const a = Math.sin(latDiff / 2) * Math.sin(latDiff / 2) +
                    Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                    Math.sin(lngDiff / 2) * Math.sin(lngDiff / 2);

                return earthRadius * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            }

            // Tính khoảng cách từ TP. Hồ Chí Minh đến tỉnh được chọn
            const distance = calculateDistance(hcmLat, hcmLng, provinceLat, provinceLng);

            let shippingFee = 0;

            // Xử lý logic giao hàng
            if (deliveryMethod === "Hỏa tốc") {
                if (selectedProvince !== "TP. Hồ Chí Minh") {
                    alert("Phương thức giao hàng Hỏa tốc chỉ áp dụng tại TP. Hồ Chí Minh. Hệ thống sẽ chuyển sang Giao hàng Nhanh.");
                    deliveryElement.value = "Giao hàng Nhanh"; // Tự động đổi sang Giao hàng Nhanh
                }
            }

            // Lấy lại hình thức giao hàng sau khi có thể đã thay đổi
            const updatedDeliveryMethod = deliveryElement.value;

            // Tính phí vận chuyển
            if (updatedDeliveryMethod === "Giao hàng Nhanh") {
                if (distance <= 50) {
                    shippingFee = 15000;
                } else if (distance <= 500) {
                    shippingFee = 25000;
                } else {
                    shippingFee = 40000;
                }
            } else if (updatedDeliveryMethod === "Hỏa tốc") {
                shippingFee = 40000; // Hỏa tốc chỉ áp dụng tại TP. Hồ Chí Minh, đã được kiểm tra trước đó
            }

            // Hiển thị phí vận chuyển đã tính
            document.getElementById("shipping-fee-display").style.display = "block";  // Hiển thị lại phí vận chuyển trong form-row hình thức vận chuyển
            document.getElementById("shipping-fee-display").innerText = new Intl.NumberFormat('vi-VN').format(shippingFee) + " đ";
            // Hiển thị phí vận chuyển đã tính trong form-row đơn hàng
            document.getElementById("order_shippingfee").innerText = new Intl.NumberFormat('vi-VN').format(shippingFee) + " đ";
            // Cập nhật tổng thanh toán
            const subtotal = <?= $_SESSION['subtotal']; ?>;
            const discountAmount = parseInt(document.getElementById("order_discount_value").innerText.replace(/\D/g, '')) || 0;
            const totalPayment = subtotal + shippingFee - discountAmount;
            document.querySelector(".total td span b").innerText = new Intl.NumberFormat('vi-VN').format(totalPayment) + " đ";
        }

        function updateTotalPayment(discountAmount) {
            const subtotal = <?= $_SESSION['subtotal']; ?>;
            const shippingFee = parseFloat(document.getElementById("order_shippingfee").innerText.replace(/\D/g, '')) || 0;  // Dùng parseFloat để lấy số thực

            // Loại bỏ ký tự không phải số trong discountAmount
            discountAmount = parseFloat(discountAmount.replace(/\D/g, '')) || 0;  // Chuyển discountAmount thành số thực sau khi loại bỏ ký tự không phải số
            
            // Kiểm tra nếu shippingFee hoặc discountAmount không phải là số hợp lệ
            if (isNaN(shippingFee)) shippingFee = 0;
            if (isNaN(discountAmount)) discountAmount = 0;

            const totalPayment = subtotal + shippingFee - discountAmount;

            // Kiểm tra nếu totalPayment không phải là số hợp lệ
            if (isNaN(totalPayment)) {
                totalPayment = 0;  // Nếu có lỗi, đặt tổng thanh toán bằng 0
            }
            document.querySelector(".total td span b").innerText = new Intl.NumberFormat('vi-VN').format(totalPayment) + " đ";
        }

        // Hiển thị popup
        document.getElementById('viewCartBtn').addEventListener('click', function() {
            document.getElementById('cartDetailsModal').style.display = 'flex';
        });

        // Đóng popup
        document.getElementById('okBtn').addEventListener('click', function() {
            document.getElementById('cartDetailsModal').style.display = 'none';
        });

        // Đóng modal nếu người dùng nhấp ngoài modal
        window.onclick = function(event) {
            if (event.target === document.getElementById('cartDetailsModal')) {
                document.getElementById('cartDetailsModal').style.display = "none";
            }
        }

        document.getElementById("submitOrder").addEventListener("click", function(event) {
            // Kiểm tra xem khách hàng đã chọn hình thức vận chuyển chưa
            const deliveryMethod = document.getElementById("delivery") ? document.getElementById("delivery").value : null;
            var hoTen = "<?php echo $hoTen; ?>";
            var soDienThoai = "<?php echo $soDienThoai; ?>";
            var ngayLap = new Date().toISOString();
            var maKH = "<?php echo $maKH; ?>";
            var tinhTrang = "Chờ xác nhận";
            var diaChi = "<?php echo $diaChi; ?>";
            var selectedProducts = <?php echo json_encode($_SESSION['selected_products']); ?>;
            if (!deliveryMethod || deliveryMethod === "Chọn hình thức vận chuyển") {
                alert("Vui lòng chọn hình thức vận chuyển trước khi đặt hàng.");
                event.preventDefault();  // Ngăn chặn gửi yêu cầu đặt hàng
                return;
            }

            // Kiểm tra xem khách hàng đã chọn hình thức thanh toán chưa
            const paymentMethod = document.querySelector('input[name="payment"]:checked'); // Lấy radio button được chọn
            if (!paymentMethod) {
                alert("Vui lòng chọn hình thức thanh toán trước khi đặt hàng.");
                event.preventDefault();  // Ngăn chặn gửi yêu cầu đặt hàng
                return;
            }

            // Kiểm tra thông tin giao hàng (PHP logic)
            <?php if (!$address): ?>
                alert("Vui lòng nhập thông tin giao hàng trước khi đặt hàng.");
                event.preventDefault();
            <?php endif; ?>
            
            // Hiển thị hộp thoại xác nhận
	    const confirmOrder = confirm("Bạn có chắc chắn muốn đặt hàng không?");
	    if (!confirmOrder) {
	        event.preventDefault(); // Ngăn chặn gửi yêu cầu đặt hàng nếu khách hàng chọn "Hủy"
	        return;
	    }

            // Gửi dữ liệu đến server bằng AJAX
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "save_order.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

            // Chuyển đổi mảng selectedProducts sang JSON
            var selectedProductsJSON = JSON.stringify(selectedProducts);

            var data = "hoTen=" + encodeURIComponent(hoTen) +
                    "&soDienThoai=" + encodeURIComponent(soDienThoai) +
                    "&ngayLap=" + encodeURIComponent(ngayLap) +
                    "&maKH=" + encodeURIComponent(maKH) +
                    "&tinhTrang=" + encodeURIComponent(tinhTrang) +
                    "&deliveryMethod=" + encodeURIComponent(deliveryMethod) +
                    "&diaChi=" + encodeURIComponent(diaChi) +
                    "&selectedProducts=" + encodeURIComponent(selectedProductsJSON);

            xhr.onload = function() {
                if (xhr.status === 200) {
                    // Nếu lưu thành công, có thể chuyển hướng hoặc hiển thị thông báo thành công
                    alert("Đặt hàng thành công!");
                    window.location.href = "dondathang.php";  
                } else {
                    alert("Đặt hàng không thành công. Vui lòng thử lại.");
                }
            };
            xhr.send(data);

        });

        function selectAddress(maDiaChi) {
            // Gửi yêu cầu AJAX để cập nhật địa chỉ đã chọn
            fetch('update_address.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ maDiaChi }),
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Lưu địa chỉ vào session
                    sessionStorage.setItem('selectedAddress', JSON.stringify(data.address));
                    // Chuyển hướng về trang thanh toán
                    window.location.href = 'thanhtoan.php';
                } else {
                    alert('Không thể cập nhật địa chỉ. Vui lòng thử lại.');
                }
            })
            .catch(error => {
                console.error('Lỗi:', error);
            });
        }
    </script>
</body>
</html>