<?php
// reset_database.php
$host = 'localhost';
$dbname = 'lostconnect';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Créer la base si elle n'existe pas
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $dbname");
    $pdo->exec("USE $dbname");
    
    echo "<h2>🔧 Réinitialisation de la base de données</h2>";
    
    // Supprimer les tables existantes
    $tables = ['matches', 'payments', 'found_items', 'lost_items'];
    foreach ($tables as $table) {
        try {
            $pdo->exec("DROP TABLE IF EXISTS $table");
            echo "<p>✅ Table $table supprimée</p>";
        } catch (Exception $e) {
            echo "<p>⚠️ Impossible de supprimer $table : " . $e->getMessage() . "</p>";
        }
    }
    
    // Créer les tables
    $pdo->exec("
        CREATE TABLE lost_items (
            id INT PRIMARY KEY AUTO_INCREMENT,
            type VARCHAR(100),
            location VARCHAR(255),
            date_lost DATE,
            description TEXT,
            owner_name VARCHAR(100),
            owner_phone VARCHAR(20),
            status ENUM('active', 'resolved') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "<p>✅ Table lost_items créée</p>";
    
    $pdo->exec("
        CREATE TABLE found_items (
            id INT PRIMARY KEY AUTO_INCREMENT,
            type VARCHAR(100),
            location VARCHAR(255),
            date_found DATE,
            description TEXT,
            finder_name VARCHAR(100),
            finder_phone VARCHAR(20),
            image_path VARCHAR(255),
            status ENUM('active', 'claimed') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "<p>✅ Table found_items créée</p>";
    
    $pdo->exec("
        CREATE TABLE payments (
            id INT PRIMARY KEY AUTO_INCREMENT,
            lost_item_id INT,
            amount DECIMAL(10,2),
            payment_status ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
            payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "<p>✅ Table payments créée</p>";
    
    $pdo->exec("
        CREATE TABLE matches (
            id INT PRIMARY KEY AUTO_INCREMENT,
            lost_item_id INT,
            found_item_id INT,
            confidence_score INT,
            status ENUM('pending', 'confirmed', 'rejected') DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (lost_item_id) REFERENCES lost_items(id),
            FOREIGN KEY (found_item_id) REFERENCES found_items(id)
        )
    ");
    echo "<p>✅ Table matches créée</p>";
    
    echo "<h3 style='color: green;'>🎉 Base de données réinitialisée avec succès !</h3>";
    echo "<p><a href='index.html'>Retour au site</a></p>";
    
} catch (PDOException $e) {
    die("<h3 style='color: red;'>❌ Erreur : " . $e->getMessage() . "</h3>");
}
?>