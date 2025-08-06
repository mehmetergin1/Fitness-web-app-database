-- Fitness Web Veritabanı Şeması (Birleştirilmiş)
CREATE DATABASE IF NOT EXISTS fitness_db;
USE fitness_db;

-- Ana tablolar (bağımlılık olmayan)
CREATE TABLE IF NOT EXISTS kullanicilar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ad_soyad VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    sifre VARCHAR(255),
    telefon VARCHAR(20),
    dogum_tarihi DATE,
    cinsiyet ENUM('erkek', 'kadin'),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    guncelleme_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS egzersiz_kategorileri (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kategori_adi VARCHAR(50) NOT NULL,
    aciklama TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    guncelleme_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS besin_kategorileri (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kategori_adi VARCHAR(50) NOT NULL,
    aciklama TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    guncelleme_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS rozetler (
    id INT AUTO_INCREMENT PRIMARY KEY,
    rozet_adi VARCHAR(100) NOT NULL,
    rozet_resmi VARCHAR(255),
    aciklama TEXT,
    kosullar TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    guncelleme_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);



-- Bağımlı tablolar
CREATE TABLE IF NOT EXISTS olcumler (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kullanici_id INT,
    boy FLOAT,
    kilo FLOAT,
    yas INT,
    cinsiyet ENUM('erkek', 'kadin'),
    aktivite_seviyesi ENUM('sedanter', 'hafif', 'orta', 'cokaktif'),
    hedef ENUM('kilo-verme', 'kilo-alma', 'kas-kazanma'),
    vki FLOAT,
    ideal_kilo FLOAT,
    vucut_yag_orani FLOAT,
    kas_orani FLOAT,
    gunluk_kalori INT,
    olcum_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    guncelleme_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kullanici_id) REFERENCES kullanicilar(id)
);

CREATE TABLE IF NOT EXISTS programlar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kullanici_id INT,
    hedef ENUM('kilo-verme', 'kilo-alma', 'kas-kazanma'),
    antrenman_programi TEXT,
    beslenme_programi TEXT,
    olusturma_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    guncelleme_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kullanici_id) REFERENCES kullanicilar(id)
);

CREATE TABLE IF NOT EXISTS egzersizler (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kategori_id INT,
    egzersiz_adi VARCHAR(100) NOT NULL,
    aciklama TEXT,
    hedef_kaslar VARCHAR(255),
    zorluk_seviyesi ENUM('Başlangıç', 'Orta', 'İleri') DEFAULT 'Orta',
    kalori_yakimi INT,
    video_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    guncelleme_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES egzersiz_kategorileri(id)
);

CREATE TABLE IF NOT EXISTS besinler (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kategori_id INT,
    besin_adi VARCHAR(100) NOT NULL,
    kalori FLOAT NOT NULL,
    protein FLOAT,
    karbonhidrat FLOAT,
    yag FLOAT,
    lif FLOAT,
    birim VARCHAR(20) DEFAULT 'gram',
    porsiyon_miktari INT DEFAULT 100,
    resim_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    guncelleme_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES besin_kategorileri(id)
);



-- Diğer bağımlı tablolar
CREATE TABLE IF NOT EXISTS antrenman_gunlugu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kullanici_id INT,
    egzersiz_id INT,
    tarih DATE NOT NULL,
    set_sayisi INT,
    tekrar_sayisi INT,
    agirlik FLOAT,
    sure INT,
    mesafe FLOAT,
    notlar TEXT,
    zorluk_derecesi INT CHECK (zorluk_derecesi BETWEEN 1 AND 10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    guncelleme_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kullanici_id) REFERENCES kullanicilar(id),
    FOREIGN KEY (egzersiz_id) REFERENCES egzersizler(id)
);

CREATE TABLE IF NOT EXISTS vucut_olculeri (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kullanici_id INT,
    tarih DATE NOT NULL,
    gogus FLOAT,
    kol FLOAT,
    bel FLOAT,
    kalca FLOAT,
    bacak FLOAT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    guncelleme_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kullanici_id) REFERENCES kullanicilar(id)
);

CREATE TABLE IF NOT EXISTS gunluk_besin_alimi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kullanici_id INT,
    besin_id INT,
    tarih DATE NOT NULL,
    ogun ENUM('Kahvaltı', 'Öğle Yemeği', 'Akşam Yemeği', 'Ara Öğün') NOT NULL,
    miktar FLOAT NOT NULL,
    notlar TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    guncelleme_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kullanici_id) REFERENCES kullanicilar(id),
    FOREIGN KEY (besin_id) REFERENCES besinler(id)
);

CREATE TABLE IF NOT EXISTS su_takibi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kullanici_id INT,
    tarih DATE NOT NULL,
    miktar INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    guncelleme_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kullanici_id) REFERENCES kullanicilar(id)
);

CREATE TABLE IF NOT EXISTS kullanici_hedefleri (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kullanici_id INT,
    hedef_turu VARCHAR(50) NOT NULL,
    hedef_degeri FLOAT,
    baslangic_degeri FLOAT,
    baslangic_tarihi DATE,
    bitis_tarihi DATE,
    durum ENUM('devam_ediyor', 'tamamlandi', 'iptal_edildi') DEFAULT 'devam_ediyor',
    notlar TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    guncelleme_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kullanici_id) REFERENCES kullanicilar(id)
);

CREATE TABLE IF NOT EXISTS kullanici_rozetleri (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kullanici_id INT,
    rozet_id INT,
    kazanilma_tarihi DATE NOT NULL,
    durum ENUM('aktif', 'pasif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    guncelleme_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kullanici_id) REFERENCES kullanicilar(id),
    FOREIGN KEY (rozet_id) REFERENCES rozetler(id)
);


CREATE TABLE IF NOT EXISTS bildirimler (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kullanici_id INT,
    baslik VARCHAR(100) NOT NULL,
    mesaj TEXT NOT NULL,
    okundu BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    guncelleme_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kullanici_id) REFERENCES kullanicilar(id)
);
-- Örnek veriler ekleme - Egzersiz kategorileri
INSERT INTO egzersiz_kategorileri (kategori_adi, aciklama) VALUES 
('Kardiyo', 'Kalp ve dolaşım sistemi sağlığını geliştiren egzersizler'),
('Kuvvet', 'Kas gücünü ve dayanıklılığını artıran egzersizler'),
('Esneklik', 'Eklem hareket aralığını geliştiren egzersizler'),
('HIIT', 'Yüksek Yoğunluklu Interval Antrenman egzersizleri'),
('Fonksiyonel', 'Günlük yaşam aktivitelerini destekleyen çoklu kas grubu egzersizleri');

-- Örnek veriler ekleme - Egzersizler
INSERT INTO egzersizler (kategori_id, egzersiz_adi, aciklama, hedef_kaslar, zorluk_seviyesi, kalori_yakimi) VALUES 
(1, 'Koşu', '30 dakika düzenli tempoda koşu', 'Bacak, Kalp-Damar', 'Orta', 300),
(2, 'Bench Press', 'Düz sırada göğüs üzerine ağırlık kaldırma', 'Göğüs, Triceps, Omuz', 'İleri', 150),
(2, 'Squat', 'Dizleri bükerek çömelme ve kalkma hareketi', 'Bacak, Gluteus, Çekirdek', 'İleri', 200),
(3, 'Yoga', 'Temel yoga akışı', 'Tüm Vücut', 'Başlangıç', 150),
(4, 'Burpee', 'Çömelik pozisyondan şınav ve sıçrama kombinasyonu', 'Tüm Vücut', 'İleri', 350);

-- Örnek veriler ekleme - Besin kategorileri
INSERT INTO besin_kategorileri (kategori_adi, aciklama) VALUES 
('Proteinler', 'Et, süt, yumurta ve bitkisel protein kaynakları'),
('Karbonhidratlar', 'Tahıllar, baklagiller ve nişastalı sebzeler'),
('Meyveler', 'Taze ve kurutulmuş meyveler'),
('Sebzeler', 'Yapraklı yeşillikler ve diğer sebzeler'),
('Yağlar', 'Sağlıklı ve işlenmiş yağlar');

-- Örnek veriler ekleme - Besinler
INSERT INTO besinler (kategori_id, besin_adi, kalori, protein, karbonhidrat, yag, lif) VALUES 
(1, 'Tavuk Göğsü', 165, 31, 0, 3.6, 0),
(1, 'Yumurta', 155, 13, 1.1, 11, 0),
(2, 'Yulaf', 389, 16.9, 66.3, 6.9, 10.6),
(3, 'Muz', 89, 1.1, 22.8, 0.3, 2.6),
(4, 'Brokoli', 34, 2.8, 6.6, 0.4, 2.6);

-- Daha fazla test verisi oluşturulabilir 

SHOW TABLES;
DESCRIBE olcumler;
DESCRIBE kullanicilar; 