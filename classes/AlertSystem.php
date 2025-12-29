<?php
class AlertSystem {
    private $db;
    
    public function __construct($database) {
        $this->db = $database->getConnection();
    }
    
    // Проверка данных и создание оповещений
    public function checkThresholds($reactor_id, $parameter_name, $parameter_value) {
        $query = "SELECT min_value, max_value FROM threshold_settings WHERE parameter_name = :parameter_name";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":parameter_name", $parameter_name);
        $stmt->execute();
        
        $threshold = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$threshold) return false;
        
        $alert_type = null;
        $message = "";
        
        if ($parameter_value < $threshold['min_value']) {
            $alert_type = 'critical';
            $message = "Низкое значение $parameter_name: $parameter_value (минимум: {$threshold['min_value']})";
        } elseif ($parameter_value > $threshold['max_value']) {
            $alert_type = 'critical';
            $message = "Высокое значение $parameter_name: $parameter_value (максимум: {$threshold['max_value']})";
        }
        
        if ($alert_type) {
            $this->createAlert($reactor_id, "Превышение порога $parameter_name", $message, $alert_type);
            return true;
        }
        
        return false;
    }
    
    // Создание оповещения
    public function createAlert($reactor_id, $title, $message, $alert_type = 'warning') {
        $query = "INSERT INTO alerts (reactor_id, title, message, alert_type) 
                  VALUES (:reactor_id, :title, :message, :alert_type)";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":reactor_id", $reactor_id);
        $stmt->bindParam(":title", $title);
        $stmt->bindParam(":message", $message);
        $stmt->bindParam(":alert_type", $alert_type);
        
        return $stmt->execute();
    }
    
    // Получение активных оповещений
    public function getActiveAlerts($limit = 10) {
        $query = "SELECT a.*, r.name as reactor_name 
                  FROM alerts a 
                  JOIN reactors r ON a.reactor_id = r.id 
                  WHERE a.is_resolved = FALSE 
                  ORDER BY a.created_at DESC 
                  LIMIT :limit";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>