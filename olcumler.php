<?php
session_start();
require_once 'config.php';

// Kullanıcı girişi kontrolü
if (!isset($_SESSION['kullanici_id'])) {
    header("Location: login.php");
    exit();
}

// Kullanıcının tüm ölçümlerini al
try {
    $stmt = $conn->prepare("
        SELECT 
            o.*,
            k.cinsiyet,
            CASE 
                WHEN k.cinsiyet = 'erkek' THEN (o.boy - 100) - ((o.boy - 100) * 0.10)
                ELSE (o.boy - 100) - ((o.boy - 100) * 0.15)
            END as ideal_kilo
        FROM olcumler o
        INNER JOIN kullanicilar k ON k.id = o.kullanici_id
        WHERE o.kullanici_id = :kullanici_id 
        ORDER BY o.olcum_tarihi DESC
    ");
    $stmt->execute([':kullanici_id' => $_SESSION['kullanici_id']]);
    $olcumler = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    error_log("Ölçüm alma hatası: " . $e->getMessage());
    $olcumler = [];
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ölçüm Geçmişi - Fitness Rehberi</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!-- Navigasyon Menüsü -->
    <header>
        <nav>
            <div class="logo">Fitness Rehberi</div>
            <ul>
                <li><a href="index.php">Ana Sayfa</a></li>
                <li><a href="olcumler.php">Ölçümler</a></li>
                <li><a href="programlar.php">Programlar</a></li>
                <li><a href="beslenme.php">Beslenme</a></li>
                <li><a href="mentorler.php">Mentorlar</a></li>
                <li><a href="raporlar.php">Raporlarım</a></li>
                <li><a href="rozetler.php">Rozetlerim</a></li>
                <li><a href="logout.php">Çıkış Yap</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h1>Ölçüm Geçmişi</h1>

        <?php if (!empty($olcumler)): ?>
        <div class="olcumler-container">
            <div class="olcum-grid">
                <?php foreach ($olcumler as $olcum): ?>
                <div class="olcum-card">
                    <div class="olcum-tarih">
                        <?php echo date('d.m.Y H:i', strtotime($olcum['olcum_tarihi'])); ?>
                    </div>
                    <div class="olcum-detay">
                        <div class="olcum-item">
                            <span class="etiket">Boy:</span>
                            <span class="deger"><?php echo $olcum['boy']; ?> cm</span>
                        </div>
                        <div class="olcum-item">
                            <span class="etiket">Kilo:</span>
                            <span class="deger"><?php echo $olcum['kilo']; ?> kg</span>
                        </div>
                        <div class="olcum-item">
                            <span class="etiket">İdeal Kilo:</span>
                            <span class="deger"><?php echo number_format($olcum['ideal_kilo'], 1); ?> kg</span>
                        </div>
                        <div class="olcum-item">
                            <span class="etiket">Kilo Durumu:</span>
                            <span class="deger <?php 
                                $kilo_farki = $olcum['kilo'] - $olcum['ideal_kilo'];
                                if (abs($kilo_farki) <= 2) echo 'durum-ideal';
                                elseif ($kilo_farki > 2) echo 'durum-fazla';
                                else echo 'durum-az';
                            ?>">
                                <?php
                                if (abs($kilo_farki) <= 2) {
                                    echo "İdeal kilonuzdasınız";
                                } elseif ($kilo_farki > 2) {
                                    echo number_format(abs($kilo_farki), 1) . " kg fazlanız var";
                                } else {
                                    echo number_format(abs($kilo_farki), 1) . " kg eksik";
                                }
                                ?>
                            </span>
                        </div>
                        <div class="olcum-item">
                            <span class="etiket">VKİ:</span>
                            <span class="deger"><?php echo number_format($olcum['vki'], 1); ?></span>
                        </div>
                        <div class="olcum-item">
                            <span class="etiket">Günlük Kalori:</span>
                            <span class="deger"><?php echo round($olcum['gunluk_kalori']); ?> kcal</span>
                        </div>
                        <div class="olcum-item">
                            <span class="etiket">Hedef:</span>
                            <span class="deger">
                                <?php
                                switch($olcum['hedef']) {
                                    case 'kilo-verme':
                                        echo 'Kilo Vermek';
                                        break;
                                    case 'kilo-alma':
                                        echo 'Kilo Almak';
                                        break;
                                    case 'kas-kazanma':
                                        echo 'Kas Kazanmak';
                                        break;
                                }
                                ?>
                            </span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php else: ?>
        <div class="alert alert-info">
            Henüz hiç ölçüm kaydınız bulunmuyor. Ana sayfadan yeni ölçüm ekleyebilirsiniz.
        </div>
        <?php endif; ?>
    </div>
</body>
</html> 