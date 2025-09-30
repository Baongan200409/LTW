<?php

require_once "config.php";

// Xử lý tìm kiếm
$tenSP = isset($_GET['tenSP']) ? htmlspecialchars($_GET['tenSP']) : '';
$searchTerm = "%{$tenSP}%";

// Truy vấn cơ sở dữ liệu để tìm kiếm sản phẩm
$sql = "SELECT * FROM sanpham WHERE tenSP LIKE ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $searchTerm);
$stmt->execute();
$result = $stmt->get_result();
?>
<div class="col-12">
    <h3>Kết quả tìm kiếm:</h3>
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "Tên sản phẩm: " . $row['tenSP'] . " - Giá: " . $row['giaBan'] . "<br>";
        }
    } else {
        echo "Không tìm thấy sản phẩm nào.";
    }
    ?>
</div>

<?php
$stmt->close();
$conn->close();
?>
