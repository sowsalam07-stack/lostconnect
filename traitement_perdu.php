<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'];
    $location = $_POST['location'];
    $date = $_POST['date'];
    $description = $_POST['description'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];

    if (strlen($description) < 20) {
        die("La description doit contenir au moins 20 caractères.");
    }

    $stmt = $pdo->prepare("INSERT INTO lost_items (type, location, date_lost, description, owner_name, owner_phone) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$type, $location, $date, $description, $name, $phone]);

    // Redirection vers la page de paiement
    $last_id = $pdo->lastInsertId();
    header("Location: paiement.php?item_id=" . $last_id);
    exit;
}
?>