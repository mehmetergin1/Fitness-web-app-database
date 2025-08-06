<?php
require_once 'config.php';
session_start();

// Oturum kontrolü
if (!isset($_SESSION['kullanici_id'])) {
    header('Location: login.php');
    exit;
}

// Fiyat filtreleme
$fiyat_filtresi = isset($_GET['fiyat']) ? $_GET['fiyat'] : '';
$fiyat_kosulu = '';

if ($fiyat_filtresi) {
    $fiyat_kosulu = "WHERE fiyat_kategori = :fiyat_filtresi";
}

// Mentorleri getir
$sql = "SELECT * FROM mentorler $fiyat_kosulu ORDER BY fiyat_kategori, aylik_ucret";
$stmt = $conn->prepare($sql);

if ($fiyat_filtresi) {
    $stmt->bindParam(':fiyat_filtresi', $fiyat_filtresi);
}

$stmt->execute();
$mentorler = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fitness Mentor Programı</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Fitness Mentorları</h1>
            <nav>
                <ul>
                    <li><a href="index.php">Ana Sayfa</a></li>
                    <li><a href="raporlar.php">Raporlarım</a></li>
                    <li><a href="logout.php">Çıkış Yap</a></li>
                </ul>
            </nav>
        </header>

        <section class="mentor-filtrele">
            <h2>Mentorları Filtrele</h2>
            <div class="filtre-buttons">
                <a href="mentorler.php" class="btn <?php echo $fiyat_filtresi == '' ? 'active' : ''; ?>">Tümü</a>
                <a href="mentorler.php?fiyat=ucuz" class="btn <?php echo $fiyat_filtresi == 'ucuz' ? 'active' : ''; ?>">Ekonomik</a>
                <a href="mentorler.php?fiyat=orta" class="btn <?php echo $fiyat_filtresi == 'orta' ? 'active' : ''; ?>">Standart</a>
                <a href="mentorler.php?fiyat=pahalı" class="btn <?php echo $fiyat_filtresi == 'pahalı' ? 'active' : ''; ?>">Premium</a>
            </div>
        </section>

        <section class="mentor-listesi">
            <h2>Uzman Mentorlarımız</h2>
            
            <div class="mentor-cards">
                <?php 
                if ($mentorler && count($mentorler) > 0) {
                    foreach ($mentorler as $row) {
                        // Fiyat kategorisine göre sınıf atama
                        $fiyat_class = '';
                        switch ($row['fiyat_kategori']) {
                            case 'ucuz':
                                $fiyat_class = 'ekonomik';
                                break;
                            case 'orta':
                                $fiyat_class = 'standart';
                                break;
                            case 'pahalı':
                                $fiyat_class = 'premium';
                                break;
                        }
                ?>
                <div class="mentor-card <?php echo $fiyat_class; ?>">
                    <div class="mentor-photo">
                        <?php if (!empty($row['profil_fotografi'])): ?>
                            <img src="<?php echo $row['profil_fotografi']; ?>" alt="<?php echo $row['ad_soyad']; ?>">
                        <?php else: ?>
                            <img src="img/default-profile.png" alt="Default Profile">
                        <?php endif; ?>
                    </div>
                    <div class="mentor-info">
                        <h3><?php echo $row['ad_soyad']; ?></h3>
                        <p class="mentor-title"><?php echo $row['uzmanlik_alani']; ?> Uzmanı</p>
                        <p class="mentor-experience"><strong>Deneyim:</strong> <?php echo $row['deneyim_yili']; ?> yıl</p>
                        <p class="mentor-price"><strong>Fiyat:</strong> <?php echo $row['aylik_ucret']; ?> ₺/ay</p>
                        <p class="mentor-category <?php echo $fiyat_class; ?>"><?php echo ucfirst($row['fiyat_kategori']); ?> Paket</p>
                        <a href="mentor_detay.php?id=<?php echo $row['id']; ?>" class="btn">Detayları Gör</a>
                    </div>
                </div>
                <?php 
                    }
                } else {
                    echo "<p>Henüz mentor bulunmamaktadır veya seçtiğiniz kriterlere uygun mentor bulunamadı.</p>";
                }
                ?>
            </div>
        </section>

        <footer>
            <p>&copy; 2024 Fitness Web Uygulaması</p>
        </footer>
    </div>
</body>
</html> 