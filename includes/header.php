<?php
session_start();

// Определяем корневую директорию
define('ROOT_PATH', dirname(__DIR__));

// Подключаем функции
require_once __DIR__ . '/functions.php';

// Автоподгрузка классов
spl_autoload_register(function ($class_name) {
    $class_file = ROOT_PATH . '/classes/' . $class_name . '.php';
    if (file_exists($class_file)) {
        require_once $class_file;
    }
});

// Определяем текущую страницу
$current_page = basename($_SERVER['PHP_SELF']);
$is_homepage = ($current_page == 'index.php');

// Настройки для разных сред
if ($_SERVER['HTTP_HOST'] == 'localhost' || strpos($_SERVER['HTTP_HOST'], '.local') !== false) {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мониторинг пиролизной установки</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        .alert-critical { background-color: #f8d7da; border-color: #f5c6cb; }
        .alert-warning { background-color: #fff3cd; border-color: #ffeaa7; }
        .card { margin-bottom: 20px; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); }
        .parameter-card { text-align: center; padding: 15px; }
        .parameter-value { font-size: 24px; font-weight: bold; }
        .navbar-brand { font-weight: 600; }
        .progress { height: 25px; }
        .progress-bar { font-size: 0.8rem; }
        .calculation-result { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        .stat-card { border-left: 4px solid #007bff; }
        .nav-link.active { font-weight: bold; background-color: rgba(255,255,255,0.1); border-radius: 0.25rem; }
    </style>
</head>
<body>
    <?php 
    // Включаем навигацию с правильным путем
    $nav_path = __DIR__ . '/navigation.php';
    if (file_exists($nav_path)) {
        include $nav_path;
    }
    ?>
    
    <div class="container mt-4">