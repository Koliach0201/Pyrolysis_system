<?php
include 'includes/header.php';
?>

<div class="container">
    <h1><i class="fas fa-bell"></i> Система оповещений</h1>
    
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i> Модуль оповещений подключится к данным с датчиков.
        <a href="analytics.php" class="alert-link">Протестировать расчеты</a>
    </div>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-warning">
                    <h5>Активные предупреждения</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Повышенная температура</strong><br>
                        Реактор №1: 485°C при норме до 480°C
                    </div>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Техобслуживание</strong><br>
                        Запланировано на 15.12.2023
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success">
                    <h5>История оповещений</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">Нет исторических данных</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>