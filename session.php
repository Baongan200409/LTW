<?php
    // Kiểm tra nếu phiên chưa được bắt đầu thì bắt đầu
    if (session_status() === PHP_SESSION_NONE) {session_start();
    }

    // Import file kết nối cơ sở dữ liệu
    require_once 'config.php'; 
    // Các hàm hỗ trợ sess  ionx
    function isLoggedIn() {
        return isset($_SESSION['user']) && isset($_SESSION['role']);
    }

    function getCurrentUser() {
        return isLoggedIn() ? $_SESSION['user'] : null;
    }

    function isRole($role) {
        return isLoggedIn() && $_SESSION['role'] === $role;
    }

    function logout() {
        session_destroy();
        header("Location: index.php");
        exit();
    }

    // Hàm lấy maKH từ bảng khachhang dựa trên soDienThoai

    // Lấy maKH và lưu vào session nếu chưa có


    // Hàm lấy maKH từ session
    function getCustomerID() {
        return isset($_SESSION['maKH']) ? $_SESSION['maKH'] : null;
    }
?>
