-- Mentor tabloları oluşturma
CREATE TABLE IF NOT EXISTS mentor_kategorileri (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kategori_adi VARCHAR(50) NOT NULL,
    aciklama TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    guncelleme_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS mentorler (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ad_soyad VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    sifre VARCHAR(255),
    uzmanlik_alani VARCHAR(100),
    deneyim_yili INT,
    fiyat_kategori ENUM('ucuz', 'orta', 'pahalı') NOT NULL,
    aylik_ucret DECIMAL(10,2),
    profil_fotografi VARCHAR(255),
    biografisi TEXT,
    sertifikalar TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    guncelleme_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS mentor_randevulari (
    id INT AUTO_INCREMENT PRIMARY KEY,
    mentor_id INT,
    kullanici_id INT,
    randevu_tarihi DATETIME NOT NULL,
    durum ENUM('beklemede', 'onaylandi', 'iptal_edildi', 'tamamlandi') DEFAULT 'beklemede',
    mentor_notu TEXT,
    notlar TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    guncelleme_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (mentor_id) REFERENCES mentorler(id),
    FOREIGN KEY (kullanici_id) REFERENCES kullanicilar(id)
);

-- Örnek veriler
INSERT INTO mentor_kategorileri (kategori_adi, aciklama) VALUES
('Kilo Verme', 'Kilo verme konusunda uzmanlaşmış mentorlar'),
('Kas Kazanma', 'Kas kütlesi kazanma konusunda uzmanlaşmış mentorlar'),
('Beslenme', 'Beslenme konusunda uzmanlaşmış diyetisyenler'),
('Performans', 'Spor performansını artırma konusunda uzmanlaşmış mentorlar');

INSERT INTO mentorler (ad_soyad, email, uzmanlik_alani, deneyim_yili, fiyat_kategori, aylik_ucret, biografisi) VALUES
('Recep Güngördü', 'recep@example.com', 'Kilo Verme', 5, 'ucuz', 300.00, 'Merhaba, ben Recep Güngördü! Spor Akademisi mezunu ve 5 yıllık fitness eğitmeni olarak size hizmet vermekten mutluluk duyuyorum. 30 yaşında, eski bir obezite hastası olarak kendi yolculuğumdan çok şey öğrendim ve 45 kilo vererek hayatımı değiştirdim. Şimdi amacım, sizin de benzer bir değişim yaşamanıza yardımcı olmak. Daima yanınızda olacak, her adımınızda size destek verecek bir mentor arıyorsanız, doğru yerdesiniz! Beslenme ve egzersiz planlarımla, kısa sürede sağlıklı kilo vermenizi sağlayacağım.'),

('Sultan Hakyemez', 'sultan@example.com', 'Beslenme', 8, 'orta', 500.00, 'Beslenme ve Diyetetik bölümünden mezun olduktan sonra, 8 yıl boyunca sayısız danışana sağlıklı beslenme konusunda rehberlik ettim. Ben Sultan Hakyemez, 34 yaşında bir beslenme uzmanıyım. Çeşitli ulusal dergilerde beslenme köşesi yazarı olarak çalıştım ve iki kitap yayınladım. Özellikle sporcu beslenmesi ve kronik hastalıklarda beslenme konusunda uzmanlaştım. Birlikte çalıştığımızda, sadece ne yediğinizi değil, neden yediğinizi de anlamaya odaklanacağız. Amacım sadece fiziksel görünümünüzü değil, yaşam kalitenizi de iyileştirmek. Vegan ve vejetaryen beslenmeler konusunda da özel programlar hazırlıyorum.'),

('Uzay Çelik', 'uzay@example.com', 'Performans', 12, 'pahalı', 1000.00, 'Profesyonel bir sporcu olarak başlayan kariyerimde, Olimpiyat Oyunları\'nda ülkemizi temsil ettim ve birçok madalya kazandım. Şimdi, 12 yıllık deneyimimi sizlerle paylaşıyorum. Ben Uzay Çelik, 38 yaşında, fitness ve atletik performans konusunda Türkiye\'nin önde gelen uzmanlarından biriyim. ABD\'de aldığım ileri düzey antrenörlük sertifikaları ve çalıştırdığım profesyonel sporcularla elde ettiğim başarılar, metodlarımın etkisini kanıtlıyor. Dünyaca ünlü sporcuların da tercihi olan özel antrenman tekniklerim ve beslenme programlarımla, hedeflerinize en kısa sürede ulaşmanızı sağlayacağım. Premium paketimle, 7/24 iletişim imkanı ve tamamen kişiselleştirilmiş programlar sunuyorum.'),

('Zeynep Şahin', 'zeynep@example.com', 'Kas Kazanma', 7, 'orta', 500.00, 'Fitness yarışmacısı ve IFBB Pro kart sahibiyim. Doğal yollardan kas kütlesi kazanma ve vücut geliştirme konusunda danışmanlık yapıyorum.'),

('Can Özkan', 'can@example.com', 'Kilo Verme', 3, 'ucuz', 300.00, 'Kişisel deneyimlerimden yola çıkarak 50kg fazla kilomdan kurtuldum ve şimdi başkalarına da aynı yolculukta yardımcı oluyorum. Motivasyon ve kilo verme stratejileri konusunda uzmanım.'); 