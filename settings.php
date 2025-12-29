<?php
require_once 'includes/header.php';
?>

<div class="container">
    <h1><i class="fas fa-cog"></i> Настройки системы</h1>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Настройки пользователя</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Имя пользователя</label>
                        <input type="text" class="form-control" value="Оператор" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Уровень доступа</label>
                        <input type="text" class="form-control" value="Оператор" readonly>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Быстрые ссылки</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="analytics.php" class="btn btn-outline-primary">
                            <i class="fas fa-calculator"></i> Калькулятор аналитики
                        </a>
                        <a href="dashboard.php" class="btn btn-outline-success">
                            <i class="fas fa-tachometer-alt"></i> Основной дашборд
                        </a>
                        <a href="live_data.php" class="btn btn-outline-info">
                            <i class="fas fa-chart-line"></i> Данные в реальном времени
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>