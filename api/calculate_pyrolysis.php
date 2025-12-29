<?php
require_once '../config/database.php';
require_once '../classes/Database.php';
require_once '../classes/PyrolysisCalculator.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

$database = new Database();
$calculator = new PyrolysisCalculator($database);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($input['plastic_type']) || !isset($input['moisture']) || 
        !isset($input['mass']) || !isset($input['temperature'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Не все параметры указаны']);
        exit;
    }
    
    $results = $calculator->calculatePyrolysisMetrics(
        $input['plastic_type'],
        floatval($input['moisture']),
        floatval($input['mass']),
        floatval($input['temperature'])
    );
    
    echo json_encode($results);
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Метод не поддерживается']);
}
?>