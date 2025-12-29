<?php
include 'includes/header.php';
?>

<div class="container">
    <h1><i class="fas fa-chart-line"></i> Данные в реальном времени</h1>
    
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i> Модуль онлайн-мониторинга в разработке.
        <a href="analytics.php" class="alert-link">Перейти к калькулятору аналитики</a>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h5>Графики параметров</h5>
        </div>
        <div class="card-body">
            <canvas id="liveChart" height="100"></canvas>
        </div>
    </div>
</div>

<script>
// Заглушка для графика
const ctx = document.getElementById('liveChart').getContext('2d');
const chart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['00:00', '04:00', '08:00', '12:00', '16:00', '20:00'],
        datasets: [{
            label: 'Температура (°C)',
            data: [420, 450, 480, 460, 440, 430],
            borderColor: 'rgb(255, 99, 132)',
            backgroundColor: 'rgba(255, 99, 132, 0.1)',
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        plugins: {
            title: {
                display: true,
                text: 'Температурный профиль за последние 24 часа'
            }
        }
    }
});
</script>

<?php include 'includes/footer.php'; ?>