<?php
require_once 'config.php';

echo "<!DOCTYPE html>
<html lang='tr'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Güvenli SQL İçe Aktarma</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .step { margin: 20px 0; padding: 15px; border-left: 4px solid #007cba; background: #f8f9fa; }
        .success { color: #28a745; font-weight: bold; }
        .error { color: #dc3545; font-weight: bold; }
        .warning { color: #ffc107; font-weight: bold; }
        .info { color: #17a2b8; }
        .progress { background: #e9ecef; height: 20px; border-radius: 10px; overflow: hidden; margin: 10px 0; }
        .progress-bar { background: #007cba; height: 100%; transition: width 0.3s; }
        button { background: #007cba; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; margin: 5px; }
        button:hover { background: #005a87; }
        .log { background: #f8f9fa; padding: 10px; border-radius: 5px; max-height: 300px; overflow-y: auto; font-family: monospace; font-size: 12px; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🛡️ Güvenli SQL İçe Aktarma</h1>";

// İçe aktarma adımları - Temizlenmiş dosyaları kullan
$steps = [
    'database.sql' => 'Ana Veritabanı Şeması',
    'mentor_tables.sql' => 'Mentor Tabloları',
    'rozetler.sql' => 'Rozet Verileri',
    'complex_queries_clean.sql' => 'Karmaşık Sorgular ve Fonksiyonlar (Temizlenmiş)'
];

$total_steps = count($steps);
$current_step = 0;
$overall_success = 0;
$overall_errors = 0;

echo "<div class='progress'>
    <div class='progress-bar' id='progressBar' style='width: 0%'></div>
</div>";

foreach ($steps as $filename => $description) {
    $current_step++;
    $progress = ($current_step / $total_steps) * 100;
    
    echo "<div class='step'>
        <h3>Adım {$current_step}/{$total_steps}: {$description}</h3>
        <p class='info'>Dosya: {$filename}</p>";
    
    // Dosya var mı kontrol et
    if (!file_exists($filename)) {
        echo "<p class='error'>❌ Dosya bulunamadı: {$filename}</p>";
        $overall_errors++;
        continue;
    }
    
    // SQL dosyasını oku
    $sql_content = file_get_contents($filename);
    
    // DELIMITER değişikliklerini işle
    $sql_content = str_replace('DELIMITER //', '', $sql_content);
    $sql_content = str_replace('DELIMITER ;', '', $sql_content);
    
    // SQL komutlarını ayır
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
    
    // Komutları çalıştır
    $step_success = 0;
    $step_errors = 0;
    $step_log = [];
    
    foreach ($commands as $index => $command) {
        $command = trim($command);
        if (!empty($command)) {
            try {
                $conn->exec($command);
                $step_success++;
                $step_log[] = "✓ Sorgu #" . ($index + 1) . " başarılı";
            } catch (PDOException $e) {
                $step_errors++;
                $error_msg = "✗ Sorgu #" . ($index + 1) . " hatası: " . $e->getMessage();
                $step_log[] = $error_msg;
            }
        }
    }
    
    // Sonuçları göster
    if ($step_errors == 0) {
        echo "<p class='success'>✅ Başarılı: {$step_success} sorgu</p>";
        $overall_success++;
    } else {
        echo "<p class='warning'>⚠️ Kısmi başarı: {$step_success} başarılı, {$step_errors} hatalı</p>";
        $overall_errors++;
    }
    
    // Detaylı log göster
    if (!empty($step_log)) {
        echo "<details>
            <summary>Detaylı Log ({$step_success} başarılı, {$step_errors} hatalı)</summary>
            <div class='log'>";
        foreach ($step_log as $log_entry) {
            $color = (strpos($log_entry, '✓') === 0) ? 'green' : 'red';
            echo "<div style='color: {$color};'>{$log_entry}</div>";
        }
        echo "</div></details>";
    }
    
    echo "</div>";
    
    // Progress bar'ı güncelle
    echo "<script>document.getElementById('progressBar').style.width = '{$progress}%';</script>";
}

// Genel sonuç
echo "<div class='step'>
    <h2>🎯 İçe Aktarma Tamamlandı</h2>
    <p><strong>Toplam Adım:</strong> {$total_steps}</p>
    <p><strong>Başarılı:</strong> <span class='success'>{$overall_success}</span></p>
    <p><strong>Hatalı:</strong> <span class='error'>{$overall_errors}</span></p>";

if ($overall_errors == 0) {
    echo "<p class='success'>🎉 Tüm dosyalar başarıyla içe aktarıldı!</p>";
} else {
    echo "<p class='warning'>⚠️ Bazı dosyalarda hatalar oluştu. Hataları kontrol edin.</p>";
}

echo "<div style='margin-top: 20px;'>
    <button onclick='window.location.href=\"index.php\"'>🏠 Ana Sayfaya Dön</button>
    <button onclick='window.location.href=\"olcumler.php\"'>📊 Ölçümler</button>
    <button onclick='window.location.href=\"mentorler.php\"'>👨‍🏫 Mentorlar</button>
    <button onclick='window.location.reload()'>🔄 Tekrar Dene</button>
</div>
</div>
</div>

<script>
// Progress bar animasyonu
setTimeout(() => {
    document.getElementById('progressBar').style.width = '100%';
}, 500);
</script>
</body>
</html>";
?> 