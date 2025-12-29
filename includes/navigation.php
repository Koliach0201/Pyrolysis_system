<?php
// Определяем базовый URL для ссылок
$base_url = getBaseUrl();
$current_page = basename($_SERVER['PHP_SELF']);

// Функция для создания ссылки с проверкой активной страницы
function createNavLink($page, $title, $icon, $current_page) {
    $is_active = ($current_page == $page) ? 'active' : '';
    $url = $page;
    
    return <<<HTML
    <li class="nav-item">
        <a class="nav-link $is_active" href="$url">
            <i class="$icon"></i> $title
        </a>
    </li>
HTML;
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-fire"></i> Пиролиз Мониторинг
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <?= createNavLink('index.php', 'Главная', 'fas fa-home', $current_page) ?>
                <?= createNavLink('dashboard.php', 'Дашборд', 'fas fa-tachometer-alt', $current_page) ?>
                <?= createNavLink('live_data.php', 'Данные онлайн', 'fas fa-chart-line', $current_page) ?>
                <?= createNavLink('analytics.php', 'Калькулятор', 'fas fa-calculator', $current_page) ?>
                <?= createNavLink('alerts.php', 'Оповещения', 'fas fa-bell', $current_page) ?>
            </ul>
            
            <div class="navbar-nav">
                <span class="navbar-text text-light me-3">
                    <i class="fas fa-user"></i> Оператор
                </span>
                <a class="nav-link" href="settings.php">
                    <i class="fas fa-cog"></i> Настройки
                </a>
            </div>
        </div>
    </div>
</nav>