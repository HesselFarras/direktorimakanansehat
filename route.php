<?php
$page = $_GET['page'] ?? 'home';


switch ($page) {
    case 'home':
        include 'index.php';
        break;
    case 'detail':
        include 'detail.php';
        break;
    case 'login':
        include 'admin/login.php';
        break;
    case 'dashboard':
        include 'admin/dashboard.php';
        break;
    default:
        echo 'Halaman tidak ditemukan';
}