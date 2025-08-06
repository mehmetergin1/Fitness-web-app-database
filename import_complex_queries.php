<?php
require_once 'config.php';

echo "<h2>Karmaşık SQL Sorgularını İçe Aktarma</h2>";

// SQL dosyasını oku
$sql_content = file_get_contents('complex_queries.sql');

// DELIMITER değişikliklerini işle
$sql_content = str_replace('DELIMITER //', '', $sql_content);
$sql_content = str_replace('DELIMITER ;', '', $sql_content);

// SQL komutlarını ayır (sadece ; ile biten komutları)
$commands = [];
$current_command = '';

$lines = explode("\n", $sql_content);
foreach ($lines as $line) {
    $line = trim($line);
    
    // Yorum satırlarını atla
    if (empty($line) || strpos($line, '--') === 0) {
        continue;
    }
    
    $current_command .= $line . "\n";
    
    // Komut bitti mi kontrol et
    if (substr($line, -1) === ';') {
        $commands[] = trim($current_command);
        $current_command = '';
    }
}

// Her SQL komutunu çalıştır
$success = 0;
$errors = [];
$warnings = [];

try {
    foreach ($commands as $index => $command) {
        $command = trim($command);
        if (!empty($command)) {
            try {
                $conn->exec($command);
                $success++;
                echo "<p style='color: green;'>✓ Sorgu #" . ($index + 1) . " başarıyla çalıştırıldı.</p>";
            } catch (PDOException $e) {
                $error_msg = "Sorgu #" . ($index + 1) . " hatası: " . $e->getMessage();
                $errors[] = $error_msg;
                echo "<p style='color: red;'>✗ " . $error_msg . "</p>";
                
                // Eğer tablo bulunamadı hatası ise uyarı ver
                if (strpos($e->getMessage(), "doesn't exist") !== false) {
                    $warnings[] = "Tablo bulunamadı - önce veritabanı şemasını oluşturun.";
                }
            }
        }
    }
    
    echo "<h3>İçe Aktarma Tamamlandı</h3>";
    echo "<p><strong>Başarılı:</strong> {$success} sorgu</p>";
    echo "<p><strong>Hatalı:</strong> " . count($errors) . " sorgu</p>";
    
    if (!empty($warnings)) {
        echo "<h4>Uyarılar:</h4>";
        foreach ($warnings as $warning) {
            echo "<p style='color: orange;'>⚠ " . $warning . "</p>";
        }
    }
    
    if (count($errors) == 0) {
        echo "<p style='color: green; font-weight: bold;'>Tüm sorgular başarıyla çalıştırıldı!</p>";
    } else {
        echo "<p style='color: orange;'>Bazı sorgular hata verdi. Hataları kontrol edin.</p>";
    }
    
    echo "<p><a href='index.php'>Ana sayfaya dön</a></p>";
    
} catch (Exception $e) {
    echo "<h3>Genel Hata</h3>";
    echo "<p style='color: red;'>Hata: " . $e->getMessage() . "</p>";
}
?> 