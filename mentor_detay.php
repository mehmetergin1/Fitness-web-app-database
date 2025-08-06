<?php
require_once 'config.php';
session_start();

// Oturum kontrolü
if (!isset($_SESSION['kullanici_id'])) {
    header('Location: login.php');
    exit;
}

// Mentor ID kontrolü
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: mentorler.php');
    exit;
}

$mentor_id = $_GET['id'];
$kullanici_id = $_SESSION['kullanici_id'];

// Mentor bilgilerini getir
$sql = "SELECT * FROM mentorler WHERE id = :mentor_id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':mentor_id', $mentor_id, PDO::PARAM_INT);
$stmt->execute();
$mentor = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$mentor) {
    header('Location: mentorler.php');
    exit;
}

// Randevu işleme
$randevu_mesaji = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['randevu_al'])) {
    $randevu_tarihi = $_POST['tarih'] . ' ' . $_POST['saat'] . ':00';
    $notlar = $_POST['notlar'];
    
    // Geçmiş tarih kontrolü
    if (strtotime($randevu_tarihi) < time()) {
        $randevu_mesaji = '<div class="alert alert-danger">Geçmiş bir tarih için randevu oluşturamazsınız.</div>';
    } else {
        // Randevu çakışması kontrolü
        $sql_kontrol = "SELECT * FROM mentor_randevulari WHERE mentor_id = :mentor_id AND randevu_tarihi = :randevu_tarihi AND durum != 'iptal_edildi'";
        $stmt_kontrol = $conn->prepare($sql_kontrol);
        $stmt_kontrol->bindParam(':mentor_id', $mentor_id, PDO::PARAM_INT);
        $stmt_kontrol->bindParam(':randevu_tarihi', $randevu_tarihi);
        $stmt_kontrol->execute();
        
        if ($stmt_kontrol->rowCount() > 0) {
            $randevu_mesaji = '<div class="alert alert-danger">Bu tarih ve saat için randevu dolu. Lütfen başka bir zaman seçin.</div>';
        } else {
            // Randevu oluştur
            $sql_ekle = "INSERT INTO mentor_randevulari (mentor_id, kullanici_id, randevu_tarihi, notlar) VALUES (:mentor_id, :kullanici_id, :randevu_tarihi, :notlar)";
            $stmt_ekle = $conn->prepare($sql_ekle);
            $stmt_ekle->bindParam(':mentor_id', $mentor_id, PDO::PARAM_INT);
            $stmt_ekle->bindParam(':kullanici_id', $kullanici_id, PDO::PARAM_INT);
            $stmt_ekle->bindParam(':randevu_tarihi', $randevu_tarihi);
            $stmt_ekle->bindParam(':notlar', $notlar);
            
            if ($stmt_ekle->execute()) {
                $randevu_mesaji = '<div class="alert alert-success">Randevunuz başarıyla oluşturuldu. Mentor tarafından onaylandıktan sonra aktif olacaktır.</div>';
            } else {
                $randevu_mesaji = '<div class="alert alert-danger">Randevu oluşturulurken bir hata oluştu.</div>';
            }
        }
    }
}

// Mevcut randevuları getir
$sql_randevular = "SELECT * FROM mentor_randevulari WHERE kullanici_id = :kullanici_id AND mentor_id = :mentor_id ORDER BY randevu_tarihi DESC";
$stmt_randevular = $conn->prepare($sql_randevular);
$stmt_randevular->bindParam(':kullanici_id', $kullanici_id, PDO::PARAM_INT);
$stmt_randevular->bindParam(':mentor_id', $mentor_id, PDO::PARAM_INT);
$stmt_randevular->execute();
$randevular = $stmt_randevular->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mentor: <?php echo $mentor['ad_soyad']; ?> - Fitness Web</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Mentor Detayları</h1>
            <nav>
                <ul>
                    <li><a href="index.php">Ana Sayfa</a></li>
                    <li><a href="mentorler.php">Mentorlar</a></li>
                    <li><a href="raporlar.php">Raporlarım</a></li>
                    <li><a href="logout.php">Çıkış Yap</a></li>
                </ul>
            </nav>
        </header>

        <section class="mentor-detail">
            <div class="mentor-profile">
                <div class="mentor-photo large">
                    <?php if (!empty($mentor['profil_fotografi'])): ?>
                        <img src="<?php echo $mentor['profil_fotografi']; ?>" alt="<?php echo $mentor['ad_soyad']; ?>">
                    <?php else: ?>
                        <img src="img/default-profile.png" alt="Default Profile">
                    <?php endif; ?>
                </div>
                <div class="mentor-info-detailed">
                    <h2><?php echo $mentor['ad_soyad']; ?></h2>
                    <p class="mentor-title large"><?php echo $mentor['uzmanlik_alani']; ?> Uzmanı</p>
                    <p><strong>Deneyim:</strong> <?php echo $mentor['deneyim_yili']; ?> yıl</p>
                    <p><strong>Fiyat Kategori:</strong> <span class="price-category <?php echo strtolower($mentor['fiyat_kategori']); ?>"><?php echo ucfirst($mentor['fiyat_kategori']); ?></span></p>
                    <p><strong>Aylık Ücret:</strong> <?php echo $mentor['aylik_ucret']; ?> ₺</p>
                    
                    <div class="mentor-bio">
                        <h3>Biyografi</h3>
                        <p><?php echo nl2br($mentor['biografisi']); ?></p>
                    </div>
                    
                    <?php if (!empty($mentor['sertifikalar'])): ?>
                    <div class="mentor-certificates">
                        <h3>Sertifikalar ve Belgeler</h3>
                        <p><?php echo nl2br($mentor['sertifikalar']); ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        
        <section class="randevu-form">
            <h2>Randevu Oluştur</h2>
            <?php echo $randevu_mesaji; ?>
            
            <form method="post" action="">
                <div class="form-group">
                    <label for="tarih">Randevu Tarihi:</label>
                    <input type="date" id="tarih" name="tarih" required min="<?php echo date('Y-m-d'); ?>">
                </div>
                
                <div class="form-group">
                    <label for="saat">Randevu Saati:</label>
                    <select id="saat" name="saat" required>
                        <?php
                        // Saat 09:00'dan 18:00'a kadar
                        for ($saat = 9; $saat < 18; $saat++) {
                            $saat_format = sprintf("%02d:00", $saat);
                            echo "<option value=\"$saat_format\">$saat_format</option>";
                        }
                        ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="notlar">Notlar (Hedefiniz, özel durumlarınız vb.):</label>
                    <textarea id="notlar" name="notlar" rows="4"></textarea>
                </div>
                
                <button type="submit" name="randevu_al" class="btn btn-primary">Randevu Oluştur</button>
            </form>
        </section>
        
        <section class="randevularim">
            <h2>Randevularım</h2>
            
            <?php if ($randevular && count($randevular) > 0): ?>
                <table class="randevu-table">
                    <thead>
                        <tr>
                            <th>Tarih</th>
                            <th>Saat</th>
                            <th>Durum</th>
                            <th>Notlar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($randevular as $randevu): ?>
                            <tr>
                                <td><?php echo date('d.m.Y', strtotime($randevu['randevu_tarihi'])); ?></td>
                                <td><?php echo date('H:i', strtotime($randevu['randevu_tarihi'])); ?></td>
                                <td>
                                    <?php
                                    $durum_class = '';
                                    switch ($randevu['durum']) {
                                        case 'beklemede':
                                            $durum_class = 'waiting';
                                            $durum_text = 'Beklemede';
                                            break;
                                        case 'onaylandi':
                                            $durum_class = 'approved';
                                            $durum_text = 'Onaylandı';
                                            break;
                                        case 'iptal_edildi':
                                            $durum_class = 'cancelled';
                                            $durum_text = 'İptal Edildi';
                                            break;
                                        case 'tamamlandi':
                                            $durum_class = 'completed';
                                            $durum_text = 'Tamamlandı';
                                            break;
                                    }
                                    ?>
                                    <span class="status <?php echo $durum_class; ?>"><?php echo $durum_text; ?></span>
                                </td>
                                <td><?php echo nl2br($randevu['notlar']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Bu mentorla henüz bir randevunuz bulunmuyor.</p>
            <?php endif; ?>
        </section>

        <footer>
            <p>&copy; 2024 Fitness Web Uygulaması</p>
        </footer>
    </div>
</body>
</html> 