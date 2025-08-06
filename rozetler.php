<?php
require_once 'config.php';
session_start();

// Oturum kontrolü
if (!isset($_SESSION['kullanici_id'])) {
    header('Location: login.php');
    exit;
}

$kullanici_id = $_SESSION['kullanici_id'];

// Kullanıcının rozetlerini getir
$sql = "SELECT r.* FROM rozetler r 
        INNER JOIN kullanici_rozetleri kr ON r.id = kr.rozet_id 
        WHERE kr.kullanici_id = :kullanici_id 
        ORDER BY kr.kazanilma_tarihi DESC";
        
$stmt = $conn->prepare($sql);
$stmt->execute([':kullanici_id' => $kullanici_id]);
$kazanilan_rozetler = $stmt->fetchAll();

// Kullanıcının henüz kazanmadığı rozetleri getir
$sql_kilitli = "SELECT * FROM rozetler 
                WHERE id NOT IN (
                    SELECT rozet_id FROM kullanici_rozetleri 
                    WHERE kullanici_id = :kullanici_id
                )";
$stmt_kilitli = $conn->prepare($sql_kilitli);
$stmt_kilitli->execute([':kullanici_id' => $kullanici_id]);
$kilitli_rozetler = $stmt_kilitli->fetchAll();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rozetlerim - Fitness Web</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .rozet-container {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .rozet-card {
            width: 200px;
            padding: 1.5rem;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            background-color: white;
        }
        
        .rozet-card.kazanildi {
            border-top: 5px solid #27ae60;
        }
        
        .rozet-card.kilitli {
            border-top: 5px solid #95a5a6;
            opacity: 0.7;
        }
        
        .rozet-icon {
            display: inline-block;
            width: 100px;
            height: 100px;
            line-height: 100px;
            font-size: 40px;
            border-radius: 50%;
            margin-bottom: 1rem;
            color: white;
        }
        
        .kazanildi .rozet-icon {
            background-color: #27ae60;
        }
        
        .kilitli .rozet-icon {
            background-color: #95a5a6;
        }
        
        .rozet-card h3 {
            color: #2c3e50;
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
        }
        
        .rozet-card p {
            color: #7f8c8d;
            font-size: 0.9rem;
        }
        
        .rozet-card .tarih {
            margin-top: 1rem;
            font-size: 0.8rem;
            color: #3498db;
            font-weight: bold;
        }
        
        .rozet-kosullar {
            margin-top: 1rem;
            color: #2c3e50;
            font-size: 0.85rem;
            padding-top: 1rem;
            border-top: 1px dashed #eee;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Rozetlerim</h1>
            <nav>
                <ul>
                    <li><a href="index.php">Ana Sayfa</a></li>
                    <li><a href="mentorler.php">Mentorlar</a></li>
                    <li><a href="raporlar.php">Raporlarım</a></li>
                    <li><a href="logout.php">Çıkış Yap</a></li>
                </ul>
            </nav>
        </header>

        <section class="rozet-section">
            <h2>Kazandığım Rozetler</h2>
            
            <div class="rozet-container">
                <?php if (count($kazanilan_rozetler) > 0): ?>
                    <?php foreach($kazanilan_rozetler as $rozet): 
                        $kazanilma_sql = "SELECT kazanilma_tarihi FROM kullanici_rozetleri WHERE kullanici_id = :kullanici_id AND rozet_id = :rozet_id";
                        $kazanilma_stmt = $conn->prepare($kazanilma_sql);
                        $kazanilma_stmt->execute([
                            ':kullanici_id' => $kullanici_id,
                            ':rozet_id' => $rozet['id']
                        ]);
                        $kazanilma_row = $kazanilma_stmt->fetch();
                    ?>
                    <div class="rozet-card kazanildi">
                        <?php if (!empty($rozet['rozet_resmi'])): ?>
                            <img src="<?php echo $rozet['rozet_resmi']; ?>" alt="<?php echo $rozet['rozet_adi']; ?>">
                        <?php else: ?>
                            <div class="rozet-icon">🏆</div>
                        <?php endif; ?>
                        
                        <h3><?php echo $rozet['rozet_adi']; ?></h3>
                        <p><?php echo $rozet['aciklama']; ?></p>
                        <p class="tarih">Kazanılma: <?php echo date('d.m.Y', strtotime($kazanilma_row['kazanilma_tarihi'])); ?></p>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Henüz rozet kazanmadınız. Hedeflerinize ulaşarak rozetler kazanabilirsiniz!</p>
                <?php endif; ?>
            </div>
        </section>
        
        <section class="rozet-section">
            <h2>Kilitleri Açabileceğiniz Rozetler</h2>
            
            <div class="rozet-container">
                <?php if (count($kilitli_rozetler) > 0): ?>
                    <?php foreach($kilitli_rozetler as $rozet): ?>
                    <div class="rozet-card kilitli">
                        <?php if (!empty($rozet['rozet_resmi'])): ?>
                            <img src="<?php echo $rozet['rozet_resmi']; ?>" alt="<?php echo $rozet['rozet_adi']; ?>">
                        <?php else: ?>
                            <div class="rozet-icon">🔒</div>
                        <?php endif; ?>
                        
                        <h3><?php echo $rozet['rozet_adi']; ?></h3>
                        <p><?php echo $rozet['aciklama']; ?></p>
                        
                        <div class="rozet-kosullar">
                            <p><strong>Bu rozeti kazanmak için:</strong></p>
                            <p><?php echo $rozet['kosullar']; ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Tebrikler! Tüm rozetleri kazandınız.</p>
                <?php endif; ?>
            </div>
        </section>

        <footer>
            <p>&copy; 2024 Fitness Web Uygulaması</p>
        </footer>
    </div>
</body>
</html>