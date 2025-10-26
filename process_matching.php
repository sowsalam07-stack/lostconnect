<?php
require_once 'config.php';
require_once 'matching_engine.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lostItemId = $_POST['lost_item_id'];
    
    $matches = findMatches($lostItemId);
    
    header('Content-Type: application/json');
    echo json_encode(['matches' => $matches]);
    exit;
}
?>