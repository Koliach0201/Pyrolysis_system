<?php
class SensorData {
    private $db;
    
    public function __construct($database) {
        $this->db = $database->getConnection();
    }
    
    // Добавление данных с датчиков
    public function addData($reactor_id, $parameter_name, $parameter_value) {
        $query = "INSERT INTO sensor_data (reactor_id, parameter_name, parameter_value) 
                  VALUES (:reactor_id, :parameter_name, :parameter_value)";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":reactor_id", $reactor_id);
        $stmt->bindParam(":parameter_name", $parameter_name);
        $stmt->bindParam(":parameter_value", $parameter_value);
        
        return $stmt->execute();
    }
    
    // Получение последних данных
    public function getLatestData($reactor_id = null, $limit = 10) {
        $query = "SELECT sd.*, r.name as reactor_name 
                  FROM sensor_data sd 
                  JOIN reactors r ON sd.reactor_id = r.id";
        
        if ($reactor_id) {
            $query .= " WHERE sd.reactor_id = :reactor_id";
        }
        
        $query .= " ORDER BY sd.timestamp DESC LIMIT :limit";
        
        $stmt = $this->db->prepare($query);
        
        if ($reactor_id) {
            $stmt->bindParam(":reactor_id", $reactor_id);
        }
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Получение данных для графиков
    public function getDataForChart($reactor_id, $parameter_name, $hours = 24) {
        $query = "SELECT parameter_value, timestamp 
                  FROM sensor_data 
                  WHERE reactor_id = :reactor_id 
                  AND parameter_name = :parameter_name 
                  AND timestamp >= DATE_SUB(NOW(), INTERVAL :hours HOUR)
                  ORDER BY timestamp ASC";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":reactor_id", $reactor_id);
        $stmt->bindParam(":parameter_name", $parameter_name);
        $stmt->bindParam(":hours", $hours, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Получение статистики
    public function getStatistics($reactor_id, $parameter_name, $period = '1 DAY') {
        $query = "SELECT 
                    AVG(parameter_value) as avg_value,
                    MAX(parameter_value) as max_value,
                    MIN(parameter_value) as min_value,
                    COUNT(*) as readings_count
                  FROM sensor_data 
                  WHERE reactor_id = :reactor_id 
                  AND parameter_name = :parameter_name 
                  AND timestamp >= DATE_SUB(NOW(), INTERVAL $period)";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":reactor_id", $reactor_id);
        $stmt->bindParam(":parameter_name", $parameter_name);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>