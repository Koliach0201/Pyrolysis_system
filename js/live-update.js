class LiveDataUpdater {
    constructor() {
        this.charts = {};
        this.updateInterval = 5000; // 5 секунд
    }
    
    // Регистрация графика для автоматического обновления
    registerChart(chartId, reactorId, parameterName) {
        this.charts[chartId] = { reactorId, parameterName };
        this.updateChart(chartId);
    }
    
    // Обновление данных графика
    async updateChart(chartId) {
        const chartConfig = this.charts[chartId];
        if (!chartConfig) return;
        
        try {
            const response = await fetch(`api/chart_data.php?reactor_id=${chartConfig.reactorId}&parameter=${chartConfig.parameterName}&hours=24`);
            const data = await response.json();
            
            if (data.success && window[chartId]) {
                const chart = window[chartId];
                chart.data.labels = data.labels;
                chart.data.datasets[0].data = data.values;
                chart.update();
            }
        } catch (error) {
            console.error('Ошибка обновления графика:', error);
        }
    }
    
    // Запуск автоматического обновления
    start() {
        setInterval(() => {
            Object.keys(this.charts).forEach(chartId => {
                this.updateChart(chartId);
            });
        }, this.updateInterval);
    }
}

// Инициализация при загрузке страницы
document.addEventListener('DOMContentLoaded', function() {
    const updater = new LiveDataUpdater();
    updater.start();
});