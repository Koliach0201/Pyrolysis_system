<?php
require_once 'includes/header.php';
?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-tachometer-alt"></i> Мониторинг реактора №1</h1>
        <div class="btn-group">
            <a href="analytics.php" class="btn btn-outline-primary">
                <i class="fas fa-calculator"></i> Аналитика
            </a>
            <a href="live_data.php" class="btn btn-outline-success">
                <i class="fas fa-chart-line"></i> Графики
            </a>
        </div>
    </div>

    <!-- Ключевые показатели -->
    <div class="row">
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5>Температура</h5>
                            <h2>450°C</h2>
                            <span>Норма</span>
                        </div>
                        <i class="fas fa-thermometer-half fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5>Давление</h5>
                            <h2>2.8 бар</h2>
                            <span>Стабильно</span>
                        </div>
                        <i class="fas fa-tachometer-alt fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5>Производительность</h5>
                            <h2>85%</h2>
                            <span>Выше среднего</span>
                        </div>
                        <i class="fas fa-chart-line fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5>Газ</h5>
                            <h2>65 м³</h2>
                            <span>За смену</span>
                        </div>
                        <i class="fas fa-wind fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Навигационные карточки -->
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="fas fa-calculator fa-4x text-primary mb-3"></i>
                    <h5>Калькулятор пиролиза</h5>
                    <p>Расчет параметров переработки пластика</p>
                    <a href="analytics.php" class="btn btn-primary">Перейти</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="fas fa-chart-line fa-4x text-success mb-3"></i>
                    <h5>Графики онлайн</h5>
                    <p>Мониторинг в реальном времени</p>
                    <a href="live_data.php" class="btn btn-success">Перейти</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="fas fa-bell fa-4x text-warning mb-3"></i>
                    <h5>Система оповещений</h5>
                    <p>Уведомления о критических состояниях</p>
                    <a href="alerts.php" class="btn btn-warning">Перейти</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>