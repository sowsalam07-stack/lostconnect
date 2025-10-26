<?php
// test_mysql.php
$host = '127.0.0.1';
$username = 'root';
$password = '';
$port = 3306;

try {
    $pdo = new PDO("mysql:host=$host;port=$port;charset=utf8", $username, $password);
    echo "🎉 MySQL est bien démarré !";
} catch(PDOException $e) {
    echo "❌ Problème MySQL : " . $e->getMessage();
    echo "<br>🔍 Vérifie que MySQL est VERT dans XAMPP";
}
?>