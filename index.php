<?php
session_start();
require_once 'config.php';
require_once 'rozet_kontrol.php';

// Kullanıcı girişi kontrolü
if (!isset($_SESSION['kullanici_id'])) {
    header("Location: login.php");
    exit();
}

// Program ve beslenme önerisi oluştur
function olusturProgram($vki, $hedef) {
    $program = [
        'antrenman' => [],
        'beslenme' => []
    ];

    // VKİ ve hedefe göre program oluştur
    if ($vki < 18.5) { // Zayıf
        if ($hedef == 'kilo_al') {
            $program['antrenman'] = [
                'Pazartesi' => [
                    'Göğüs ve Triceps',
                    'Bench Press: 4 set x 8-10 tekrar',
                    'Incline Dumbbell Press: 3 set x 10-12 tekrar',
                    'Dips: 3 set x maksimum tekrar',
                    'Triceps Pushdown: 4 set x 12-15 tekrar',
                    'Close Grip Bench Press: 3 set x 10-12 tekrar'
                ],
                'Salı' => [
                    'Dinlenme ve Kardio',
                    'Hafif tempolu yürüyüş: 20-30 dakika',
                    'Stretching egzersizleri: 10-15 dakika'
                ],
                'Çarşamba' => [
                    'Sırt ve Biceps',
                    'Pull-ups veya Lat Pulldown: 4 set x 8-10 tekrar',
                    'Barbell Row: 4 set x 8-10 tekrar',
                    'Face Pull: 3 set x 12-15 tekrar',
                    'Barbell Curl: 4 set x 10-12 tekrar',
                    'Hammer Curl: 3 set x 12-15 tekrar'
                ],
                'Perşembe' => [
                    'Dinlenme ve Core',
                    'Plank: 3 set x 45-60 saniye',
                    'Russian Twist: 3 set x 15-20 tekrar',
                    'Leg Raises: 3 set x 12-15 tekrar'
                ],
                'Cuma' => [
                    'Bacak ve Omuz',
                    'Squat: 4 set x 8-10 tekrar',
                    'Romanian Deadlift: 4 set x 8-10 tekrar',
                    'Military Press: 4 set x 8-10 tekrar',
                    'Lateral Raise: 3 set x 12-15 tekrar',
                    'Calf Raise: 4 set x 15-20 tekrar'
                ],
                'Cumartesi' => [
                    'Full Body veya Eksik Kalan Bölgeler',
                    'Compound hareketler tercih edilmeli',
                    'Orta şiddetli antrenman',
                    'Süre: 45-60 dakika'
                ],
                'Pazar' => [
                    'Tam Dinlenme',
                    'Aktif dinlenme için yürüyüş yapılabilir',
                    'Stretching ve mobilite çalışmaları'
                ]
            ];
            $program['beslenme'] = [
                'Kahvaltı' => [
                    'Yulaf ezmesi (100g)',
                    '2 tam yumurta + 2 yumurta beyazı',
                    'Muz veya diğer mevsim meyvesi',
                    'Bal (1 yemek kaşığı)',
                    'Badem veya ceviz (30g)',
                    'Protein shake'
                ],
                'Ara Öğün 1' => [
                    'Yoğurt (200g)',
                    'Yulaf ezmesi (50g)',
                    'Kuru meyveler (30g)',
                    'Bal (1 tatlı kaşığı)'
                ],
                'Öğle' => [
                    'Tavuk göğsü veya hindi (200g)',
                    'Kahverengi pirinç veya bulgur (100g)',
                    'Zeytinyağlı sebze yemeği',
                    'Salata (bol yeşillik)',
                    'Zeytinyağı (2 yemek kaşığı)'
                ],
                'Ara Öğün 2' => [
                    'Protein shake',
                    'Muz',
                    'Yulaf bar veya protein bar'
                ],
                'Akşam' => [
                    'Kırmızı et veya balık (200g)',
                    'Tatlı patates veya kinoa (100g)',
                    'Fırında sebze',
                    'Zeytinyağlı salata'
                ],
                'Yatmadan Önce' => [
                    'Kazein protein shake veya yoğurt (200g)',
                    'Badem veya fındık (20g)',
                    'Cottage peyniri (100g)'
                ]
            ];
        }
    } elseif ($vki >= 18.5 && $vki < 25) { // Normal
        if ($hedef == 'kilo_koru') {
            $program['antrenman'] = [
                'Pazartesi' => [
                    'Push (Göğüs/Omuz/Triceps)',
                    'Bench Press: 3 set x 10-12 tekrar',
                    'Shoulder Press: 3 set x 10-12 tekrar',
                    'Incline Dumbbell Press: 3 set x 12-15 tekrar',
                    'Lateral Raise: 3 set x 15-20 tekrar',
                    'Triceps Extension: 3 set x 12-15 tekrar'
                ],
                'Salı' => [
                    'Kardio ve Core',
                    'HIIT: 20 dakika (30 sn yüksek tempo/30 sn düşük tempo)',
                    'Plank Varyasyonları: 3 set',
                    'Bicycle Crunch: 3 set x 20 tekrar',
                    'Mountain Climbers: 3 set x 30 saniye'
                ],
                'Çarşamba' => [
                    'Pull (Sırt/Biceps)',
                    'Pull-ups veya Lat Pulldown: 3 set x 10-12 tekrar',
                    'Seated Row: 3 set x 12-15 tekrar',
                    'Face Pull: 3 set x 15-20 tekrar',
                    'Biceps Curl: 3 set x 12-15 tekrar',
                    'Hammer Curl: 3 set x 12-15 tekrar'
                ],
                'Perşembe' => [
                    'Kardio ve Mobilite',
                    'Orta tempolu koşu: 30 dakika',
                    'Dinamik stretching',
                    'Mobilite çalışmaları'
                ],
                'Cuma' => [
                    'Legs (Bacak)',
                    'Squat: 3 set x 10-12 tekrar',
                    'Romanian Deadlift: 3 set x 10-12 tekrar',
                    'Walking Lunges: 3 set x 12 adım',
                    'Leg Press: 3 set x 12-15 tekrar',
                    'Calf Raise: 4 set x 15-20 tekrar'
                ],
                'Cumartesi' => [
                    'Fonksiyonel Antrenman',
                    'Circuit Training (3 tur):',
                    'Burpees: 12 tekrar',
                    'Kettlebell Swing: 15 tekrar',
                    'Box Jump: 10 tekrar',
                    'Battle Rope: 30 saniye'
                ],
                'Pazar' => [
                    'Aktif Dinlenme',
                    'Yüzme veya yürüyüş: 30-45 dakika',
                    'Yoga veya stretching: 20 dakika'
                ]
            ];
            $program['beslenme'] = [
                'Kahvaltı' => [
                    'Yulaf ezmesi (50g)',
                    '1 tam yumurta + 2 yumurta beyazı',
                    'Tam tahıllı ekmek (2 dilim)',
                    'Peynir (30g)',
                    'Domates, salatalık, yeşillik',
                    'Yeşil çay'
                ],
                'Ara Öğün 1' => [
                    'Meyve (1 porsiyon)',
                    'Badem veya ceviz (20g)',
                    'Yoğurt (150g)'
                ],
                'Öğle' => [
                    'Izgara tavuk veya balık (150g)',
                    'Bulgur pilavı veya kinoa (60g)',
                    'Sebze yemeği',
                    'Salata (bol yeşillik)',
                    'Zeytinyağı (1 yemek kaşığı)'
                ],
                'Ara Öğün 2' => [
                    'Protein shake veya yoğurt',
                    'Meyve (1 porsiyon)',
                    'Tam tahıllı kraker (2-3 adet)'
                ],
                'Akşam' => [
                    'Hindi veya balık (150g)',
                    'Sebze yemeği',
                    'Mercimek çorbası',
                    'Salata'
                ],
                'Yatmadan Önce' => [
                    'Yoğurt (150g)',
                    'Tarçın',
                    'Badem (10g)'
                ]
            ];
        }
    } else { // Kilolu
        if ($hedef == 'kilo_ver') {
            $program['antrenman'] = [
                'Pazartesi' => [
                    'Tam Vücut + Kardio',
                    'Yürüyüş: 10 dakika ısınma',
                    'Bodyweight Squat: 3 set x 15-20 tekrar',
                    'Modified Push-ups: 3 set x maksimum tekrar',
                    'Dumbbell Row: 3 set x 12-15 tekrar',
                    'Walking Lunges: 3 set x 10 adım',
                    'Yürüyüş: 20 dakika'
                ],
                'Salı' => [
                    'Kardio ve Core',
                    'Eliptik: 30 dakika (düşük etki)',
                    'Plank: 3 set x 20-30 saniye',
                    'Bird Dog: 3 set x 10 tekrar',
                    'Modified Bicycle Crunch: 3 set x 10 tekrar'
                ],
                'Çarşamba' => [
                    'Üst Vücut + HIIT',
                    'Dumbbell Press: 3 set x 12-15 tekrar',
                    'Band Pull-Apart: 3 set x 15-20 tekrar',
                    'Lateral Raise: 3 set x 12-15 tekrar',
                    'HIIT: 15 dakika (30 sn hareket/30 sn dinlenme)'
                ],
                'Perşembe' => [
                    'Yürüyüş ve Stretching',
                    'Tempolu yürüyüş: 45 dakika',
                    'Dinamik stretching: 15 dakika'
                ],
                'Cuma' => [
                    'Alt Vücut + Kardio',
                    'Step-ups: 3 set x 12 tekrar (her bacak)',
                    'Glute Bridge: 3 set x 15-20 tekrar',
                    'Calf Raise: 3 set x 20 tekrar',
                    'Statik bisiklet: 20 dakika'
                ],
                'Cumartesi' => [
                    'Aktif Dinlenme',
                    'Yüzme veya su yürüyüşü: 30 dakika',
                    'Stretching: 15 dakika'
                ],
                'Pazar' => [
                    'Tam Dinlenme',
                    'Hafif yürüyüş yapılabilir',
                    'Yoga veya germe egzersizleri'
                ]
            ];
            $program['beslenme'] = [
                'Kahvaltı' => [
                    'Yumurta beyazı omlet (3 beyaz)',
                    'Tam tahıllı ekmek (1 dilim)',
                    'Domates, salatalık, yeşillik',
                    'Yeşil çay'
                ],
                'Ara Öğün 1' => [
                    'Elma veya armut (1 adet)',
                    'Badem (10g)',
                    'Yeşil çay'
                ],
                'Öğle' => [
                    'Izgara tavuk göğsü (120g)',
                    'Yeşil salata (bol miktarda)',
                    'Zeytinyağı (1 tatlı kaşığı)',
                    'Limon'
                ],
                'Ara Öğün 2' => [
                    'Yağsız yoğurt (150g)',
                    'Tarçın',
                    'Ahududu veya böğürtlen (100g)'
                ],
                'Akşam' => [
                    'Izgara balık veya hindi (150g)',
                    'Buharda sebze',
                    'Mercimek çorbası (yağsız)',
                    'Salata'
                ],
                'Yatmadan Önce' => [
                    'Protein shake (su ile)',
                    'veya yağsız süt (200ml)'
                ]
            ];
        }
    }

    return $program;
}

// Form gönderildiğinde verileri kaydet
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $kullanici_id = $_SESSION['kullanici_id'];
        $boy = $_POST['boy'];
        $kilo = $_POST['kilo'];
        $yas = $_POST['yas'];
        $cinsiyet = $_POST['cinsiyet'];
        $aktivite = $_POST['aktivite'];
        $hedef = $_POST['hedef'];
        
        // VKİ hesapla
        $boyMetre = $boy / 100;
        $vki = $kilo / ($boyMetre * $boyMetre);
        
        // Günlük kalori hesapla
        if ($cinsiyet === 'erkek') {
            $bmr = 88.362 + (13.397 * $kilo) + (4.799 * $boy) - (5.677 * $yas);
        } else {
            $bmr = 447.593 + (9.247 * $kilo) + (3.098 * $boy) - (4.330 * $yas);
        }
        
        // Aktivite seviyesine göre kalori çarpanı
        $aktivite_carpanlari = [
            'sedanter' => 1.2,
            'hafif_aktif' => 1.375,
            'orta_aktif' => 1.55,
            'cok_aktif' => 1.725,
            'ekstra_aktif' => 1.9
        ];
        
        $gunluk_kalori = $bmr * $aktivite_carpanlari[$aktivite];
        
        // Hedeflere göre kalori ayarlaması
        switch($hedef) {
            case 'kilo_ver':
                $gunluk_kalori -= 500; // Günlük 500 kalori açık
                break;
            case 'kilo_al':
                $gunluk_kalori += 500; // Günlük 500 kalori fazla
                break;
            // 'kilo_koru' için değişiklik yok
        }

        // Program ve beslenme önerisi oluştur
        $program = olusturProgram($vki, $hedef);

        // Ölçümleri kaydet
        $stmt = $conn->prepare("INSERT INTO olcumler (kullanici_id, boy, kilo, yas, cinsiyet, aktivite_seviyesi, hedef, vki, gunluk_kalori, olcum_tarihi) 
                               VALUES (:kullanici_id, :boy, :kilo, :yas, :cinsiyet, :aktivite, :hedef, :vki, :gunluk_kalori, CURRENT_TIMESTAMP)");
        $stmt->execute([
            ':kullanici_id' => $kullanici_id,
            ':boy' => $boy,
            ':kilo' => $kilo,
            ':yas' => $yas,
            ':cinsiyet' => $cinsiyet,
            ':aktivite' => $aktivite,
            ':hedef' => $hedef,
            ':vki' => $vki,
            ':gunluk_kalori' => $gunluk_kalori
        ]);

        // Rozet kontrollerini yap
        $rozetKontrol = new RozetKontrol($conn, $kullanici_id);
        $rozetKontrol->tumRozetleriKontrolEt();

        // Program ve beslenme önerisini session'a kaydet
        $_SESSION['son_program'] = $program;
        $_SESSION['son_olcum'] = [
            'vki' => $vki,
            'gunluk_kalori' => $gunluk_kalori
        ];

        echo "<script>alert('Ölçümleriniz başarıyla kaydedildi!');</script>";
    } catch(PDOException $e) {
        error_log("Ölçüm kaydetme hatası: " . $e->getMessage());
        echo "<script>alert('Ölçümleriniz kaydedilirken bir hata oluştu!');</script>";
    }
}

// Kullanıcının son ölçümlerini al
try {
    $stmt = $conn->prepare("
        SELECT * FROM olcumler 
        WHERE kullanici_id = :kullanici_id 
        ORDER BY olcum_tarihi DESC 
        LIMIT 1
    ");
    $stmt->execute([':kullanici_id' => $_SESSION['kullanici_id']]);
    $son_olcum = $stmt->fetch(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    error_log("Son ölçüm alma hatası: " . $e->getMessage());
    $son_olcum = null;
}

// Kullanıcının rozetlerini al
try {
    $stmt = $conn->prepare("
        SELECT r.rozet_adi, r.aciklama, kr.kazanilma_tarihi 
        FROM kullanici_rozetleri kr
        JOIN rozetler r ON kr.rozet_id = r.id
        WHERE kr.kullanici_id = :kullanici_id
        ORDER BY kr.kazanilma_tarihi DESC
    ");
    $stmt->execute([':kullanici_id' => $_SESSION['kullanici_id']]);
    $rozetler = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    error_log("Rozet alma hatası: " . $e->getMessage());
    $rozetler = [];
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fitness Takip - Ölçümler</title>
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
        <h1>Fitness Takip</h1>
        
        <!-- Ölçüm Formu -->
        <div class="form-container">
            <h2>Yeni Ölçüm</h2>
            <form method="POST">
                <div class="form-group">
                    <label for="boy">Boy (cm):</label>
                    <input type="number" id="boy" name="boy" required min="100" max="250" 
                           value="<?php echo $son_olcum ? $son_olcum['boy'] : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="kilo">Kilo (kg):</label>
                    <input type="number" step="0.1" id="kilo" name="kilo" required min="30" max="300"
                           value="<?php echo $son_olcum ? $son_olcum['kilo'] : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="yas">Yaş:</label>
                    <input type="number" id="yas" name="yas" required min="12" max="100"
                           value="<?php echo $son_olcum ? $son_olcum['yas'] : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="cinsiyet">Cinsiyet:</label>
                    <select id="cinsiyet" name="cinsiyet" required>
                        <option value="erkek" <?php echo ($son_olcum && $son_olcum['cinsiyet'] == 'erkek') ? 'selected' : ''; ?>>Erkek</option>
                        <option value="kadin" <?php echo ($son_olcum && $son_olcum['cinsiyet'] == 'kadin') ? 'selected' : ''; ?>>Kadın</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="aktivite">Aktivite Seviyesi:</label>
                    <select id="aktivite" name="aktivite" required>
                        <option value="sedanter" <?php echo ($son_olcum && $son_olcum['aktivite_seviyesi'] == 'sedanter') ? 'selected' : ''; ?>>Sedanter (Masa başı)</option>
                        <option value="hafif_aktif" <?php echo ($son_olcum && $son_olcum['aktivite_seviyesi'] == 'hafif_aktif') ? 'selected' : ''; ?>>Hafif Aktif (Haftada 1-3 gün)</option>
                        <option value="orta_aktif" <?php echo ($son_olcum && $son_olcum['aktivite_seviyesi'] == 'orta_aktif') ? 'selected' : ''; ?>>Orta Aktif (Haftada 3-5 gün)</option>
                        <option value="cok_aktif" <?php echo ($son_olcum && $son_olcum['aktivite_seviyesi'] == 'cok_aktif') ? 'selected' : ''; ?>>Çok Aktif (Haftada 6-7 gün)</option>
                        <option value="ekstra_aktif" <?php echo ($son_olcum && $son_olcum['aktivite_seviyesi'] == 'ekstra_aktif') ? 'selected' : ''; ?>>Ekstra Aktif (Günde 2 antrenman)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="hedef">Hedefiniz:</label>
                    <select id="hedef" name="hedef" required>
                        <option value="kilo_ver" <?php echo ($son_olcum && $son_olcum['hedef'] == 'kilo_ver') ? 'selected' : ''; ?>>Kilo Vermek</option>
                        <option value="kilo_koru" <?php echo ($son_olcum && $son_olcum['hedef'] == 'kilo_koru') ? 'selected' : ''; ?>>Kilo Korumak</option>
                        <option value="kilo_al" <?php echo ($son_olcum && $son_olcum['hedef'] == 'kilo_al') ? 'selected' : ''; ?>>Kilo Almak</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Ölçümleri Kaydet</button>
            </form>
        </div>

        <!-- Sonuçlar Bölümü -->
        <?php if (isset($_SESSION['son_olcum'])): ?>
        <div class="results-container">
            <h2>Sonuçlar</h2>
            <div class="result-cards">
                <div class="result-card">
                    <h3>Vücut Kitle İndeksi (VKİ)</h3>
                    <p class="result-value"><?php echo number_format($_SESSION['son_olcum']['vki'], 1); ?></p>
                    <p class="result-description">
                        <?php
                        $vki = $_SESSION['son_olcum']['vki'];
                        if ($vki < 18.5) echo "Zayıf";
                        elseif ($vki < 25) echo "Normal";
                        elseif ($vki < 30) echo "Kilolu";
                        else echo "Obez";
                        ?>
                    </p>
                </div>

                <div class="result-card">
                    <h3>Günlük Kalori İhtiyacı</h3>
                    <p class="result-value"><?php echo round($_SESSION['son_olcum']['gunluk_kalori']); ?> kcal</p>
                    <p class="result-description">Hedefinize göre ayarlanmış günlük kalori miktarı</p>
                </div>
            </div>
        </div>

        <!-- Program ve Beslenme Önerileri -->
        <?php if (isset($_SESSION['son_program'])): ?>
        <div class="program-section">
            <h2>Önerilen Program</h2>
            <div class="program-cards">
                <a href="programlar.php" class="program-link-card">
                    <div class="program-link-content">
                        <div class="program-icon">💪</div>
                        <h3>Antrenman Programı</h3>
                        <p>Size özel hazırlanmış detaylı antrenman programınızı görüntüleyin</p>
                        <span class="view-more">Programa Git →</span>
                    </div>
                </a>
                <a href="beslenme.php" class="program-link-card">
                    <div class="program-link-content">
                        <div class="program-icon">🥗</div>
                        <h3>Beslenme Programı</h3>
                        <p>Hedefinize uygun beslenme planınızı görüntüleyin</p>
                        <span class="view-more">Programa Git →</span>
                    </div>
                </a>
            </div>
        </div>
        <?php endif; ?>
        <?php endif; ?>

        <!-- Rozetler Bölümü -->
        <div class="achievements-section">
            <h2>Kazanılan Rozetler</h2>
            <?php if (!empty($rozetler)): ?>
            <div class="achievement-cards">
                <?php foreach ($rozetler as $rozet): ?>
                <div class="achievement-card">
                    <div class="achievement-icon">
                        <?php
                        $icons = [
                            'İlk Adım' => '🌟',
                            'Kilo Kaybı Ustası' => '⚖️',
                            'Düzenli Sporcu' => '🏃',
                            'Beslenme Uzmanı' => '🥗',
                            'Hedef Avcısı' => '🎯',
                            'Su İçme Şampiyonu' => '💧'
                        ];
                        echo $icons[$rozet['rozet_adi']] ?? '🏆';
                        ?>
                    </div>
                    <div class="achievement-content">
                        <h3><?php echo htmlspecialchars($rozet['rozet_adi']); ?></h3>
                        <p><?php echo htmlspecialchars($rozet['aciklama']); ?></p>
                        <div class="achievement-date">
                            <span class="date-icon">📅</span>
                            <?php echo date('d.m.Y', strtotime($rozet['kazanilma_tarihi'])); ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="no-achievements">
                <div class="empty-state">
                    <div class="empty-icon">🎯</div>
                    <h3>Henüz Rozet Kazanılmadı</h3>
                    <p>Hedeflerinize ulaşarak rozetler kazanmaya başlayın!</p>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <style>
    .program-section,
    .achievements-section {
        margin-top: 3rem;
        padding: 2rem;
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
    }

    .program-section h2,
    .achievements-section h2 {
        color: var(--dark-color);
        margin-bottom: 1.5rem;
        text-align: center;
        font-size: 1.8rem;
    }

    .program-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
        margin-top: 2rem;
    }

    .program-link-card {
        text-decoration: none;
        color: inherit;
        background: linear-gradient(145deg, #ffffff, #f5f5f5);
        border-radius: var(--border-radius);
        padding: 2rem;
        transition: all 0.3s ease;
        border: 1px solid #eee;
    }

    .program-link-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        border-color: var(--primary-color);
    }

    .program-link-content {
        text-align: center;
    }

    .program-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
    }

    .program-link-card h3 {
        color: var(--dark-color);
        margin-bottom: 1rem;
        font-size: 1.4rem;
    }

    .program-link-card p {
        color: #666;
        margin-bottom: 1.5rem;
    }

    .view-more {
        color: var(--primary-color);
        font-weight: 500;
        display: inline-block;
        transition: transform 0.3s ease;
    }

    .program-link-card:hover .view-more {
        transform: translateX(10px);
    }

    .achievement-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
        margin-top: 2rem;
    }

    .achievement-card {
        background: linear-gradient(145deg, #ffffff, #f5f5f5);
        border-radius: var(--border-radius);
        padding: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1.5rem;
        transition: all 0.3s ease;
        border: 1px solid #eee;
    }

    .achievement-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        border-color: var(--primary-color);
    }

    .achievement-icon {
        font-size: 2.5rem;
        background: #f8f9fa;
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .achievement-content {
        flex: 1;
    }

    .achievement-content h3 {
        color: var(--dark-color);
        margin-bottom: 0.5rem;
        font-size: 1.2rem;
    }

    .achievement-content p {
        color: #666;
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
    }

    .achievement-date {
        color: #888;
        font-size: 0.85rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .date-icon {
        font-size: 1rem;
    }

    .no-achievements {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 200px;
    }

    .empty-state {
        text-align: center;
    }

    .empty-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }

    .empty-state h3 {
        color: var(--dark-color);
        margin-bottom: 0.5rem;
    }

    .empty-state p {
        color: #666;
    }

    @media (max-width: 768px) {
        .program-section,
        .achievements-section {
            padding: 1.5rem;
        }

        .achievement-card {
            flex-direction: column;
            text-align: center;
        }

        .achievement-icon {
            margin: 0 auto;
        }

        .achievement-date {
            justify-content: center;
        }
    }
    </style>
</body>
</html> 