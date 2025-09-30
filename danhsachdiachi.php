<?php
require_once "config.php";
session_start();

include 'session.php';
$maKH =  $_SESSION['user'];
$sql = "SELECT maDiaChi, maKH, soDienThoai, diaChi, tinh, huyen, phuong, diaChiMacDinh, hoTen 
        FROM diachigiaohang 
        WHERE maKH = ? 
        ORDER BY diaChiMacDinh DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $maKH);
$stmt->execute();
$result = $stmt->get_result();

// Lấy dữ liệu từ kết quả truy vấn
$addresses = [];
while ($row = $result->fetch_assoc()) {
    $addresses[] = $row;
}

// Đóng kết nối
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>POCO</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 20px;
    }

    #address-list {
      max-width: 600px;
      margin: auto;
    }

    .address-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      padding: 15px;
      border-radius: 8px;
      background-color: #fff;
    }

    .address-item .info span {
      color: #5BC0DE; /* Màu xanh biển nhạt */
      font-weight: bold;
    }

    .default-label {
      color: #5BC0DE; /* Màu xanh biển nhạt */
      font-weight: bold;
      padding: 3px 8px;
      border: 1px solid #5BC0DE; /* Bo viền cùng màu */
      border-radius: 12px 
      display: inline-block;
      margin-top: 5px;
    }

    .address-item input[type="radio"] {
      margin: 0 15px 0 0;
    }

    .address-item .info {
      flex-grow: 1;
    }

    .address-item .info p {
      margin: 5px 0;
    }

    .address-item .info span {
      color: #5BC0DE; /* Màu xanh biển nhạt */
      font-weight: bold;
    }

    .edit-button {
      background-color: #5BC0DE; /* Màu xanh biển nhạt */
      border: none;
      padding: 8px 12px;
      color: white; /* Màu chữ trắng */
      cursor: pointer;
      border-radius: 5px;
    }

    .edit-button:hover {
      background-color: #48A9C5; /* Xanh biển đậm hơn khi hover */
    }

    #add-address {
      background-color: #5BC0DE;
      color: white;
      padding: 10px 15px;
      border: none;
      cursor: pointer;
      margin-top: 20px;
      border-radius: 5px;
      display: block;
      margin: auto;
      text-align: center;
    }

    #add-address:hover {
      background-color: #48A9C5; /* Xanh biển đậm hơn khi hover */
    }

    h2 {
      text-align: center;
    }
  </style>
</head>
  <body>
    <div id="address-list">
      <h2>Chọn địa chỉ nhận hàng</h2>

      <?php if (!empty($addresses)) : ?>
        <?php foreach ($addresses as $index => $address) : ?>
          <div class="address-item <?= $address['diaChiMacDinh'] == 1 ? 'selected' : '' ?>">
          <input type="radio" name="default-address" value="<?= htmlspecialchars($address['maDiaChi']) ?>" onchange="selectAddress('<?= htmlspecialchars($address['maDiaChi']) ?>')">

            <div class="info">
              <p><strong><?= htmlspecialchars($address['hoTen']) ?></strong> | <?= htmlspecialchars($address['soDienThoai']) ?></p>
              <p><?= htmlspecialchars($address['diaChi']) ?>, <?= htmlspecialchars($address['phuong']) ?>, <?= htmlspecialchars($address['huyen']) ?>, <?= htmlspecialchars($address['tinh']) ?></p>
              <?php if ($address['diaChiMacDinh'] == 1) : ?>
                <span>Mặc định</span>
              <?php endif; ?>
            </div>
            <button class="edit-button" onclick="window.location.href='thongtingiaohang.php?maDiaChi=<?= htmlspecialchars($address['maDiaChi']) ?>'">Sửa</button>
          </div>
        <?php endforeach; ?>
      <?php else : ?>
        <p class="no-address">Hiện không có địa chỉ nào.</p>
      <?php endif; ?>

      <button id="add-address" onclick="window.location.href='thongtingiaohang.php?action=add'">+ Thêm Địa Chỉ Mới</button>

    </div>

    <script>
      function selectAddress(maDiaChi) {
        // Gửi yêu cầu AJAX để cập nhật địa chỉ mặc định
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
              // Lưu địa chỉ vào session hoặc localStorage để hiển thị trong trang thanh toán
              localStorage.setItem('selectedAddress', JSON.stringify(data.address));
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