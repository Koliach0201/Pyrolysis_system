<?php
/**
 * Функция для получения правильного пути к файлам
 */
function getBasePath() {
    return str_replace('\\', '/', dirname(__DIR__));
}

/**
 * Функция для безопасного включения файлов
 */
function safe_include($file_path) {
    if (file_exists($file_path)) {
        include $file_path;
        return true;
    } else {
        error_log("File not found: " . $file_path);
        return false;
    }
}

/**
 * Получение абсолютного URL
 */
function getBaseUrl() {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    return $protocol . '://' . $host . dirname($_SERVER['PHP_SELF']);
}

/**
 * Редирект на другую страницу
 */
function redirect($page) {
    header("Location: " . $page);
    exit;
}
?>