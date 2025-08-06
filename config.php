<?php
// Hata raporlamayı etkinleştir
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$servername = "localhost";
$username = "root";  // Veritabanı kullanıcı adınız
$password = "";      // Veritabanı şifreniz
$dbname = "fitness_db";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    // PDO hata modunu ayarla
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<!-- Veritabanı bağlantısı başarılı -->";
    
    // Veritabanı bağlantısını test et
    $test_query = $conn->query("SELECT 1");
    if ($test_query) {
        echo "<!-- Veritabanı sorguları çalışıyor -->";
    }
} catch(PDOException $e) {
    echo "Bağlantı hatası: " . $e->getMessage();
    die();
}
?> 