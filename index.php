<?php
// Подключаем конфигурацию и функции
require_once 'config/database.php';
require_once 'includes/functions.php';

// Подключаем классы
require_once 'classes/Database.php';
require_once 'classes/SensorData.php';
require_once 'classes/PyrolysisCalculator.php';

// Инициализируем базу данных
try {
    $database = new Database();
    $sensorData = new SensorData($database);
    $calculator = new PyrolysisCalculator($database);
    
    // Получаем последние данные для отображения
    $latest_data = $sensorData->getLatestData(null, 5);
    $recent_calculations = $calculator->getCalculationHistory(3);
    
} catch (Exception $e) {
    $error = "Ошибка подключения к базе данных: " . $e->getMessage();
    $latest_data = [];
    $recent_calculations = [];
}
?>

<?php include 'includes/header.php'; ?>

<div class="container">
    <!-- Приветственный баннер -->
    <div class="jumbotron bg-primary text-white p-5 rounded mb-4">
        <div class="row">
            <div class="col-md-8">
                <h1 class="display-4"><i class="fas fa-fire"></i> Пиролиз Мониторинг</h1>
                <p class="lead">Комплексная система контроля и анализа пиролизных установок по переработке пластика</p>
                <hr class="my-4">
                <p>Мониторинг в реальном времени, аналитика процессов и расчет ключевых показателей эффективности</p>
                <a class="btn btn-light btn-lg" href="analytics.php" role="button">
                    <i class="fas fa-calculator"></i> Начать расчет
                </a>
            </div>
            <div class="col-md-4 text-center">
                <i class="fas fa-industry fa-10x opacity-50"></i>
            </div>
        </div>
    </div>

    <!-- Быстрые действия -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center h-100">
                <div class="card-body">
                    <i class="fas fa-tachometer-alt fa-3x text-primary mb-3"></i>
                    <h5>Дашборд</h5>
                    <p class="text-muted">Обзор показателей установки</p>
                    <a href="dashboard.php" class="btn btn-outline-primary">Перейти</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center h-100">
                <div class="card-body">
                    <i class="fas fa-chart-line fa-3x text-success mb-3"></i>
                    <h5>Данные онлайн</h5>
                    <p class="text-muted">Графики в реальном времени</p>
                    <a href="live_data.php" class="btn btn-outline-success">Перейти</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center h-100">
                <div class="card-body">
                    <i class="fas fa-calculator fa-3x text-info mb-3"></i>
                    <h5>Аналитика</h5>
                    <p class="text-muted">Расчет параметров пиролиза</p>
                    <a href="analytics.php" class="btn btn-outline-info">Перейти</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center h-100">
                <div class="card-body">
                    <i class="fas fa-bell fa-3x text-warning mb-3"></i>
                    <h5>Оповещения</h5>
                    <p class="text-muted">Система уведомлений</p>
                    <a href="alerts.php" class="btn btn-outline-warning">Перейти</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Последние данные -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-database"></i> Последние показания</h5>
                    <a href="live_data.php" class="btn btn-sm btn-outline-primary">Все данные</a>
                </div>
                <div class="card-body">
                    <?php if (!empty($latest_data)): ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Реактор</th>
                                        <th>Параметр</th>
                                        <th>Значение</th>
                                        <th>Время</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($latest_data as $data): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($data['reactor_name'] ?? 'Реактор №1') ?></td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                <?= htmlspecialchars($data['parameter_name']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <strong><?= htmlspecialchars($data['parameter_value']) ?></strong>
                                            <?= $data['parameter_name'] == 'temperature' ? '°C' : '' ?>
                                            <?= $data['parameter_name'] == 'pressure' ? 'бар' : '' ?>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                <?= date('H:i', strtotime($data['timestamp'])) ?>
                                            </small>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-database fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Нет данных для отображения</p>
                            <a href="live_data.php" class="btn btn-primary">Начать мониторинг</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Боковая панель -->
        <div class="col-md-4">
            <!-- Быстрый расчет -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-bolt"></i> Быстрый расчет</h5>
                </div>
                <div class="card-body">
                    <p class="card-text">Рассчитайте параметры пиролиза для вашего сырья</p>
                    <a href="analytics.php" class="btn btn-success w-100">
                        <i class="fas fa-calculator"></i> Калькулятор пиролиза
                    </a>
                </div>
            </div>

            <!-- Последние расчеты -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-history"></i> Последние расчеты</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($recent_calculations)): ?>
                        <?php foreach($recent_calculations as $calc): ?>
                        <div class="border-start border-3 border-primary ps-3 mb-3">
                            <div class="d-flex justify-content-between">
                                <strong><?= htmlspecialchars($calc['plastic_type']) ?></strong>
                                <small class="text-muted"><?= round($calc['mass_kg']) ?> кг</small>
                            </div>
                            <div class="small text-muted">
                                Газ: <?= round($calc['gas_volume_m3'], 1) ?> м³ · 
                                Эфф.: <?= round($calc['efficiency_percentage']) ?>%
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <a href="analytics.php" class="btn btn-outline-primary btn-sm w-100">Все расчеты</a>
                    <?php else: ?>
                        <p class="text-muted text-center">Расчеты отсутствуют</p>
                        <a href="analytics.php" class="btn btn-outline-primary btn-sm w-100">Создать расчет</a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Статус системы -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> Статус системы</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>База данных</span>
                        <span class="badge bg-success">Online</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>API расчетов</span>
                        <span class="badge bg-success">Active</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Мониторинг</span>
                        <span class="badge bg-warning">Testing</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>