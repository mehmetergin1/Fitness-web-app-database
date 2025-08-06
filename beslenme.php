<?php
session_start();
require_once 'config.php';

// Test amaçlı sabit beslenme programı
$beslenme_programi = [
    'Kahvaltı' => [
        'Ana Öğünler' => [
            'Yulaf Ezmesi' => '50g (1 kase)',
            'Yumurta' => '2 adet (haşlanmış)',
            'Lor Peyniri' => '50g',
            'Ceviz veya Badem' => '10g'
        ],
        'İçecekler' => [
            'Yeşil Çay' => '1 fincan',
            'Su' => '2 bardak'
        ],
        'Ekstra' => [
            'Bal' => '1 tatlı kaşığı',
            'Tarçın' => '1 çay kaşığı'
        ]
    ],
    'Ara Öğün 1' => [
        'Atıştırmalıklar' => [
            'Muz' => '1 adet',
            'Protein Bar' => '1 adet',
            'Su' => '1 bardak'
        ]
    ],
    'Öğle Yemeği' => [
        'Ana Yemek' => [
            'Izgara Tavuk Göğsü' => '150g',
            'Bulgur Pilavı' => '100g',
            'Mevsim Salata' => '1 porsiyon'
        ],
        'İçecek' => [
            'Ayran' => '1 bardak',
            'Su' => '2 bardak'
        ]
    ],
    'Ara Öğün 2' => [
        'Atıştırmalıklar' => [
            'Yoğurt' => '1 kase',
            'Karışık Kuruyemiş' => '30g',
            'Su' => '1 bardak'
        ]
    ],
    'Akşam Yemeği' => [
        'Ana Yemek' => [
            'Izgara Balık' => '150g',
            'Sebze Sote' => '150g',
            'Mercimek Çorbası' => '1 kase'
        ],
        'Salata' => [
            'Yeşil Salata' => '1 porsiyon',
            'Zeytinyağı' => '1 tatlı kaşığı'
        ],
        'İçecek' => [
            'Su' => '2 bardak'
        ]
    ]
];

// Besin değerleri ve öneriler
$besin_degerleri = [
    'Günlük Kalori' => '2000-2200 kcal',
    'Protein' => '120-140g',
    'Karbonhidrat' => '220-250g',
    'Yağ' => '55-65g'
];

$oneriler = [
    'Öğün düzeni' => 'Günde 3 ana öğün, 2 ara öğün yapılmalı',
    'Su tüketimi' => 'Günde en az 2.5-3 litre su içilmeli',
    'Pişirme' => 'Izgara, haşlama ve fırınlama tercih edilmeli',
    'Porsiyon kontrolü' => 'Önerilen miktarlara dikkat edilmeli',
    'Zamanlama' => 'Son öğün yatmadan 2-3 saat önce alınmalı'
];
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beslenme Programı - Fitness Rehberi</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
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
        <div class="program-header">
            <h1>Size Özel Beslenme Programı</h1>
            <div class="nutrition-stats">
                <?php foreach ($besin_degerleri as $besin => $deger): ?>
                <div class="stat-card">
                    <div class="stat-info">
                        <h3><?php echo $besin; ?></h3>
                        <p><?php echo $deger; ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="meal-grid">
            <?php foreach ($beslenme_programi as $ogun => $detaylar): ?>
            <div class="meal-card">
                <div class="meal-header">
                    <h3><?php echo $ogun; ?></h3>
                </div>
                <div class="meal-details">
                    <?php foreach ($detaylar as $kategori => $yiyecekler): ?>
                    <div class="meal-category">
                        <h4><?php echo $kategori; ?></h4>
                        <ul>
                            <?php foreach ($yiyecekler as $yiyecek => $miktar): ?>
                            <li>
                                <span class="food-name"><?php echo $yiyecek; ?></span>
                                <span class="food-amount"><?php echo $miktar; ?></span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="nutrition-tips">
            <h2>Önemli Beslenme Önerileri</h2>
            <div class="tips-grid">
                <?php foreach ($oneriler as $baslik => $oneri): ?>
                <div class="tip-card">
                    <h4><?php echo $baslik; ?></h4>
                    <p><?php echo $oneri; ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <style>
    .nutrition-stats {
        display: flex;
        justify-content: center;
        gap: 1.5rem;
        flex-wrap: wrap;
        margin: 2rem 0;
    }

    .stat-card {
        background: white;
        padding: 1.5rem;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        min-width: 200px;
        text-align: center;
    }

    .meal-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .meal-card {
        background: white;
        padding: 1.5rem;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
    }

    .meal-header {
        border-bottom: 2px solid #e9ecef;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
    }

    .meal-category {
        margin-bottom: 1rem;
    }

    .meal-category h4 {
        color: var(--primary-color);
        margin-bottom: 0.5rem;
    }

    .meal-category ul {
        list-style: none;
        padding: 0;
    }

    .meal-category li {
        display: flex;
        justify-content: space-between;
        padding: 0.5rem;
        background: #f8f9fa;
        margin-bottom: 0.5rem;
        border-radius: 5px;
    }

    .food-amount {
        color: var(--primary-color);
        font-weight: 500;
    }

    .nutrition-tips {
        margin-top: 3rem;
    }

    .tips-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-top: 1.5rem;
    }

    .tip-card {
        background: white;
        padding: 1.5rem;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
    }

    .tip-card h4 {
        color: var(--primary-color);
        margin-bottom: 0.5rem;
    }

    @media (max-width: 768px) {
        .nutrition-stats {
            flex-direction: column;
        }

        .stat-card {
            width: 100%;
        }
    }
    </style>
</body>
</html> 