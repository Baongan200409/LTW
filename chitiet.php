<?php
require_once "session.php";
require 'config.php';

// Kiểm tra mã sản phẩm và lấy thông tin sản phẩm
if (isset($_GET['maSP']) && !empty($_GET['maSP'])) {
    $maSP = $_GET['maSP'];

    $sql = "SELECT * FROM sanpham WHERE maSP = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $maSP);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $product = $result->fetch_assoc();
    } else {
        echo "Không tìm thấy sản phẩm.";
        exit;
    }
} else {
    echo "Mã sản phẩm không hợp lệ.";
    exit;
}

// Xử lý logic thêm vào giỏ hàng
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['maSP'], $_POST['soLuong'])) {
    $maSP = htmlspecialchars($_POST['maSP']);
    $soLuong = intval($_POST['soLuong']);
    $userID = $_SESSION['user']; // Giả sử user_id đã được lưu trong session sau khi đăng nhập.


    // Kiểm tra xem sản phẩm đã tồn tại trong giỏ hàng chưa
    $checkCartSQL = "SELECT * FROM giohang WHERE maSP = ? AND maKH = ?";
    $checkCartStmt = $conn->prepare($checkCartSQL);
    $checkCartStmt->bind_param("ss", $maSP, $userID);
    $checkCartStmt->execute();
    $checkCartResult = $checkCartStmt->get_result();
    if ($checkCartResult->num_rows > 0) {
        $errorMessage = "Sản phẩm đã có trong giỏ hàng.";
        $updateCartSQL = "UPDATE giohang SET soLuong = soLuong + ? WHERE maKH = ? AND maSP = ?";
        $updateCartStmt = $conn->prepare($updateCartSQL);
        $updateCartStmt->bind_param("iss", $soLuong, $userID, $maSP);
        if ($updateCartStmt->execute()) {
            $successMessage = "Số lượng sản phẩm đã được cập nhật trong giỏ hàng!";
            header("Location: giohang.php");
            exit;
        } else {
            $errorMessage = "Có lỗi xảy ra khi cập nhật sản phẩm trong giỏ hàng.";
        }
    } else {
        // Thêm sản phẩm vào giỏ hàng
        $addCartSQL = "INSERT INTO giohang (maKH, maSP, soLuong) VALUES (?, ?, ?)";
        $addCartStmt = $conn->prepare($addCartSQL);
        $addCartStmt->bind_param("sss", $userID, $maSP, $soLuong);

        if ($addCartStmt->execute()) {
            $successMessage = "Sản phẩm đã được thêm vào giỏ hàng!";
            header("Location: giohang.php");
            exit;
        } else {
            $errorMessage = "Có lỗi xảy ra khi thêm sản phẩm vào giỏ hàng.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi Tiết Sản Phẩm</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Cách chèn CDN để sử dụng font awesome -->
    <link rel="stylesheet" href="style.css">
    <style>
        .product-container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .product-container img {
            max-width: 100%;
            height: auto;

        }

        .product-details {
            padding: 10px;
            margin-top: 20px;
            font-family: "Times New Romand", Times, serif;
            font-size: 20px;
            text-align: left
        }

        .product-details label {
            font-size: 16px;
            font-weight: normal;
        }

        .product-details button {
            width: 30px;
            height: 30px;
            font-size: 18px;
            font-weight: bold;
            border: 1px solid #ccc;
            background-color: #f0f0f0;
            cursor: pointer;
        }

        .product-details input {
            width: 33px;
            height: 30px;
            font-size: 14px;
            border: 1px solid #ccc;
            text-align: center;
        }

        .product-title {
            font-size: 24px;
            font-weight: bold;

        }

        .product-price {
            color: black;
            font-size: 18px;
            margin: 10px 0;
            text-align: left;
        }

        .tablechitiet {
            width: auto;
            padding: 15px;
            border-radius: 5px;
            margin: 5px auto;
            text-align: center;
            border: 2px solid #ccc;
            border-radius: 8px;
        }

        .product-description {
            font-family: "Times New Romand", Times, serif;
            max-width: 500px;
            margin: 20px auto;
            padding: 1px;
            background-color: #ffffff;
            border-radius: 10px;
            text-align: left;
        }
    </style>
</head>

<form>
    <div class="header">
        <img style="width: 100px" src="logo.png">
        <div>
            <form action="trangchu.php" method="GET" autocomplete="off">
                <input type="text" name="search" placeholder="Bạn tìm kiếm gì hôm nay?">
                <button type="submit">Tìm Kiếm</button>
            </form>
        </div>
        <ul>
            <li><a href="trangchu.php"><i class="fa-solid fa-house"></i></a></li>
            <li><a href=""><i class="fa-solid fa-user"></i></a></li>
            <li><a href="giohang.php"><i class="fa-solid fa-cart-shopping"></i></a></li>
        </ul>
    </div>
    <!-- chưa hiểu -->
    <?php if (isset($successMessage)): ?>
        <p style="color: green; font-weight: bold;"><?php echo $successMessage; ?></p>
    <?php endif; ?>

    <table class="tablechitiet">
        <tr>
            <td>
                <div class="product-image">
                    <img style="width: 200px" src="./sanpham/<?php echo htmlspecialchars($product['hinhanh']); ?>"
                        alt="<?php echo htmlspecialchars($product['tenSP']); ?>">
                    <div class="product-description">
                        <b>
                            <center>Thông tin sản phẩm:</center>
                        </b>
                        <br>
                        <?php echo $product['moTa']; ?>
                    </div>
            </td>
            <td>
                <div class="product-details">
                    <h2><?php echo htmlspecialchars($product['tenSP']); ?></h2>
                    <p class="product-price"><?php echo number_format($product['giaBan']); ?> đ</p>
                    <form method="post" action="" class="add-to-cart">
                        <input type="hidden" name="maSP" value="<?php echo $product['maSP']; ?>">
                        <label for="soLuong">Số lượng:</label>
                        <button class="decrease">-</button>
                        <input type="number" id="soLuong" name="soLuong" value="1" min="1" readonly>
                        <button class="increase">+</button>
                </div>
            </td>
        </tr>

        <tr>
            <br>
            <th></th>
            <th>
                <button type="submit"
                    style="background:rgb(243, 246, 244) ;font-weight: bold; color: black; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; Border: 1px solid #000;">
                    <i class="fa-solid fa-cart-shopping"></i> Thêm vào giỏ hàng
                </button>
            </th>
            <th>
                <input type="hidden" name="maSP" value="<?php echo $product['maSP']; ?>">
                <input type="hidden" name="soLuong" id="soLuongBuyNow" value="1">
                <button type="submit" id="proceedToPayment"
                    style="background: linear-gradient(to right, #cafbda, #95bbfe);font-weight: bold; color: black; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer;Border: 1px solid #000;">Mua
                    hàng</button>
            </th>
        </tr>
    </table>
</form>


<script>
    const decreaseButton = document.querySelector(".decrease");
    const increaseButton = document.querySelector(".increase");
    const quantityInput = document.getElementById("soLuong");
    const buyNowQuantityInput = document.getElementById("soLuongBuyNow");

    decreaseButton.addEventListener("click", function (e) {
        e.preventDefault();
        let currentValue = parseInt(quantityInput.value);
        if (currentValue > 1) {
            quantityInput.value = currentValue - 1;
            buyNowQuantityInput.value = quantityInput.value;
        }
    });

    increaseButton.addEventListener("click", function (e) {
        e.preventDefault();
        let currentValue = parseInt(quantityInput.value);
        quantityInput.value = currentValue + 1;
        buyNowQuantityInput.value = quantityInput.value;
    });
</script>
</body>

</html>