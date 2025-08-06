<?php
session_start();
require_once 'config.php';

// Test amaçlı sabit antrenman programı
$antrenman_programi = [
    'Pazartesi' => [
        'Hedef' => 'Göğüs ve Triceps',
        'Egzersizler' => [
            'Bench Press' => '4x12',
            'Incline Bench Press' => '3x12',
            'Dumbbell Flyes' => '3x15',
            'Triceps Pushdown' => '3x15',
            'Triceps Extension' => '3x12',
            'Push-ups' => '3 set max'
        ]
    ],
    'Salı' => [
        'Hedef' => 'Kardiyo ve Core',
        'Egzersizler' => [
            'Koşu' => '20 dakika',
            'Plank' => '3x45 saniye',
            'Bisiklet' => '15 dakika',
            'Crunch' => '3x20',
            'Mountain Climbers' => '3x30 saniye'
        ]
    ],
    'Çarşamba' => [
        'Hedef' => 'Sırt ve Biceps',
        'Egzersizler' => [
            'Lat Pulldown' => '4x12',
            'Barbell Row' => '3x12',
            'Face Pull' => '3x15',
            'Biceps Curl' => '3x12',
            'Hammer Curl' => '3x12'
        ]
    ],
    'Perşembe' => [
        'Hedef' => 'Kardiyo ve HIIT',
        'Egzersizler' => [
            'İp Atlama' => '15 dakika',
            'Burpees' => '3x10',
            'High Knees' => '3x30 saniye',
            'Jumping Jacks' => '3x30 saniye',
            'Sprint' => '5x30 saniye sprint, 30 saniye yürüyüş'
        ]
    ],
    'Cuma' => [
        'Hedef' => 'Bacak ve Omuz',
        'Egzersizler' => [
            'Squat' => '4x12',
            'Leg Press' => '3x15',
            'Shoulder Press' => '4x12',
            'Lateral Raise' => '3x15',
            'Calf Raises' => '3x20'
        ]
    ]
];

// Program istatistikleri
$program_stats = [
    'Haftalık Antrenman' => '5 gün',
    'Dinlenme Günleri' => 'Cumartesi ve Pazar',
    'Ortalama Süre' => '45-60 dakika',
    'Zorluk Seviyesi' => 'Orta Seviye'
];

// Antrenman önerileri
$antrenman_onerileri = [
    'Isınma' => 'Her antrenmandan önce 5-10 dakika kardiyovasküler ısınma yapın',
    'Form' => 'Doğru form her zaman ağırlıktan daha önemlidir',
    'Dinlenme' => 'Setler arası 60-90 saniye dinlenin',
    'Progresyon' => 'Her hafta ağırlık veya tekrar sayısını artırmaya çalışın',
    'Esneklik' => 'Antrenman sonrası 10-15 dakika stretching yapın'
];
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antrenman Programı - Fitness Rehberi</title>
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
            <h1>Size Özel Antrenman Programı</h1>
            <div class="program-stats">
                <?php foreach ($program_stats as $stat => $value): ?>
                <div class="stat-card">
                    <div class="stat-info">
                        <h3><?php echo $stat; ?></h3>
                        <p><?php echo $value; ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="program-grid">
            <?php foreach ($antrenman_programi as $gun => $detaylar): ?>
            <div class="program-card">
                <div class="program-day-header">
                    <h3><?php echo $gun; ?></h3>
                    <span class="workout-type"><?php echo $detaylar['Hedef']; ?></span>
                </div>
                <div class="program-details">
                    <ul>
                        <?php foreach ($detaylar['Egzersizler'] as $egzersiz => $set): ?>
                        <li>
                            <span class="exercise-name"><?php echo $egzersiz; ?></span>
                            <span class="exercise-sets"><?php echo $set; ?></span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="program-tips">
            <h2>Önemli Antrenman Önerileri</h2>
            <div class="tips-grid">
                <?php foreach ($antrenman_onerileri as $baslik => $oneri): ?>
                <div class="tip-card">
                    <h4><?php echo $baslik; ?></h4>
                    <p><?php echo $oneri; ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <style>
    .program-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .program-stats {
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

    .program-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .program-card {
        background: white;
        padding: 1.5rem;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
    }

    .program-day-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #e9ecef;
    }

    .workout-type {
        color: var(--primary-color);
        font-weight: 500;
    }

    .program-details ul {
        list-style: none;
        padding: 0;
    }

    .program-details li {
        display: flex;
        justify-content: space-between;
        padding: 0.5rem;
        background: #f8f9fa;
        margin-bottom: 0.5rem;
        border-radius: 5px;
    }

    .exercise-name {
        font-weight: 500;
    }

    .exercise-sets {
        color: var(--primary-color);
    }

    .program-tips {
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
        .program-stats {
            flex-direction: column;
        }

        .stat-card {
            width: 100%;
        }
    }
    </style>
</body>
</html>