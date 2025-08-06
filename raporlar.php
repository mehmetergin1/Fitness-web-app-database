<?php
session_start();
require_once 'config.php';

// Kullanıcı girişi kontrolü
if (!isset($_SESSION['kullanici_id'])) {
    header("Location: login.php");
    exit();
}

$kullanici_id = $_SESSION['kullanici_id'];

// VKİ ve Kalori Ortalamaları Raporu
try {
    $stmt = $conn->prepare("
        SELECT 
            COUNT(o.id) as olcum_sayisi,
            ROUND(AVG(o.vki), 2) as ortalama_vki,
            ROUND(AVG(o.gunluk_kalori), 0) as ortalama_gunluk_kalori,
            MIN(o.kilo) as minimum_kilo,
            MAX(o.kilo) as maksimum_kilo,
            MAX(o.kilo) - MIN(o.kilo) as kilo_farki,
            (
                SELECT CASE 
                    WHEN o2.vki < 18.5 THEN 'Zayıf'
                    WHEN o2.vki BETWEEN 18.5 AND 24.9 THEN 'Normal'
                    WHEN o2.vki BETWEEN 25 AND 29.9 THEN 'Fazla Kilolu'
                    ELSE 'Obez'
                END
                FROM olcumler o2
                WHERE o2.kullanici_id = :kullanici_id
                ORDER BY o2.olcum_tarihi DESC
                LIMIT 1
            ) as son_vki_durum
        FROM 
            olcumler o
        WHERE 
            o.kullanici_id = :kullanici_id
    ");
    $stmt->execute(['kullanici_id' => $kullanici_id]);
    $vki_raporu = $stmt->fetch(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $error_message = "Veri okuma hatası: " . $e->getMessage();
}

// Kilo Değişim Trendi
try {
    $stmt = $conn->prepare("
        SELECT 
            o.olcum_tarihi,
            o.kilo,
            o.kilo - LAG(o.kilo) OVER (
                PARTITION BY o.kullanici_id 
                ORDER BY o.olcum_tarihi
            ) as kilo_degisimi,
            ROUND(
                100.0 * (o.kilo - LAG(o.kilo) OVER (
                    PARTITION BY o.kullanici_id 
                    ORDER BY o.olcum_tarihi
                )) / LAG(o.kilo) OVER (
                    PARTITION BY o.kullanici_id 
                    ORDER BY o.olcum_tarihi
                ), 2
            ) as degisim_yuzdesi
        FROM 
            olcumler o
        WHERE 
            o.kullanici_id = :kullanici_id
        ORDER BY 
            o.olcum_tarihi
    ");
    $stmt->execute(['kullanici_id' => $kullanici_id]);
    $kilo_trendi = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $error_message = "Veri okuma hatası: " . $e->getMessage();
}

// Kullanıcı Vücut Ölçüleri Raporu
try {
    $stmt = $conn->prepare("
        SELECT 
            vo.tarih,
            vo.gogus,
            vo.kol,
            vo.bel,
            vo.kalca,
            vo.bacak
        FROM 
            vucut_olculeri vo
        WHERE 
            vo.kullanici_id = :kullanici_id
        ORDER BY 
            vo.tarih DESC
    ");
    $stmt->execute(['kullanici_id' => $kullanici_id]);
    $vucut_olculeri = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $error_message = "Veri okuma hatası: " . $e->getMessage();
}

// Antrenman İstatistikleri
try {
    $stmt = $conn->prepare("
        SELECT 
            e.egzersiz_adi,
            COUNT(*) as yapilma_sayisi,
            ROUND(AVG(ag.set_sayisi), 1) as ortalama_set,
            ROUND(AVG(ag.tekrar_sayisi), 1) as ortalama_tekrar,
            ROUND(AVG(ag.agirlik), 1) as ortalama_agirlik,
            MAX(ag.agirlik) as maksimum_agirlik,
            ek.kategori_adi
        FROM 
            antrenman_gunlugu ag
        JOIN
            egzersizler e ON ag.egzersiz_id = e.id
        JOIN
            egzersiz_kategorileri ek ON e.kategori_id = ek.id
        WHERE 
            ag.kullanici_id = :kullanici_id
        GROUP BY 
            e.id, e.egzersiz_adi, ek.kategori_adi
        ORDER BY 
            yapilma_sayisi DESC
    ");
    $stmt->execute(['kullanici_id' => $kullanici_id]);
    $antrenman_istatistikleri = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $error_message = "Veri okuma hatası: " . $e->getMessage();
}

// Haftalık Antrenman Dağılımı
try {
    $stmt = $conn->prepare("
        SELECT 
            SUM(CASE WHEN DAYOFWEEK(ag.tarih) = 2 THEN 1 ELSE 0 END) as Pazartesi,
            SUM(CASE WHEN DAYOFWEEK(ag.tarih) = 3 THEN 1 ELSE 0 END) as Sali,
            SUM(CASE WHEN DAYOFWEEK(ag.tarih) = 4 THEN 1 ELSE 0 END) as Carsamba,
            SUM(CASE WHEN DAYOFWEEK(ag.tarih) = 5 THEN 1 ELSE 0 END) as Persembe,
            SUM(CASE WHEN DAYOFWEEK(ag.tarih) = 6 THEN 1 ELSE 0 END) as Cuma,
            SUM(CASE WHEN DAYOFWEEK(ag.tarih) = 7 THEN 1 ELSE 0 END) as Cumartesi,
            SUM(CASE WHEN DAYOFWEEK(ag.tarih) = 1 THEN 1 ELSE 0 END) as Pazar,
            COUNT(*) as Toplam_Antrenman
        FROM 
            antrenman_gunlugu ag
        WHERE 
            ag.kullanici_id = :kullanici_id
            AND ag.tarih >= DATE_SUB(CURRENT_DATE, INTERVAL 30 DAY)
    ");
    $stmt->execute(['kullanici_id' => $kullanici_id]);
    $haftalik_dagilim = $stmt->fetch(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $error_message = "Veri okuma hatası: " . $e->getMessage();
}

// Beslenme Makro Besin Dağılımı
try {
    $stmt = $conn->prepare("
        SELECT 
            DATE_FORMAT(gba.tarih, '%Y-%m-%d') as tarih,
            SUM(b.kalori * gba.miktar / b.porsiyon_miktari) as toplam_kalori,
            SUM(b.protein * gba.miktar / b.porsiyon_miktari) as toplam_protein,
            SUM(b.karbonhidrat * gba.miktar / b.porsiyon_miktari) as toplam_karbonhidrat,
            SUM(b.yag * gba.miktar / b.porsiyon_miktari) as toplam_yag,
            ROUND(
                100 * SUM(b.protein * gba.miktar / b.porsiyon_miktari * 4) / 
                NULLIF(SUM(b.kalori * gba.miktar / b.porsiyon_miktari), 0), 1
            ) as protein_yuzdesi,
            ROUND(
                100 * SUM(b.karbonhidrat * gba.miktar / b.porsiyon_miktari * 4) / 
                NULLIF(SUM(b.kalori * gba.miktar / b.porsiyon_miktari), 0), 1
            ) as karbonhidrat_yuzdesi,
            ROUND(
                100 * SUM(b.yag * gba.miktar / b.porsiyon_miktari * 9) / 
                NULLIF(SUM(b.kalori * gba.miktar / b.porsiyon_miktari), 0), 1
            ) as yag_yuzdesi
        FROM 
            gunluk_besin_alimi gba
        JOIN
            besinler b ON gba.besin_id = b.id
        WHERE 
            gba.kullanici_id = :kullanici_id
            AND gba.tarih >= DATE_SUB(CURRENT_DATE, INTERVAL 7 DAY)
        GROUP BY 
            gba.tarih
        ORDER BY
            gba.tarih DESC
    ");
    $stmt->execute(['kullanici_id' => $kullanici_id]);
    $beslenme_raporu = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $error_message = "Veri okuma hatası: " . $e->getMessage();
}

// Rozet ve Başarılar
try {
    $stmt = $conn->prepare("
        SELECT 
            r.rozet_adi,
            r.aciklama,
            r.rozet_resmi,
            kr.kazanilma_tarihi
        FROM 
            kullanici_rozetleri kr
        JOIN
            rozetler r ON kr.rozet_id = r.id
        WHERE 
            kr.kullanici_id = :kullanici_id
        ORDER BY 
            kr.kazanilma_tarihi DESC
    ");
    $stmt->execute(['kullanici_id' => $kullanici_id]);
    $rozetler = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $error_message = "Veri okuma hatası: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detaylı Raporlar - Fitness Rehberi</title>
    <link rel="stylesheet" href="styles.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .report-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin: 2rem 0;
        }
        
        .report-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .report-card h3 {
            color: #2c3e50;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #f1f1f1;
        }
        
        .report-stat {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.8rem;
            border-bottom: 1px dashed #eee;
            padding-bottom: 0.8rem;
        }
        
        .report-stat .label {
            color: #555;
        }
        
        .report-stat .value {
            font-weight: bold;
            color: #2c3e50;
        }
        
        .trend-positive {
            color: #2ecc71;
        }
        
        .trend-negative {
            color: #e74c3c;
        }
        
        .trend-neutral {
            color: #3498db;
        }
        
        .chart-container {
            height: 300px;
            margin: 1.5rem 0;
        }
        
        .badge-container {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .badge-item {
            text-align: center;
            width: 110px;
        }
        
        .badge-icon {
            background-color: #3498db;
            color: white;
            width: 80px;
            height: 80px;
            line-height: 80px;
            border-radius: 50%;
            margin: 0 auto 0.5rem;
            font-size: 2rem;
        }
        
        .badge-name {
            font-weight: bold;
            font-size: 0.9rem;
            margin-bottom: 0.2rem;
        }
        
        .badge-date {
            font-size: 0.8rem;
            color: #777;
        }
        
        .no-data {
            color: #777;
            text-align: center;
            padding: 2rem;
            background: #f9f9f9;
            border-radius: 10px;
            margin: 1rem 0;
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <div class="logo">Fitness Rehberi</div>
            <ul>
                <li><a href="index.php">Ana Sayfa</a></li>
                <li><a href="raporlar.php">Raporlar</a></li>
                <li><a href="#programlar">Programlar</a></li>
                <li><a href="#beslenme">Beslenme</a></li>
                <li><a href="logout.php">Çıkış Yap</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="report-section">
            <h2>Detaylı Fitness Raporları</h2>
            
            <?php if (isset($error_message)): ?>
                <div class="error"><?php echo $error_message; ?></div>
            <?php endif; ?>
            
            <div class="report-container">
                <!-- VKİ ve Temel İstatistikler Raporu -->
                <div class="report-card">
                    <h3>VKİ ve Temel İstatistikler</h3>
                    <?php if (!empty($vki_raporu) && $vki_raporu['olcum_sayisi'] > 0): ?>
                        <div class="report-stat">
                            <span class="label">Ölçüm Sayısı:</span>
                            <span class="value"><?php echo $vki_raporu['olcum_sayisi']; ?></span>
                        </div>
                        <div class="report-stat">
                            <span class="label">Ortalama VKİ:</span>
                            <span class="value"><?php echo $vki_raporu['ortalama_vki']; ?></span>
                        </div>
                        <div class="report-stat">
                            <span class="label">VKİ Durumu:</span>
                            <span class="value"><?php echo $vki_raporu['son_vki_durum']; ?></span>
                        </div>
                        <div class="report-stat">
                            <span class="label">Ortalama Kalori İhtiyacı:</span>
                            <span class="value"><?php echo $vki_raporu['ortalama_gunluk_kalori']; ?> kcal</span>
                        </div>
                        <div class="report-stat">
                            <span class="label">Minimum Kilo:</span>
                            <span class="value"><?php echo $vki_raporu['minimum_kilo']; ?> kg</span>
                        </div>
                        <div class="report-stat">
                            <span class="label">Maksimum Kilo:</span>
                            <span class="value"><?php echo $vki_raporu['maksimum_kilo']; ?> kg</span>
                        </div>
                        <div class="report-stat">
                            <span class="label">Kilo Değişimi:</span>
                            <span class="value <?php echo ($vki_raporu['kilo_farki'] > 0) ? 'trend-positive' : 'trend-negative'; ?>">
                                <?php echo $vki_raporu['kilo_farki']; ?> kg
                            </span>
                        </div>
                    <?php else: ?>
                        <div class="no-data">
                            <p>Henüz hiç ölçüm girişi yapılmamış. Lütfen önce Ana Sayfa'dan ölçümlerinizi girin.</p>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Kilo Değişim Trendi -->
                <div class="report-card">
                    <h3>Kilo Değişim Trendi</h3>
                    <?php if (!empty($kilo_trendi) && count($kilo_trendi) > 1): ?>
                        <div class="chart-container">
                            <canvas id="weightChart"></canvas>
                        </div>
                        <script>
                            const weightCtx = document.getElementById('weightChart').getContext('2d');
                            const weightChart = new Chart(weightCtx, {
                                type: 'line',
                                data: {
                                    labels: <?php echo json_encode(array_column($kilo_trendi, 'olcum_tarihi')); ?>,
                                    datasets: [{
                                        label: 'Kilo (kg)',
                                        data: <?php echo json_encode(array_column($kilo_trendi, 'kilo')); ?>,
                                        backgroundColor: 'rgba(52, 152, 219, 0.2)',
                                        borderColor: 'rgba(52, 152, 219, 1)',
                                        borderWidth: 2,
                                        tension: 0.3
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: false,
                                    scales: {
                                        y: {
                                            beginAtZero: false
                                        }
                                    }
                                }
                            });
                        </script>
                        
                        <h4>Son Değişimler</h4>
                        <?php 
                            // Sadece son 3 değişimi göster
                            $recent_changes = array_filter($kilo_trendi, function($item) {
                                return isset($item['kilo_degisimi']);
                            });
                            $recent_changes = array_slice($recent_changes, 0, 3);
                        ?>
                        
                        <?php if (!empty($recent_changes)): ?>
                            <?php foreach ($recent_changes as $change): ?>
                                <div class="report-stat">
                                    <span class="label"><?php echo $change['olcum_tarihi']; ?>:</span>
                                    <span class="value <?php echo $change['kilo_degisimi'] < 0 ? 'trend-negative' : ($change['kilo_degisimi'] > 0 ? 'trend-positive' : 'trend-neutral'); ?>">
                                        <?php echo $change['kilo_degisimi'] > 0 ? '+' . $change['kilo_degisimi'] : $change['kilo_degisimi']; ?> kg
                                        (<?php echo $change['degisim_yuzdesi']; ?>%)
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="no-data">
                                <p>Henüz kilo değişim verisi yok. En az 2 ölçüm yapmanız gerekiyor.</p>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="no-data">
                            <p>Kilo değişim trendi için en az 2 ölçüm gerekli. Lütfen daha fazla ölçüm girin.</p>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Haftalık Antrenman Dağılımı -->
                <?php if (!empty($haftalik_dagilim) && $haftalik_dagilim['Toplam_Antrenman'] > 0): ?>
                <div class="report-card">
                    <h3>Haftalık Antrenman Dağılımı</h3>
                    <div class="chart-container">
                        <canvas id="workoutChart"></canvas>
                    </div>
                    <script>
                        const workoutCtx = document.getElementById('workoutChart').getContext('2d');
                        const workoutChart = new Chart(workoutCtx, {
                            type: 'bar',
                            data: {
                                labels: ['Pazartesi', 'Salı', 'Çarşamba', 'Perşembe', 'Cuma', 'Cumartesi', 'Pazar'],
                                datasets: [{
                                    label: 'Antrenman Sayısı',
                                    data: [
                                        <?php echo $haftalik_dagilim['Pazartesi']; ?>,
                                        <?php echo $haftalik_dagilim['Sali']; ?>,
                                        <?php echo $haftalik_dagilim['Carsamba']; ?>,
                                        <?php echo $haftalik_dagilim['Persembe']; ?>,
                                        <?php echo $haftalik_dagilim['Cuma']; ?>,
                                        <?php echo $haftalik_dagilim['Cumartesi']; ?>,
                                        <?php echo $haftalik_dagilim['Pazar']; ?>
                                    ],
                                    backgroundColor: 'rgba(46, 204, 113, 0.6)',
                                    borderColor: 'rgba(46, 204, 113, 1)',
                                    borderWidth: 1
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                scales: {
                                    y: {
                                        beginAtZero: true,
                                        ticks: {
                                            precision: 0
                                        }
                                    }
                                }
                            }
                        });
                    </script>
                    <div class="report-stat">
                        <span class="label">Toplam Antrenman:</span>
                        <span class="value"><?php echo $haftalik_dagilim['Toplam_Antrenman']; ?></span>
                    </div>
                    <div class="report-stat">
                        <span class="label">En Aktif Gün:</span>
                        <span class="value">
                            <?php
                                $days = [
                                    'Pazartesi' => $haftalik_dagilim['Pazartesi'],
                                    'Salı' => $haftalik_dagilim['Sali'],
                                    'Çarşamba' => $haftalik_dagilim['Carsamba'],
                                    'Perşembe' => $haftalik_dagilim['Persembe'],
                                    'Cuma' => $haftalik_dagilim['Cuma'],
                                    'Cumartesi' => $haftalik_dagilim['Cumartesi'],
                                    'Pazar' => $haftalik_dagilim['Pazar']
                                ];
                                arsort($days);
                                $top_day = key($days);
                                echo "$top_day ({$days[$top_day]} antrenman)";
                            ?>
                        </span>
                    </div>
                </div>
                <?php else: ?>
                <div class="report-card">
                    <h3>Haftalık Antrenman Dağılımı</h3>
                    <div class="no-data">
                        <p>Antrenman dağılımı verisi yok. Henüz antrenman kaydı girmediniz.</p>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Beslenme Analizi -->
            <div class="report-card">
                <h3>Beslenme Analizi</h3>
                <?php if (!empty($beslenme_raporu)): ?>
                    <div class="chart-container">
                        <canvas id="nutritionChart"></canvas>
                    </div>
                    <script>
                        const nutritionCtx = document.getElementById('nutritionChart').getContext('2d');
                        const nutritionChart = new Chart(nutritionCtx, {
                            type: 'line',
                            data: {
                                labels: <?php echo json_encode(array_column($beslenme_raporu, 'tarih')); ?>,
                                datasets: [{
                                    label: 'Toplam Kalori (kcal)',
                                    data: <?php echo json_encode(array_column($beslenme_raporu, 'toplam_kalori')); ?>,
                                    backgroundColor: 'rgba(231, 76, 60, 0.2)',
                                    borderColor: 'rgba(231, 76, 60, 1)',
                                    borderWidth: 2,
                                    tension: 0.3,
                                    yAxisID: 'y'
                                }, {
                                    label: 'Protein (g)',
                                    data: <?php echo json_encode(array_column($beslenme_raporu, 'toplam_protein')); ?>,
                                    backgroundColor: 'rgba(52, 152, 219, 0.2)',
                                    borderColor: 'rgba(52, 152, 219, 1)',
                                    borderWidth: 2,
                                    tension: 0.3,
                                    yAxisID: 'y1'
                                }, {
                                    label: 'Karbonhidrat (g)',
                                    data: <?php echo json_encode(array_column($beslenme_raporu, 'toplam_karbonhidrat')); ?>,
                                    backgroundColor: 'rgba(243, 156, 18, 0.2)',
                                    borderColor: 'rgba(243, 156, 18, 1)',
                                    borderWidth: 2,
                                    tension: 0.3,
                                    yAxisID: 'y1'
                                }, {
                                    label: 'Yağ (g)',
                                    data: <?php echo json_encode(array_column($beslenme_raporu, 'toplam_yag')); ?>,
                                    backgroundColor: 'rgba(46, 204, 113, 0.2)',
                                    borderColor: 'rgba(46, 204, 113, 1)',
                                    borderWidth: 2,
                                    tension: 0.3,
                                    yAxisID: 'y1'
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                scales: {
                                    y: {
                                        beginAtZero: false,
                                        position: 'left',
                                        title: {
                                            display: true,
                                            text: 'Kalori (kcal)'
                                        }
                                    },
                                    y1: {
                                        beginAtZero: false,
                                        position: 'right',
                                        title: {
                                            display: true,
                                            text: 'Gram (g)'
                                        },
                                        grid: {
                                            drawOnChartArea: false
                                        }
                                    }
                                }
                            }
                        });
                    </script>
                    
                    <h4>Makro Besin Dağılımı (Son 7 gün ortalaması)</h4>
                    <?php
                        // Ortalama makro besin dağılımı hesaplama
                        $avg_protein = array_sum(array_column($beslenme_raporu, 'protein_yuzdesi')) / count($beslenme_raporu);
                        $avg_carb = array_sum(array_column($beslenme_raporu, 'karbonhidrat_yuzdesi')) / count($beslenme_raporu);
                        $avg_fat = array_sum(array_column($beslenme_raporu, 'yag_yuzdesi')) / count($beslenme_raporu);
                    ?>
                    
                    <div class="chart-container" style="height: 200px;">
                        <canvas id="macroChart"></canvas>
                    </div>
                    <script>
                        const macroCtx = document.getElementById('macroChart').getContext('2d');
                        const macroChart = new Chart(macroCtx, {
                            type: 'doughnut',
                            data: {
                                labels: ['Protein', 'Karbonhidrat', 'Yağ'],
                                datasets: [{
                                    data: [<?php echo $avg_protein; ?>, <?php echo $avg_carb; ?>, <?php echo $avg_fat; ?>],
                                    backgroundColor: [
                                        'rgba(52, 152, 219, 0.7)',
                                        'rgba(243, 156, 18, 0.7)',
                                        'rgba(46, 204, 113, 0.7)'
                                    ],
                                    borderColor: [
                                        'rgba(52, 152, 219, 1)',
                                        'rgba(243, 156, 18, 1)',
                                        'rgba(46, 204, 113, 1)'
                                    ],
                                    borderWidth: 1
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    tooltip: {
                                        callbacks: {
                                            label: function(context) {
                                                return context.label + ': ' + context.raw.toFixed(1) + '%';
                                            }
                                        }
                                    }
                                }
                            }
                        });
                    </script>
                <?php else: ?>
                    <div class="no-data">
                        <p>Beslenme verisi yok. Henüz besin alımı kaydı girmediniz.</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Başarılar ve Rozetler -->
            <div class="report-card">
                <h3>Başarılar ve Rozetler</h3>
                <?php if (!empty($rozetler)): ?>
                    <div class="badge-container">
                        <?php foreach ($rozetler as $rozet): ?>
                            <div class="badge-item">
                                <?php if (!empty($rozet['rozet_resmi'])): ?>
                                    <img src="<?php echo htmlspecialchars($rozet['rozet_resmi']); ?>" alt="<?php echo htmlspecialchars($rozet['rozet_adi']); ?>" width="80" height="80">
                                <?php else: ?>
                                    <div class="badge-icon">🏆</div>
                                <?php endif; ?>
                                <div class="badge-name"><?php echo htmlspecialchars($rozet['rozet_adi']); ?></div>
                                <div class="badge-date"><?php echo date('d.m.Y', strtotime($rozet['kazanilma_tarihi'])); ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="no-data">
                        <p>Henüz hiç rozet kazanmadınız. Hedeflerinize ulaştıkça rozetler kazanacaksınız.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2024 Fitness Rehberi. Tüm hakları saklıdır.</p>
    </footer>
</body>
</html> 