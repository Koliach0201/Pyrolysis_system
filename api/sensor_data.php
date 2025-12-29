<?php
require_once '../config/database.php';
require_once '../classes/Database.php';
require_once '../classes/SensorData.php';
require_once '../classes/AlertSystem.php';

header('Content-Type: application/json');

$database = new Database();
$sensorData = new SensorData($database);
$alertSystem = new AlertSystem($database);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($input['reactor_id']) || !isset($input['parameter_name']) || !isset($input['parameter_value'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Неверные данные']);
        exit;
    }
    
    $reactor_id = $input['reactor_id'];
    $parameter_name = $input['parameter_name'];
    $parameter_value = $input['parameter_value'];
    
    // Сохраняем данные
    if ($sensorData->addData($reactor_id, $parameter_name, $parameter_value)) {
        // Проверяем пороги
        $alertSystem->checkThresholds($reactor_id, $parameter_name, $parameter_value);
        
        echo json_encode(['success' => true]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Ошибка сохранения данных']);
    }
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Метод не поддерживается']);
}
?>