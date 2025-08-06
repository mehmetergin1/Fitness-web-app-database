<?php
require_once 'config.php';

// SQL dosyasını oku
$sql_content = file_get_contents('mentor_tables.sql');

// SQL komutlarını ayır
$commands = explode(';', $sql_content);

// Her SQL komutunu çalıştır
$success = 0;
$errors = [];

try {
    foreach ($commands as $command) {
        $command = trim($command);
        if (!empty($command)) {
            $conn->exec($command);
            $success++;
        }
    }
    
    echo "<h2>SQL Import Başarılı</h2>";
    echo "<p>{$success} sorgu başarıyla çalıştırıldı.</p>";
    echo "<p><a href='mentorler.php'>Mentorler sayfasına git</a></p>";
} catch (PDOException $e) {
    echo "<h2>SQL Import Hatası</h2>";
    echo "<p>Hata: " . $e->getMessage() . "</p>";
}
?> 