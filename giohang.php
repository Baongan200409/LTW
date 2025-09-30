<?php
// Kết nối cơ sở dữ liệu
require 'config.php';
include 'session.php';
$maKH = $_SESSION['user'];

// Khởi tạo mảng giỏ hàng
$cartItems = [];
$total = 0;

// Truy vấn lấy dữ liệu giỏ hàng của khách hàng
$sql = "SELECT s.maSP, s.tenSP, s.hinhanh, s.giaBan, g.soLuong, (s.giaBan * g.soLuong) AS thanhTien  
    FROM giohang g
    JOIN sanpham s ON g.maSP = s.maSP
    WHERE g.maKH = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $maKH);
$stmt->execute();
$result = $stmt->get_result();

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $cartItems[] = $row; // Thêm sản phẩm vào mảng giỏ hàng 
    }
}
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

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ Hàng</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .cart-container {
            width: 80%;
            margin: auto;
            /* Chiều cao tối đa của giỏ hàng */
            /* overflow-y: auto; */
            /* Hiển thị thanh cuộn dọc khi nội dung vượt quá chiều cao */
        }

        table {
            width: 100%;
            border-collapse: collapse;

        }

        table th,
        table td {
            font-size: 17pt;
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
            border-spacing: 10px;
            margin-bottom: 10px;

            justify-content: center;
            height: auto;

        }

        .total {
            margin-top: 250px;
            text-align: right;
            font-size: 12pt;
        }

        .header {
            background: linear-gradient(90deg, #cdffd8, #94b9ff);
        }

        /* Dùng để fix bottom */
        .sticky-bottom {
            position: -webkit-sticky;
            /* Hỗ trợ cho Safari */
            position: sticky;
            bottom: 0;
            background-color: #f8f9fa;
            padding: 10px;
            text-align: right;
            box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.1);
        }

        /* Css button  */
        .buttonCus {
            width: 35px;
            /* Đặt chiều rộng cố định */
            height: 35px;
            /* Đặt chiều cao cố định */
            border: 0;
            border-radius: 15px;
            background-color: #2ba8fb;
            color: #ffffff;
            font-weight: Bold;
            transition: all 0.5s;
            -webkit-transition: all 0.5s;
        }

        .buttonCus:hover {
            background-color: #6fc5ff;
            box-shadow: 0 0 20px #6fc5ff50;
            transform: scale(1.1);
        }

        .buttonCus:active {
            background-color: #3d94cf;
            transition: all 0.25s;
            -webkit-transition: all 0.25s;
            box-shadow: none;
            transform: scale(0.98);
        }

        /* Css button xóa */
        /* From Uiverse.io by andrew-demchenk0 */
        .buttonDel {
            position: relative;
            width: 150px;
            height: 40px;
            cursor: pointer;
            display: flex;
            align-items: center;
            border: 1px solid #cc0000;
            background-color: #e50000;
            overflow: hidden;
        }

        .buttonDel,
        .buttonDel__icon,
        .buttonDel__text {
            transition: all 0.3s;
        }

        .buttonDel .buttonDel__text {
            transform: translateX(35px);
            color: #fff;
            font-weight: 600;
        }

        .buttonDel .buttonDel__icon {
            position: absolute;
            transform: translateX(109px);
            height: 100%;
            width: 39px;
            background-color: #cc0000;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .buttonDel .svg {
            width: 20px;
        }

        .buttonDel:hover {
            background: #cc0000;
        }

        .buttonDel:hover .buttonDel__text {
            color: transparent;
        }

        .buttonDel:hover .buttonDel__icon {
            width: 148px;
            transform: translateX(0);
        }

        .buttonDel:active .buttonDel__icon {
            background-color: #b20000;
        }

        .buttonDel:active {
            border: 1px solid #b20000;
        }

        .user-info {
            font-weight: bold;
            font-size: 18px;
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
</head>

<body>
    <!-- Đây là phần header -->
    <div class="container-fluid ">
        <div class="row align-items-center">
            <nav class="navbar navbar-expand-lg header">
                <div class="container-fluid">
                    <div class="col-1.5 ">
                        <a class="navbar-brand" href="giohang.php"><img src="./logo.png" alt="" width="100px" ></a>
                    </div>
                    <div class="col-4.5">
                        <a class="nav-link active " aria-current="page" href="" disabled>
                            <h1>Giỏ hàng của bạn</h1>
                        </a>
                    </div>
                    <div class="col-3 text-end">
                        <form class="d-flex justify-content-end" method="GET" action="trangchu.php">
                            <input class="form-control me-2" type="search" name="search" placeholder="Nhập tên sản phẩm"
                                aria-label="Search" value="<?php echo htmlspecialchars($search ?? ''); ?>">
                            <button class="btn btn-outline-success" type="submit" style="color: black">Tìm</button>
                        </form>
                    </div>

                    <div class="col-1.5 text-center">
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

                        </ul>
                    </div>
                </div>
        </div>
        </nav>
    </div>

    <div class="cart-container container-fluid">
        <table>
            <thead>
                <tr>
                    <th><input type="checkbox" id="select-all" style=" width: 20px;
                            height: 20px;"> Chọn tất cả</th>
                    <th>Sản phẩm</th>
                    <th>Mô tả</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Thành tiền</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>

                <?php foreach ($cartItems as $item): ?>
                    <tr class="product-item">
                        <!-- Checkbox để chọn sản phẩm -->
                        <td>
                            <input type="checkbox" class="product-checkbox" style=" width: 20px;
                            height: 20px;" name="selected_products[]"
                                data-id="<?php echo htmlspecialchars($item['maSP']); ?>"
                                data-price="<?php echo htmlspecialchars($item['giaBan']); ?>">
                        </td>

                        <!-- Hình ảnh sản phẩm -->
                        <td>
                            <a href="chitiet.php?maSP=<?php echo urlencode($item['maSP']); ?>">
                                <img src="./sanpham/<?php echo htmlspecialchars($item['hinhanh']); ?>" alt="Product Image"
                                    class="product-img" width="150px" height="100px">
                            </a>
                        </td>

                        <!-- Tên sản phẩm -->
                        <td>
                            <a href=" chitiet.php?maSP=<?php echo urlencode($item['maSP']); ?>">
                                <?php echo htmlspecialchars($item['tenSP']); ?>
                            </a>
                        </td>

                        <!-- Giá bán -->
                        <td class="price">
                            <?php echo number_format($item['giaBan'], 0, ',', '.'); ?> đ
                        </td>

                        <!-- Số lượng sản phẩm -->
                        <td>
                            <form method="post" action="thembotsoluong.php" class="update-quantity">
                                <input type="hidden" name="maSP" value="<?php echo htmlspecialchars($item['maSP']); ?>">
                                <button type="button" class="decrease buttonCus" data-action="decrease">-</button>
                                <span class="quantity" name="quantities"><?php echo (int) $item['soLuong']; ?></span>
                                <button type="button" class="increase buttonCus" data-action="increase">+</button>
                            </form>
                        </td>
                        <td class="total" style="font-size: 17pt">
                            <?php echo number_format($item['thanhTien'], 0, ',', '.'); ?> đ
                        </td>
                        <!-- Hành động xóa sản phẩm -->
                        <td class="actions">
                            <form method="post" action="xoasp.php" class="delete-product-form">
                                <input type="hidden" name="maSP" value="<?php echo htmlspecialchars($item['maSP']); ?>">

                                <button class="delete-button buttonDel" type="button">
                                    <span class="buttonDel__text" style="font-size: 14pt;">Xóa</span>
                                    <span class="buttonDel__icon"><svg class="svg" height="512" viewBox="0 0 512 512"
                                            width="512" xmlns="http://www.w3.org/2000/svg">
                                            <title></title>
                                            <path
                                                d="M112,112l20,320c.95,18.49,14.4,32,32,32H348c17.67,0,30.87-13.51,32-32l20-320"
                                                style="fill:none;stroke:#fff;stroke-linecap:round;stroke-linejoin:round;stroke-width:32px">
                                            </path>
                                            <line
                                                style="stroke:#fff;stroke-linecap:round;stroke-miterlimit:10;stroke-width:32px"
                                                x1="80" x2="432" y1="112" y2="112"></line>
                                            <path d="M192,112V72h0a23.93,23.93,0,0,1,24-24h80a23.93,23.93,0,0,1,24,24h0v40"
                                                style="fill:none;stroke:#fff;stroke-linecap:round;stroke-linejoin:round;stroke-width:32px">
                                            </path>
                                            <line
                                                style="fill:none;stroke:#fff;stroke-linecap:round;stroke-linejoin:round;stroke-width:32px"
                                                x1="256" x2="256" y1="176" y2="400"></line>
                                            <line
                                                style="fill:none;stroke:#fff;stroke-linecap:round;stroke-linejoin:round;stroke-width:32px"
                                                x1="184" x2="192" y1="176" y2="400"></line>
                                            <line
                                                style="fill:none;stroke:#fff;stroke-linecap:round;stroke-linejoin:round;stroke-width:32px"
                                                x1="328" x2="320" y1="176" y2="400"></line>
                                        </svg></span>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>

            </tbody>
        </table>

        <div class="total container-fluid sticky-bottom">
            Tổng cộng: <span id="total">0</span> đ <br>
            <button id="proceedToPayment" class="btn btn-primary">Thanh toán</button>

            <!-- Ẩn form gửi dữ liệu -->
            <form id="paymentForm" method="post" action="thanhtoan.php" style="display: none;">
                <input type="hidden" id="hiddenTotal" name="total">
                <input type="hidden" id="hiddenTotalQuantity" name="totalQuantity">
                <!-- Trường để lưu tổng số lượng sản phẩm -->
                <input type="hidden" id="hiddenProducts" name="products"> <!-- Trường để lưu thông tin các sản phẩm -->
            </form>
        </div>
    </div>




    <script>

        // Hàm để tính tổng số lượng sản phẩm và lấy thông tin của các sản phẩm được chọn
        function SelectedProducts() {
            let totalQuantity = 0; // Biến để lưu tổng số lượng sản phẩm
            let selectedProducts = [];
            // Lấy tất cả các checkbox được chọn
            document.querySelectorAll('.product-checkbox:checked').forEach(function (checkbox) {
                let row = checkbox.closest('tr');
                let productName = row.querySelector('td:nth-child(3)').textContent.trim();
                let productPrice = parseInt(row.querySelector('.price').textContent.replace(/[^0-9]/g, '')); // Lấy giá sản phẩm
                let quantity = parseInt(row.querySelector('.quantity').textContent); // Lấy số lượng
                let totalPrice = productPrice * quantity; // Tính thành tiền của sản phẩm
                let productImage = row.querySelector('td:nth-child(2) img').getAttribute('src'); // Lấy đường dẫn hình ảnh
                let productId = row.querySelector('input[name="selected_products[]"]').getAttribute('data-id'); // Lấy mã sản phẩm
                totalQuantity += quantity; // Cộng số lượng sản phẩm vào tổng số lượng
                // Thêm sản phẩm vào mảng selectedProducts
                selectedProducts.push({
                    maSP: productId,
                    name: productName,
                    price: productPrice,
                    quantity: quantity,
                    totalPrice: totalPrice,
                    image: productImage // Lưu đường dẫn hình ảnh
                });
            });
            // Lưu thông tin tổng số lượng sản phẩm
            document.getElementById('hiddenTotalQuantity').value = totalQuantity;
            // Gửi thông tin sản phẩm đã chọn
            document.getElementById('paymentForm').products.value = JSON.stringify(selectedProducts);
        }

        // Lắng nghe sự kiện khi nhấn nút Thanh toán
        document.getElementById('proceedToPayment').addEventListener('click', function (e) {
            // Ngăn form được gửi mặc định
            e.preventDefault();
            // Kiểm tra xem có sản phẩm nào được chọn không
            const selectedCheckboxes = document.querySelectorAll('.product-checkbox:checked');
            if (selectedCheckboxes.length === 0) {
                alert('Vui lòng chọn ít nhất một sản phẩm để thanh toán!');
                return; // Dừng xử lý nếu không có sản phẩm nào được chọn
            }
            var total = document.getElementById('total').textContent;
            // Gửi dữ liệu qua form POST
            document.getElementById('hiddenTotal').value = total;
            SelectedProducts();
            // Submit form
            document.getElementById('paymentForm').submit();
        });

        // Lấy tất cả checkbox và phần hiển thị tổng tiền
        const checkboxes = document.querySelectorAll('.product-checkbox');
        const totalDisplay = document.getElementById('total');
        const discountDisplay = document.getElementById('discount');
        const finalTotalDisplay = document.getElementById('finalTotal');

        // Hàm tính và cập nhật tổng tiền giỏ hàng
        function updateCartTotal() {
            let total = 0;
            // Duyệt qua tất cả các sản phẩm đã chọn
            document.querySelectorAll('.product-checkbox:checked').forEach(checkbox => {
                const productItem = checkbox.closest('.product-item');
                const quantityElement = productItem.querySelector('.quantity');
                const price = parseFloat(checkbox.getAttribute('data-price'));

                if (quantityElement) {
                    const quantity = parseInt(quantityElement.textContent);
                    total += quantity * price;
                }
            });

            // Tính giảm giá nếu có
            const discount = total > 150000 ? 30000 : 0;
            const finalTotal = total - discount;

            // Cập nhật giá trị hiển thị
            document.getElementById('total').textContent = total.toLocaleString('vi-VN');
            document.getElementById('discount').textContent = discount.toLocaleString('vi-VN');
            document.getElementById('finalTotal').textContent = finalTotal.toLocaleString('vi-VN');
        }
        function updateTableTotal() {
            const table = document.querySelector('.cart-container table');
            const rows = table.querySelectorAll('tbody tr');
            let totalAmount = 0;

            rows.forEach(row => {
                const priceCell = row.querySelector('.price');
                console.log(priceCell)
                const quantityCell = row.querySelector('.quantity');
                const totalCell = row.querySelector('.total');

                const price = parseInt(priceCell.textContent.replace(".", ""));
                console.log(price)
                const quantity = parseInt(quantityCell.textContent);

                const total = price * quantity;
                totalAmount += total;

                // Cập nhật thành tiền
                totalCell.textContent = total.toLocaleString('vi-VN') + " đ";
            });

            // Cập nhật tổng tiền
            const cartTotal = document.querySelector('.cart-total');
            if (cartTotal) {
                cartTotal.textContent = `Tổng cộng: ${totalAmount.toFixed(2)} VND`;
            }
        }

        // Hàm xử lý thay đổi số lượng sản phẩm
        function handleQuantityChange() {
            document.querySelectorAll('.update-quantity').forEach(form => {
                const decreaseBtn = form.querySelector('.decrease');
                const increaseBtn = form.querySelector('.increase');
                const quantityDisplay = form.querySelector('.quantity');
                const maSP = form.querySelector('input[name="maSP"]').value;

                [decreaseBtn, increaseBtn].forEach(button => {
                    button.addEventListener('click', function () {
                        const action = this.getAttribute('data-action');
                        const formData = new FormData();
                        formData.append('maSP', maSP);
                        formData.append('action', action);

                        fetch('thembotsoluong.php', {
                            method: 'POST',
                            body: formData
                        })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    // Cập nhật số lượng mới
                                    quantityDisplay.textContent = data.newQuantity;
                                    // Cập nhật thành tiền
                                    updateTableTotal()
                                    // Cập nhật tổng tiền
                                    updateCartTotal();
                                    console.log('Số lượng đã cập nhật thành công!');
                                } else {
                                    alert('Cập nhật thất bại!');
                                }
                            })
                            .catch(error => console.error('Error:', error));
                    });
                });
            });
        }


        // Hàm xử lý xóa sản phẩm
        function handleProductDelete() {
            document.querySelectorAll('.delete-product-form').forEach(form => {
                const maSP = form.querySelector('input[name="maSP"]').value;
                const deleteBtn = form.querySelector('.delete-button');

                deleteBtn.addEventListener('click', function () {
                    if (confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')) {
                        const formData = new FormData();
                        formData.append('maSP', maSP);

                        fetch('xoasp.php', {
                            method: 'POST',
                            body: formData
                        })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    const productRow = form.closest('tr'); // Xóa dòng sản phẩm
                                    if (productRow) {
                                        productRow.remove(); // Xóa sản phẩm khỏi bảng
                                    }

                                    updateCartTotal(); // Cập nhật tổng tiền
                                    alert(data.message); // Thông báo thành công
                                } else {
                                    alert(data.message); // Thông báo lỗi
                                }
                            })
                            .catch(error => console.error('Error:', error));
                    }
                });
            });
        }
        // Lấy checkbox "Chọn tất cả" và các checkbox sản phẩm
        const selectAllCheckbox = document.getElementById('select-all');
        const productCheckboxes = document.querySelectorAll('.product-checkbox');

        // Xử lý sự kiện chọn tất cả
        selectAllCheckbox.addEventListener('change', function () {
            const isChecked = this.checked;
            productCheckboxes.forEach(checkbox => {
                checkbox.checked = isChecked;
            });
            updateCartTotal(); // Cập nhật tổng tiền khi chọn/deselect tất cả
            toggleSelectAllCheckbox(); // Cập nhật trạng thái "Chọn tất cả"
        });

        // Kiểm tra trạng thái checkbox "Chọn tất cả" và cập nhật lại khi sản phẩm được chọn/deselect
        function toggleSelectAllCheckbox() {
            const allChecked = Array.from(productCheckboxes).every(checkbox => checkbox.checked);
            selectAllCheckbox.checked = allChecked;
        }

        // Gắn sự kiện change cho checkbox sản phẩm
        productCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function () {
                toggleSelectAllCheckbox(); // Cập nhật trạng thái "Chọn tất cả"
                updateCartTotal(); // Cập nhật tổng tiền
            });
        });

        // Gọi hàm cập nhật trạng thái "Chọn tất cả" khi load trang
        toggleSelectAllCheckbox();

        // Gắn sự kiện change cho checkbox
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', updateCartTotal);
        });
        // Khởi chạy xử lý thay đổi số lượng sản phẩm
        handleQuantityChange();
        // Gọi hàm xử lý xóa sản phẩm
        handleProductDelete();
    </script>
</body>

</html>