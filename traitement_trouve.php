<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'];
    $location = $_POST['location'];
    $date = $_POST['date'];
    $description = $_POST['description'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];

    // Gestion de l'upload d'image
    $image_path = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        $image_name = time() . '_' . basename($_FILES['image']['name']);
        $image_path = $upload_dir . $image_name;
        
        move_uploaded_file($_FILES['image']['tmp_name'], $image_path);
    }

    $stmt = $pdo->prepare("INSERT INTO found_items (type, location, date_found, description, finder_name, finder_phone, image_path) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$type, $location, $date, $description, $name, $phone, $image_path]);

    echo "<script>alert('Merci ! Votre signalement a été enregistré.'); window.location.href = 'index.html';</script>";
}
?>