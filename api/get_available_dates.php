<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../config/db.php';

if(!isset($_GET['hospital_id']) || empty($_GET['hospital_id'])) {
    echo json_encode(['error' => 'No hospital selected', 'success' => false]);
    exit();
}

$hospital_id = $_GET['hospital_id'];

try {
    $stmt = $pdo->prepare("SELECT available_date, max_slots, booked_slots, 
                           (max_slots - booked_slots) as available_slots 
                           FROM available_dates 
                           WHERE hospital_id = ? 
                           AND available_date >= CURDATE() 
                           AND status = 'active'
                           ORDER BY available_date");
    $stmt->execute([$hospital_id]);
    $dates = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode(['success' => true, 'data' => $dates]);
} catch(PDOException $e) {
    echo json_encode(['error' => $e->getMessage(), 'success' => false]);
}
?>