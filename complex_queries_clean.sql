USE fitness_db;

-- ========================================
-- KARMAŞIK SELECT SORGULARI
-- ========================================

-- 1. JOIN ile Karmaşık Tablolardan Veri Çekme
-- Kullanıcının tüm ölçümlerini ve program bilgilerini birleştiren sorgu
SELECT 
    k.ad_soyad,
    o.boy,
    o.kilo,
    o.vki,
    o.gunluk_kalori,
    o.olcum_tarihi,
    p.hedef,
    p.olusturma_tarihi
FROM 
    kullanicilar k
INNER JOIN olcumler o ON k.id = o.kullanici_id
INNER JOIN programlar p ON k.id = p.kullanici_id AND o.hedef = p.hedef
WHERE 
    k.id = 1
ORDER BY 
    o.olcum_tarihi DESC;

-- 2. GROUP BY ve Aggregate Fonksiyonları ile İstatistikler
-- Her kullanıcının ortalama VKİ ve günlük kalori değerleri
SELECT 
    k.id,
    k.ad_soyad,
    COUNT(o.id) as olcum_sayisi,
    ROUND(AVG(o.vki), 2) as ortalama_vki,
    ROUND(AVG(o.gunluk_kalori), 0) as ortalama_gunluk_kalori,
    MIN(o.kilo) as minimum_kilo,
    MAX(o.kilo) as maksimum_kilo,
    MAX(o.kilo) - MIN(o.kilo) as kilo_farki
FROM 
    kullanicilar k
LEFT JOIN olcumler o ON k.id = o.kullanici_id
GROUP BY 
    k.id, k.ad_soyad
HAVING 
    COUNT(o.id) > 0
ORDER BY 
    ortalama_vki DESC;

-- 3. Çoklu JOIN ve ALT SORGU ile Kompleks Veri Çekme
-- Kullanıcının günlük besin alımı, toplam kalori ve besin değerleri
SELECT 
    k.ad_soyad,
    gba.tarih,
    SUM(b.kalori * gba.miktar / b.porsiyon_miktari) as toplam_kalori,
    SUM(b.protein * gba.miktar / b.porsiyon_miktari) as toplam_protein,
    SUM(b.karbonhidrat * gba.miktar / b.porsiyon_miktari) as toplam_karbonhidrat,
    SUM(b.yag * gba.miktar / b.porsiyon_miktari) as toplam_yag,
    (
        SELECT gunluk_kalori 
        FROM olcumler 
        WHERE kullanici_id = k.id 
        ORDER BY olcum_tarihi DESC 
        LIMIT 1
    ) as hedef_kalori
FROM 
    kullanicilar k
INNER JOIN gunluk_besin_alimi gba ON k.id = gba.kullanici_id
INNER JOIN besinler b ON gba.besin_id = b.id
WHERE 
    k.id = 1  -- Belirli bir kullanıcı için
    AND gba.tarih = CURRENT_DATE
GROUP BY 
    k.ad_soyad, gba.tarih;

-- 4. WITH Clause (CTE) Kullanarak Kompleks Analiz
-- Hedef kalori ile günlük alınan kalori arasındaki farkın analizi
WITH GunlukKaloriAlimi AS (
    SELECT 
        gba.kullanici_id,
        gba.tarih,
        SUM(b.kalori * gba.miktar / b.porsiyon_miktari) as alinan_kalori
    FROM 
        gunluk_besin_alimi gba
    INNER JOIN besinler b ON gba.besin_id = b.id
    GROUP BY 
        gba.kullanici_id, gba.tarih
),
HedefKalori AS (
    SELECT 
        o.kullanici_id,
        MAX(o.olcum_tarihi) as son_olcum_tarihi,
        FIRST_VALUE(o.gunluk_kalori) OVER (
            PARTITION BY o.kullanici_id 
            ORDER BY o.olcum_tarihi DESC
        ) as hedef_kalori
    FROM 
        olcumler o
    GROUP BY 
        o.kullanici_id
)
SELECT 
    k.ad_soyad,
    gka.tarih,
    gka.alinan_kalori,
    hk.hedef_kalori,
    CASE 
        WHEN gka.alinan_kalori > hk.hedef_kalori THEN 'Hedefin Üzerinde'
        WHEN gka.alinan_kalori < hk.hedef_kalori THEN 'Hedefin Altında'
        ELSE 'Hedefte'
    END as kalori_durum,
    gka.alinan_kalori - hk.hedef_kalori as kalori_farki
FROM 
    kullanicilar k
JOIN GunlukKaloriAlimi gka ON k.id = gka.kullanici_id
JOIN HedefKalori hk ON k.id = hk.kullanici_id
WHERE 
    gka.tarih BETWEEN DATE_SUB(CURRENT_DATE, INTERVAL 7 DAY) AND CURRENT_DATE
ORDER BY 
    k.ad_soyad, gka.tarih DESC;

-- 5. UNION ile Çoklu Sonuç Seti Birleştirme
-- Kilo kaybı ve kilo alımı hedefleyen kullanıcıların karşılaştırması
SELECT 
    'Kilo Verme' as hedef,
    COUNT(DISTINCT o.kullanici_id) as kullanici_sayisi,
    ROUND(AVG(o.vki), 2) as ortalama_vki,
    ROUND(AVG(o.gunluk_kalori), 0) as ortalama_gunluk_kalori
FROM 
    olcumler o
WHERE 
    o.hedef = 'kilo-verme'

UNION ALL

SELECT 
    'Kilo Alma' as hedef,
    COUNT(DISTINCT o.kullanici_id) as kullanici_sayisi,
    ROUND(AVG(o.vki), 2) as ortalama_vki,
    ROUND(AVG(o.gunluk_kalori), 0) as ortalama_gunluk_kalori
FROM 
    olcumler o
WHERE 
    o.hedef = 'kilo-alma'

UNION ALL

SELECT 
    'Kas Kazanma' as hedef,
    COUNT(DISTINCT o.kullanici_id) as kullanici_sayisi,
    ROUND(AVG(o.vki), 2) as ortalama_vki,
    ROUND(AVG(o.gunluk_kalori), 0) as ortalama_gunluk_kalori
FROM 
    olcumler o
WHERE 
    o.hedef = 'kas-kazanma';

-- 6. Korelasyonlu Alt Sorgular
-- Her kullanıcının en son VKİ ölçümünü bul
SELECT 
    k.id,
    k.ad_soyad,
    (
        SELECT o.vki
        FROM olcumler o
        WHERE o.kullanici_id = k.id
        ORDER BY o.olcum_tarihi DESC
        LIMIT 1
    ) as son_vki,
    (
        SELECT o.kilo
        FROM olcumler o
        WHERE o.kullanici_id = k.id
        ORDER BY o.olcum_tarihi DESC
        LIMIT 1
    ) as son_kilo,
    (
        SELECT o.olcum_tarihi
        FROM olcumler o
        WHERE o.kullanici_id = k.id
        ORDER BY o.olcum_tarihi DESC
        LIMIT 1
    ) as son_olcum_tarihi
FROM 
    kullanicilar k;

-- 7. Pencere Fonksiyonları (Window Functions)
-- Her kullanıcının kilo değişim trendini analiz et
SELECT 
    o.kullanici_id,
    k.ad_soyad,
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
    ) as degisim_yuzdesi,
    RANK() OVER (
        PARTITION BY o.kullanici_id 
        ORDER BY o.kilo
    ) as kilo_rank,
    PERCENT_RANK() OVER (
        PARTITION BY o.kullanici_id 
        ORDER BY o.kilo
    ) as yuzdelik_siralama
FROM 
    olcumler o
JOIN kullanicilar k ON o.kullanici_id = k.id
ORDER BY 
    o.kullanici_id, o.olcum_tarihi;

-- 8. CASE WHEN ile Koşullu Veri Sınıflandırma
-- Kullanıcıların VKİ durumlarına göre sınıflandırma ve istatistikler
SELECT 
    CASE 
        WHEN o.vki < 18.5 THEN 'Zayıf'
        WHEN o.vki BETWEEN 18.5 AND 24.9 THEN 'Normal'
        WHEN o.vki BETWEEN 25 AND 29.9 THEN 'Fazla Kilolu'
        ELSE 'Obez'
    END as vki_kategori,
    COUNT(DISTINCT o.kullanici_id) as kullanici_sayisi,
    ROUND(AVG(o.vki), 2) as ortalama_vki,
    MIN(o.vki) as minimum_vki,
    MAX(o.vki) as maksimum_vki,
    ROUND(AVG(o.gunluk_kalori), 0) as ortalama_kalori_ihtiyaci
FROM 
    olcumler o
GROUP BY 
    vki_kategori
ORDER BY 
    MIN(o.vki);

-- 9. Birden Fazla Grup ve Karmaşık Koşullar
-- Cinsiyete ve yaş gruplarına göre ortalama VKİ ve kalori ihtiyacı analizi
SELECT 
    o.cinsiyet,
    CASE 
        WHEN o.yas < 18 THEN '18 Altı'
        WHEN o.yas BETWEEN 18 AND 30 THEN '18-30'
        WHEN o.yas BETWEEN 31 AND 45 THEN '31-45'
        WHEN o.yas BETWEEN 46 AND 60 THEN '46-60'
        ELSE '60 Üzeri'
    END as yas_grubu,
    COUNT(DISTINCT o.kullanici_id) as kullanici_sayisi,
    ROUND(AVG(o.vki), 2) as ortalama_vki,
    ROUND(AVG(o.gunluk_kalori), 0) as ortalama_gunluk_kalori,
    ROUND(MIN(o.gunluk_kalori), 0) as minimum_kalori,
    ROUND(MAX(o.gunluk_kalori), 0) as maksimum_kalori
FROM 
    olcumler o
GROUP BY 
    o.cinsiyet, yas_grubu
ORDER BY 
    o.cinsiyet, 
    CASE 
        WHEN yas_grubu = '18 Altı' THEN 1
        WHEN yas_grubu = '18-30' THEN 2
        WHEN yas_grubu = '31-45' THEN 3
        WHEN yas_grubu = '46-60' THEN 4
        ELSE 5
    END;

-- 10. EXISTS ve NOT EXISTS ile İlişkili Sorgular
-- Antrenman kaydı olan ve olmayan kullanıcılar
SELECT 
    k.id,
    k.ad_soyad,
    k.email,
    'Antrenman Kaydı Var' as durum
FROM 
    kullanicilar k
WHERE 
    EXISTS (
        SELECT 1 
        FROM antrenman_gunlugu ag
        WHERE ag.kullanici_id = k.id
    )

UNION ALL

SELECT 
    k.id,
    k.ad_soyad,
    k.email,
    'Antrenman Kaydı Yok' as durum
FROM 
    kullanicilar k
WHERE 
    NOT EXISTS (
        SELECT 1 
        FROM antrenman_gunlugu ag
        WHERE ag.kullanici_id = k.id
    );

-- 11. PIVOT Tablo İşlevi (MySQL'de özel teknikle)
-- Kullanıcıların hafta içi günlerine göre antrenman dağılımı
SELECT 
    k.id,
    k.ad_soyad,
    SUM(CASE WHEN DAYOFWEEK(ag.tarih) = 2 THEN 1 ELSE 0 END) as Pazartesi,
    SUM(CASE WHEN DAYOFWEEK(ag.tarih) = 3 THEN 1 ELSE 0 END) as Sali,
    SUM(CASE WHEN DAYOFWEEK(ag.tarih) = 4 THEN 1 ELSE 0 END) as Carsamba,
    SUM(CASE WHEN DAYOFWEEK(ag.tarih) = 5 THEN 1 ELSE 0 END) as Persembe,
    SUM(CASE WHEN DAYOFWEEK(ag.tarih) = 6 THEN 1 ELSE 0 END) as Cuma,
    SUM(CASE WHEN DAYOFWEEK(ag.tarih) = 7 THEN 1 ELSE 0 END) as Cumartesi,
    SUM(CASE WHEN DAYOFWEEK(ag.tarih) = 1 THEN 1 ELSE 0 END) as Pazar,
    COUNT(*) as Toplam_Antrenman
FROM 
    kullanicilar k
LEFT JOIN antrenman_gunlugu ag ON k.id = ag.kullanici_id
GROUP BY 
    k.id, k.ad_soyad;

-- 12. Dinamik Kategorik Analiz
-- Egzersiz kategorilerine göre popülerlik ve ortalama zorluk derecesi
SELECT 
    ek.kategori_adi,
    COUNT(DISTINCT e.id) as egzersiz_sayisi,
    COUNT(ag.id) as yapilma_sayisi,
    COUNT(DISTINCT ag.kullanici_id) as yapan_kullanici_sayisi,
    ROUND(AVG(ag.zorluk_derecesi), 1) as ortalama_zorluk
FROM 
    egzersiz_kategorileri ek
LEFT JOIN egzersizler e ON ek.id = e.kategori_id
LEFT JOIN antrenman_gunlugu ag ON e.id = ag.egzersiz_id
GROUP BY 
    ek.id, ek.kategori_adi
ORDER BY 
    yapilma_sayisi DESC;

-- 13. Kullanıcının Beslenme Analizi (Donut Chart için veri)
-- Kullanıcının günlük besin alımındaki makro besin dağılımı
SELECT 
    k.id,
    k.ad_soyad,
    SUM(b.protein * gba.miktar / b.porsiyon_miktari) as toplam_protein,
    SUM(b.karbonhidrat * gba.miktar / b.porsiyon_miktari) as toplam_karbonhidrat,
    SUM(b.yag * gba.miktar / b.porsiyon_miktari) as toplam_yag,
    ROUND(
        100 * SUM(b.protein * gba.miktar / b.porsiyon_miktari * 4) / 
        SUM(b.kalori * gba.miktar / b.porsiyon_miktari), 1
    ) as protein_yuzdesi,
    ROUND(
        100 * SUM(b.karbonhidrat * gba.miktar / b.porsiyon_miktari * 4) / 
        SUM(b.kalori * gba.miktar / b.porsiyon_miktari), 1
    ) as karbonhidrat_yuzdesi,
    ROUND(
        100 * SUM(b.yag * gba.miktar / b.porsiyon_miktari * 9) / 
        SUM(b.kalori * gba.miktar / b.porsiyon_miktari), 1
    ) as yag_yuzdesi
FROM 
    kullanicilar k
INNER JOIN gunluk_besin_alimi gba ON k.id = gba.kullanici_id
INNER JOIN besinler b ON gba.besin_id = b.id
WHERE 
    k.id = 1  -- Belirli bir kullanıcı için
    AND gba.tarih = CURRENT_DATE
GROUP BY 
    k.id, k.ad_soyad;

-- ========================================
-- FONKSİYONLAR VE TRİGGER'LAR
-- ========================================

-- İdeal kilo hesaplama fonksiyonu
DELIMITER //
CREATE FUNCTION IF NOT EXISTS hesapla_ideal_kilo(boy INT, cinsiyet ENUM('erkek', 'kadin'))
RETURNS DECIMAL(5,2)
DETERMINISTIC
BEGIN
    DECLARE ideal_kilo DECIMAL(5,2);
    
    IF cinsiyet = 'erkek' THEN
        SET ideal_kilo = (boy - 100) - ((boy - 100) * 0.10);
    ELSE
        SET ideal_kilo = (boy - 100) - ((boy - 100) * 0.15);
    END IF;
    
    RETURN ideal_kilo;
END//
DELIMITER ;

-- Ölçüm ekleme trigger'ı
DELIMITER //
CREATE TRIGGER IF NOT EXISTS olcum_ekle_oncesi
BEFORE INSERT ON olcumler
FOR EACH ROW
BEGIN
    SET NEW.ideal_kilo = hesapla_ideal_kilo(NEW.boy, NEW.cinsiyet);
END//
DELIMITER ;

-- Ölçüm güncelleme trigger'ı
DELIMITER //
CREATE TRIGGER IF NOT EXISTS olcum_guncelle_oncesi
BEFORE UPDATE ON olcumler
FOR EACH ROW
BEGIN
    SET NEW.ideal_kilo = hesapla_ideal_kilo(NEW.boy, NEW.cinsiyet);
END//
DELIMITER ;

-- ========================================
-- YARDIMCI TABLOLAR
-- ========================================

-- Silinen kullanıcılar için yedek tablo
CREATE TABLE IF NOT EXISTS silinen_kullanicilar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    original_id INT,
    ad_soyad VARCHAR(100),
    email VARCHAR(100),
    telefon VARCHAR(20),
    dogum_tarihi DATE,
    cinsiyet ENUM('erkek', 'kadin'),
    silinme_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Kullanıcı silme trigger'ı
DELIMITER //
CREATE TRIGGER IF NOT EXISTS kullanici_silme_oncesi
BEFORE DELETE ON kullanicilar
FOR EACH ROW
BEGIN
    -- Silinen kullanıcının bilgilerini yedek tabloya kaydet
    INSERT INTO silinen_kullanicilar (
        original_id,
        ad_soyad,
        email,
        telefon,
        dogum_tarihi,
        cinsiyet
    )
    VALUES (
        OLD.id,
        OLD.ad_soyad,
        OLD.email,
        OLD.telefon,
        OLD.dogum_tarihi,
        OLD.cinsiyet
    );

    -- İlişkili kayıtları NULL olarak işaretle
    UPDATE olcumler SET kullanici_id = NULL WHERE kullanici_id = OLD.id;
    UPDATE programlar SET kullanici_id = NULL WHERE kullanici_id = OLD.id;
    UPDATE antrenman_gunlugu SET kullanici_id = NULL WHERE kullanici_id = OLD.id;
    UPDATE vucut_olculeri SET kullanici_id = NULL WHERE kullanici_id = OLD.id;
    UPDATE gunluk_besin_alimi SET kullanici_id = NULL WHERE kullanici_id = OLD.id;
    UPDATE su_takibi SET kullanici_id = NULL WHERE kullanici_id = OLD.id;
    UPDATE kullanici_hedefleri SET kullanici_id = NULL WHERE kullanici_id = OLD.id;
    UPDATE kullanici_rozetleri SET kullanici_id = NULL WHERE kullanici_id = OLD.id;
    UPDATE bildirimler SET kullanici_id = NULL WHERE kullanici_id = OLD.id;
END//
DELIMITER ; 