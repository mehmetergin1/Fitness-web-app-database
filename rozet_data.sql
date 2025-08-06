-- Önce kullanıcı ekleme
INSERT INTO kullanicilar (ad_soyad, email, sifre) VALUES ('Test Kullanıcı', 'test@example.com', '123456');

-- Sonra rozet verileri
INSERT INTO rozetler (rozet_adi, aciklama, kosullar) VALUES 
('İlk Adım', 'Fitness yolculuğuna başladın', 'İlk ölçümünü kaydet'),
('Düzenli Takipçi', 'Arka arkaya 7 gün uygulamaya giriş yaptın', '7 gün arka arkaya giriş yap'),
('Kilo Kaybı Ustası', '5 kg kilo verdin', 'Toplamda 5 kg kilo ver'),
('Boks Makinesi', '30 gün boyunca HIIT antrenmanı yaptın', '30 gün HIIT antrenmanı yap'),
('Su Perisi', '30 gün boyunca günlük 2.5 litre su içtin', '30 gün en az 2.5 litre su iç'),
('Kas İnşaacısı', 'Vücut ağırlığının %10\'u kadar kas kütlesi kazandın', 'Vücut ağırlığının %10\'u kadar kas kütlesi kazan'),
('Koşu Maratoncusu', 'Toplam 100 km koştun', 'Toplam 100 km koş'),
('Çaylak Mentee', 'İlk mentor randevunu aldın', 'Bir mentordan danışmanlık al'),
('Çelik Disiplin', '90 gün boyunca antrenman rutinini bozmadın', '90 gün boyunca düzenli antrenman yap'),
('Fitness Üstadı', 'Tüm fitness hedeflerine ulaştın', 'Diğer tüm rozetleri topla');

-- En son kullanıcı-rozet ilişkileri
INSERT INTO kullanici_rozetleri (kullanici_id, rozet_id, kazanilma_tarihi) VALUES 
(1, 1, CURDATE()),
(1, 2, DATE_SUB(CURDATE(), INTERVAL 15 DAY)); 