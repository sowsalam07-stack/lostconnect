<?php
// config.php
$host = '127.0.0.1';  // Au lieu de 'localhost'
$dbname = 'lostconnect';
$username = 'root';
$password = '';
$port = 3306;  // Ajoute cette ligne

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Connexion à la base de données réussie !";
} catch(PDOException $e) {
    die("❌ Erreur de connexion : " . $e->getMessage());
}
?>