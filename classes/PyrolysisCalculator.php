<?php
class PyrolysisCalculator {
    private $db;
    
    public function __construct($database) {
        $this->db = $database->getConnection();
    }
    
    /**
     * Расчет ключевых показателей пиролиза
     */
    public function calculatePyrolysisMetrics($plastic_type, $moisture_percentage, $mass_kg, $temperature_celsius) {
        // Валидация входных данных
        if (!$this->validateInput($plastic_type, $moisture_percentage, $mass_kg, $temperature_celsius)) {
            return ['error' => 'Неверные входные данные'];
        }
        
        // Получаем коэффициенты для типа пластика
        $coefficients = $this->getPlasticCoefficients($plastic_type);
        if (!$coefficients) {
            return ['error' => 'Коэффициенты для данного типа пластика не найдены'];
        }
        
        // Расчет показателей
        $results = [
            'processing_time' => $this->calculateProcessingTime($mass_kg, $moisture_percentage, $temperature_celsius, $coefficients),
            'gas_volume' => $this->calculateGasVolume($mass_kg, $moisture_percentage, $temperature_celsius, $coefficients),
            'carbon_residue' => $this->calculateCarbonResidue($mass_kg, $moisture_percentage, $coefficients),
            'liquid_fraction' => $this->calculateLiquidFraction($mass_kg, $moisture_percentage, $coefficients),
            'efficiency' => $this->calculateEfficiency($temperature_celsius, $coefficients),
            'energy_balance' => $this->calculateEnergyBalance($mass_kg, $gas_volume, $temperature_celsius)
        ];
        
        // Сохраняем расчет в базу
        $this->saveCalculation($plastic_type, $moisture_percentage, $mass_kg, $temperature_celsius, $results);
        
        return $results;
    }
    
    /**
     * Валидация входных данных
     */
    private function validateInput($plastic_type, $moisture, $mass, $temperature) {
        $valid_plastics = ['PE', 'PET', 'PP', 'PS'];
        
        if (!in_array($plastic_type, $valid_plastics)) {
            return false;
        }
        
        if ($moisture < 0 || $moisture > 20) { // Влажность 0-20%
            return false;
        }
        
        if ($mass <= 0 || $mass > 10000) { // Масса 0-10000 кг
            return false;
        }
        
        if ($temperature < 300 || $temperature > 600) { // Температура 300-600°C
            return false;
        }
        
        return true;
    }
    
    /**
     * Получение коэффициентов для типа пластика
     */
    private function getPlasticCoefficients($plastic_type) {
        $query = "SELECT * FROM plastic_coefficients WHERE plastic_type = :plastic_type";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":plastic_type", $plastic_type);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Расчет времени переработки (минуты)
     */
    private function calculateProcessingTime($mass_kg, $moisture, $temperature, $coefficients) {
        $base_time = $coefficients['base_processing_time']; // минут на кг
        
        // Влияние массы (нелинейная зависимость)
        $mass_factor = $mass_kg * (1 + log($mass_kg) / 100);
        
        // Влияние влажности (+10% времени на каждые 5% влажности)
        $moisture_factor = 1 + ($moisture / 5) * 0.1;
        
        // Влияние температуры (оптимальный диапазон дает минимальное время)
        $optimal_min = $coefficients['temperature_optimal_min'];
        $optimal_max = $coefficients['temperature_optimal_max'];
        
        if ($temperature >= $optimal_min && $temperature <= $optimal_max) {
            $temp_factor = 1.0; // Оптимальная температура
        } elseif ($temperature < $optimal_min) {
            $temp_factor = 1 + ($optimal_min - $temperature) / 50; // +2% на каждые 10°C ниже оптимума
        } else {
            $temp_factor = 1 + ($temperature - $optimal_max) / 100; // +1% на каждые 10°C выше оптимума
        }
        
        $processing_time = $base_time * $mass_factor * $moisture_factor * $temp_factor;
        
        return round($processing_time, 2);
    }
    
    /**
     * Расчет объема пиролизного газа (м³)
     */
    private function calculateGasVolume($mass_kg, $moisture, $temperature, $coefficients) {
        $base_gas_yield = $coefficients['gas_yield_coef']; // базовый выход газа
        
        // Корректировка на влажность (влажность снижает выход газа)
        $moisture_correction = 1 - ($moisture * 0.02); // -2% на каждый % влажности
        
        // Корректировка на температуру
        $optimal_min = $coefficients['temperature_optimal_min'];
        $optimal_max = $coefficients['temperature_optimal_max'];
        
        if ($temperature >= $optimal_min && $temperature <= $optimal_max) {
            $temp_correction = 1.0;
        } else {
            // Вне оптимального диапазона выход газа снижается
            $deviation = abs($temperature - ($optimal_min + $optimal_max) / 2);
            $temp_correction = 1 - ($deviation * 0.001); // -0.1% на каждый °C отклонения
        }
        
        // Плотность газа ~0.7 кг/м³, но учитываем коэффициент выхода
        $gas_mass = $mass_kg * $base_gas_yield * $moisture_correction * $temp_correction;
        $gas_volume = $gas_mass / 0.7; // Пересчет массы в объем
        
        return round($gas_volume, 4);
    }
    
    /**
     * Расчет углеродного остатка (кг)
     */
    private function calculateCarbonResidue($mass_kg, $moisture, $coefficients) {
        $base_carbon = $coefficients['carbon_yield_coef'];
        
        // Влажность увеличивает углеродный остаток (вода испаряется, оставляя минералы)
        $moisture_addition = $moisture * 0.001; // +0.1% на каждый % влажности
        
        $carbon_residue = $mass_kg * ($base_carbon + $moisture_addition);
        
        return round($carbon_residue, 4);
    }
    
    /**
     * Расчет жидкой фракции (кг)
     */
    private function calculateLiquidFraction($mass_kg, $moisture, $coefficients) {
        $base_liquid = $coefficients['liquid_yield_coef'];
        
        // Влажность частично переходит в жидкую фракцию
        $moisture_contribution = $moisture * 0.005; // 0.5% влажности переходит в жидкость
        
        $liquid_fraction = $mass_kg * ($base_liquid + $moisture_contribution);
        
        return round($liquid_fraction, 4);
    }
    
    /**
     * Расчет эффективности процесса (%)
     */
    private function calculateEfficiency($temperature, $coefficients) {
        $optimal_min = $coefficients['temperature_optimal_min'];
        $optimal_max = $coefficients['temperature_optimal_max'];
        $optimal_center = ($optimal_min + $optimal_max) / 2;
        
        // Максимальная эффективность 95% в оптимальном диапазоне
        if ($temperature >= $optimal_min && $temperature <= $optimal_max) {
            $base_efficiency = 95.0;
            
            // В центре оптимального диапазона эффективность максимальна
            $deviation = abs($temperature - $optimal_center);
            $penalty = $deviation * 0.1; // -0.1% на каждый °C от центра
            
            return max(85, $base_efficiency - $penalty);
        } else {
            // Вне оптимального диапазона эффективность снижается
            $deviation = min(
                abs($temperature - $optimal_min),
                abs($temperature - $optimal_max)
            );
            
            return max(70, 95 - ($deviation * 0.5)); // -0.5% на каждый °C отклонения
        }
    }
    
    /**
     * Расчет энергетического баланса (МДж)
     */
    private function calculateEnergyBalance($mass_kg, $gas_volume, $temperature) {
        // Теплотворная способность пиролизного газа ~40 МДж/м³
        $energy_produced = $gas_volume * 40;
        
        // Энергия на нагрев (удельная теплоемкость пластика ~2.5 кДж/кг·°C)
        $energy_consumed = $mass_kg * 2.5 * $temperature / 1000; // Переводим в МДж
        
        $energy_balance = $energy_produced - $energy_consumed;
        
        return [
            'energy_produced_mj' => round($energy_produced, 2),
            'energy_consumed_mj' => round($energy_consumed, 2),
            'net_energy_mj' => round($energy_balance, 2),
            'energy_ratio' => round($energy_produced / max($energy_consumed, 0.1), 2)
        ];
    }
    
    /**
     * Сохранение расчета в базу
     */
    private function saveCalculation($plastic_type, $moisture, $mass, $temperature, $results) {
        $query = "INSERT INTO pyrolysis_parameters 
                  (plastic_type, moisture_percentage, mass_kg, temperature_celsius, 
                   processing_time_minutes, gas_volume_m3, carbon_residue_kg, 
                   liquid_fraction_kg, efficiency_percentage) 
                  VALUES (:plastic_type, :moisture, :mass, :temperature, 
                          :processing_time, :gas_volume, :carbon_residue, 
                          :liquid_fraction, :efficiency)";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":plastic_type", $plastic_type);
        $stmt->bindParam(":moisture", $moisture);
        $stmt->bindParam(":mass", $mass);
        $stmt->bindParam(":temperature", $temperature);
        $stmt->bindParam(":processing_time", $results['processing_time']);
        $stmt->bindParam(":gas_volume", $results['gas_volume']);
        $stmt->bindParam(":carbon_residue", $results['carbon_residue']);
        $stmt->bindParam(":liquid_fraction", $results['liquid_fraction']);
        $stmt->bindParam(":efficiency", $results['efficiency']);
        
        return $stmt->execute();
    }
    
    /**
     * Получение истории расчетов
     */
    public function getCalculationHistory($limit = 10) {
        $query = "SELECT * FROM pyrolysis_parameters 
                  ORDER BY calculated_at DESC 
                  LIMIT :limit";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Получение статистики по типам пластика
     */
    public function getPlasticStatistics() {
        $query = "SELECT 
                    plastic_type,
                    COUNT(*) as calculations_count,
                    AVG(mass_kg) as avg_mass,
                    AVG(efficiency_percentage) as avg_efficiency,
                    AVG(gas_volume_m3) as avg_gas_volume
                  FROM pyrolysis_parameters 
                  GROUP BY plastic_type";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>