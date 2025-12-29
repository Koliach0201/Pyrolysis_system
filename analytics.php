<?php
// Простая версия без сложных вычислений для тестирования
include 'includes/header.php';

// Обработка формы
$results = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $plastic_type = $_POST['plastic_type'] ?? '';
    $moisture = floatval($_POST['moisture'] ?? 0);
    $mass = floatval($_POST['mass'] ?? 0);
    $temperature = floatval($_POST['temperature'] ?? 0);
    
    // Простые расчеты для демонстрации
    if ($plastic_type && $mass > 0 && $temperature >= 300 && $temperature <= 600) {
        // Базовые коэффициенты
        $gas_coef = 0.65;
        $carbon_coef = 0.12;
        $liquid_coef = 0.23;
        
        // Корректировка на температуру
        $temp_factor = 1.0;
        if ($temperature < 400) $temp_factor = 0.9;
        if ($temperature > 500) $temp_factor = 1.1;
        
        // Расчет результатов
        $results = [
            'processing_time' => round($mass * 0.8 * (1 + $moisture/100), 2),
            'gas_volume' => round($mass * $gas_coef * $temp_factor / 0.7, 4),
            'carbon_residue' => round($mass * $carbon_coef, 4),
            'liquid_fraction' => round($mass * $liquid_coef, 4),
            'efficiency' => min(95, 80 + ($temperature - 350) / 5)
        ];
    } else {
        $error = "Проверьте правильность введенных данных";
    }
}
?>

<div class="container">
    <h1><i class="fas fa-calculator"></i> Аналитика пиролизной установки</h1>
    <p class="lead">Расчет ключевых показателей процесса переработки пластика</p>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5><i class="fas fa-calculator"></i> Калькулятор пиролиза </h5>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Тип пластика:</label>
                            <select name="plastic_type" class="form-select" required>
                                <option value="">Выберите тип пластика</option>
                                <option value="PE" <?= ($_POST['plastic_type'] ?? '') == 'PE' ? 'selected' : '' ?>>Полиэтилен (PE)</option>
                                <option value="PET" <?= ($_POST['plastic_type'] ?? '') == 'PET' ? 'selected' : '' ?>>ПЭТ (PET)</option>
                                <option value="PP" <?= ($_POST['plastic_type'] ?? '') == 'PP' ? 'selected' : '' ?>>Полипропилен (PP)</option>
                                <option value="PS" <?= ($_POST['plastic_type'] ?? '') == 'PS' ? 'selected' : '' ?>>Полистирол (PS)</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Влажность пластика (%):</label>
                            <input type="range" name="moisture" class="form-range" min="0" max="20" step="0.5" 
                                   value="<?= htmlspecialchars($_POST['moisture'] ?? '5') ?>" 
                                   oninput="this.nextElementSibling.value = this.value + '%'">
                            <output><?= htmlspecialchars($_POST['moisture'] ?? '5') ?>%</output>
                            <div class="form-text">Допустимый диапазон: 0-20%</div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Масса пластика (кг):</label>
                            <input type="number" name="mass" class="form-control" 
                                   min="1" max="10000" step="0.1" 
                                   value="<?= htmlspecialchars($_POST['mass'] ?? '100') ?>" required>
                            <div class="form-text">Рекомендуется: 50-1000 кг</div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Температура пиролиза (°C):</label>
                            <input type="number" name="temperature" class="form-control" 
                                   min="300" max="600" step="1" 
                                   value="<?= htmlspecialchars($_POST['temperature'] ?? '450') ?>" required>
                            <div class="form-text">Оптимальный диапазон: 400-500°C</div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-calculator"></i> Рассчитать параметры
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="card mt-4">
                <div class="card-header">
                    <h5><i class="fas fa-lightbulb"></i> Рекомендации</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check text-success"></i> Поддерживайте температуру в оптимальном диапазоне</li>
                        <li><i class="fas fa-check text-success"></i> Снижайте влажность сырья для увеличения выхода газа</li>
                        <li><i class="fas fa-check text-success"></i> Контролируйте равномерность нагрева</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <?php if ($results): ?>
            <div class="card calculation-result">
                <div class="card-header bg-success text-white">
                    <h5><i class="fas fa-chart-bar"></i> Результаты расчета</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6 mb-3">
                            <div class="stat-card p-3 bg-white rounded text-dark">
                                <i class="fas fa-clock fa-2x text-primary mb-2"></i><br>
                                <strong>Время переработки</strong><br>
                                <span class="h4 text-primary"><?= $results['processing_time'] ?> мин</span>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="stat-card p-3 bg-white rounded text-dark">
                                <i class="fas fa-wind fa-2x text-success mb-2"></i><br>
                                <strong>Объем пиролизного газа</strong><br>
                                <span class="h4 text-success"><?= $results['gas_volume'] ?> м³</span>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="stat-card p-3 bg-white rounded text-dark">
                                <i class="fas fa-mountain fa-2x text-warning mb-2"></i><br>
                                <strong>Углеродный остаток</strong><br>
                                <span class="h4 text-warning"><?= $results['carbon_residue'] ?> кг</span>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="stat-card p-3 bg-white rounded text-dark">
                                <i class="fas fa-tint fa-2x text-info mb-2"></i><br>
                                <strong>Жидкая фракция</strong><br>
                                <span class="h4 text-info"><?= $results['liquid_fraction'] ?> кг</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4 p-3 bg-light rounded text-dark">
                        <h6>Эффективность процесса: 
                            <span class="badge bg-<?= $results['efficiency'] > 90 ? 'success' : ($results['efficiency'] > 80 ? 'warning' : 'danger') ?>">
                                <?= round($results['efficiency'], 1) ?>%
                            </span>
                        </h6>
                        <div class="progress mt-2">
                            <div class="progress-bar progress-bar-striped bg-success" 
                                 style="width: <?= $results['efficiency'] ?>%">
                                <?= round($results['efficiency'], 1) ?>%
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-info-circle"></i> Информация о расчетах</h5>
                </div>
                <div class="card-body">
                    <p>Для получения расчетов заполните форму параметров пиролиза.</p>
                    
                    <h6>Оптимальные параметры:</h6>
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Тип пластика</th>
                                <th>Температура</th>
                                <th>Выход газа</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>PE</td>
                                <td>400-500°C</td>
                                <td>~65%</td>
                            </tr>
                            <tr>
                                <td>PET</td>
                                <td>450-550°C</td>
                                <td>~55%</td>
                            </tr>
                            <tr>
                                <td>PP</td>
                                <td>380-480°C</td>
                                <td>~70%</td>
                            </tr>
                            <tr>
                                <td>PS</td>
                                <td>350-450°C</td>
                                <td>~60%</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>