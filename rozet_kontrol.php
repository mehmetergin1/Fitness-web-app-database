<?php
require_once 'config.php';

class RozetKontrol {
    private $conn;
    private $kullanici_id;

    public function __construct($conn, $kullanici_id) {
        $this->conn = $conn;
        $this->kullanici_id = $kullanici_id;
    }

    // Rozet kazanılıp kazanılmadığını kontrol et
    private function rozetKontrolEt($rozet_id) {
        $stmt = $this->conn->prepare("SELECT id FROM kullanici_rozetleri WHERE kullanici_id = :kullanici_id AND rozet_id = :rozet_id");
        $stmt->execute([
            ':kullanici_id' => $this->kullanici_id,
            ':rozet_id' => $rozet_id
        ]);
        return $stmt->rowCount() === 0;
    }

    // Rozet ver ve bildirim göster
    private function rozetVer($rozet_id) {
        if ($this->rozetKontrolEt($rozet_id)) {
            try {
                // Rozet bilgilerini al
                $stmt = $this->conn->prepare("SELECT rozet_adi, aciklama FROM rozetler WHERE id = :rozet_id");
                $stmt->execute([':rozet_id' => $rozet_id]);
                $rozet = $stmt->fetch(PDO::FETCH_ASSOC);

                // Rozeti kaydet
                $stmt = $this->conn->prepare("INSERT INTO kullanici_rozetleri (kullanici_id, rozet_id, kazanilma_tarihi, durum) VALUES (:kullanici_id, :rozet_id, CURRENT_DATE, 'aktif')");
                $success = $stmt->execute([
                    ':kullanici_id' => $this->kullanici_id,
                    ':rozet_id' => $rozet_id
                ]);

                if ($success) {
                    // JavaScript ile bildirim göster
                    echo "<script>
                        alert('Tebrikler! \"" . $rozet['rozet_adi'] . "\" rozetini kazandınız!\\n" . $rozet['aciklama'] . "');
                    </script>";
                }
                return $success;
            } catch(PDOException $e) {
                error_log("Rozet verme hatası: " . $e->getMessage());
                return false;
            }
        }
        return false;
    }

    // İlk Adım Rozeti
    public function ilkAdimRozetiKontrol() {
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM olcumler WHERE kullanici_id = :kullanici_id");
        $stmt->execute([':kullanici_id' => $this->kullanici_id]);
        if ($stmt->fetchColumn() > 0) {
            $this->rozetVer(1);
        }
    }

    // Düzenli Takipçi Rozeti
    public function duzenliTakipciRozetiKontrol() {
        $stmt = $this->conn->prepare("
            SELECT COUNT(DISTINCT DATE(olcum_tarihi)) as giris_sayisi
            FROM olcumler 
            WHERE kullanici_id = :kullanici_id 
            AND olcum_tarihi >= DATE_SUB(CURRENT_DATE, INTERVAL 7 DAY)
        ");
        $stmt->execute([':kullanici_id' => $this->kullanici_id]);
        if ($stmt->fetchColumn() >= 7) {
            $this->rozetVer(2);
        }
    }

    // Kilo Kaybı Ustası Rozeti
    public function kiloKaybiUstasiRozetiKontrol() {
        $stmt = $this->conn->prepare("
            SELECT 
                ilk_olcum.kilo as baslangic_kilo,
                son_olcum.kilo as son_kilo
            FROM 
                (SELECT kilo FROM olcumler 
                 WHERE kullanici_id = :kullanici_id 
                 ORDER BY olcum_tarihi ASC LIMIT 1) as ilk_olcum,
                (SELECT kilo FROM olcumler 
                 WHERE kullanici_id = :kullanici_id 
                 ORDER BY olcum_tarihi DESC LIMIT 1) as son_olcum
        ");
        $stmt->execute([':kullanici_id' => $this->kullanici_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result && ($result['baslangic_kilo'] - $result['son_kilo'] >= 5)) {
            $this->rozetVer(3);
        }
    }

    // Kas İnşaacısı Rozeti
    public function kasInşaacisiRozetiKontrol() {
        $stmt = $this->conn->prepare("
            SELECT 
                ilk_olcum.kilo as baslangic_kilo,
                son_olcum.kilo as son_kilo
            FROM 
                (SELECT kilo FROM olcumler 
                 WHERE kullanici_id = :kullanici_id 
                 ORDER BY olcum_tarihi ASC LIMIT 1) as ilk_olcum,
                (SELECT kilo FROM olcumler 
                 WHERE kullanici_id = :kullanici_id 
                 ORDER BY olcum_tarihi DESC LIMIT 1) as son_olcum
        ");
        $stmt->execute([':kullanici_id' => $this->kullanici_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result && ($result['son_kilo'] - $result['baslangic_kilo'] >= $result['baslangic_kilo'] * 0.1)) {
            $this->rozetVer(6);
        }
    }

    // Çaylak Mentee Rozeti
    public function menteeRozetiKontrol() {
        $stmt = $this->conn->prepare("
            SELECT COUNT(*) FROM mentor_randevulari 
            WHERE kullanici_id = :kullanici_id AND durum = 'tamamlandi'
        ");
        $stmt->execute([':kullanici_id' => $this->kullanici_id]);
        if ($stmt->fetchColumn() > 0) {
            $this->rozetVer(8);
        }
    }

    // Su Perisi Rozeti
    public function suPerisiRozetiKontrol() {
        $stmt = $this->conn->prepare("
            SELECT COUNT(*) as gun_sayisi
            FROM su_takibi
            WHERE kullanici_id = :kullanici_id 
            AND miktar >= 2500
            AND tarih >= DATE_SUB(CURRENT_DATE, INTERVAL 30 DAY)
        ");
        $stmt->execute([':kullanici_id' => $this->kullanici_id]);
        if ($stmt->fetchColumn() >= 30) {
            $this->rozetVer(5);
        }
    }

    // Çelik Disiplin Rozeti
    public function celikDisiplinRozetiKontrol() {
        $stmt = $this->conn->prepare("
            SELECT COUNT(DISTINCT DATE(tarih)) as antrenman_gunleri
            FROM antrenman_gunlugu
            WHERE kullanici_id = :kullanici_id 
            AND tarih >= DATE_SUB(CURRENT_DATE, INTERVAL 90 DAY)
        ");
        $stmt->execute([':kullanici_id' => $this->kullanici_id]);
        if ($stmt->fetchColumn() >= 90) {
            $this->rozetVer(9);
        }
    }

    // Fitness Üstadı Rozeti
    public function fitnessUstadiRozetiKontrol() {
        $stmt = $this->conn->prepare("
            SELECT COUNT(*) as rozet_sayisi 
            FROM kullanici_rozetleri 
            WHERE kullanici_id = :kullanici_id AND rozet_id != 10
        ");
        $stmt->execute([':kullanici_id' => $this->kullanici_id]);
        if ($stmt->fetchColumn() >= 8) { // Diğer tüm rozetleri kazandıysa
            $this->rozetVer(10);
        }
    }

    // Tüm rozetleri kontrol et
    public function tumRozetleriKontrolEt() {
        $this->ilkAdimRozetiKontrol();
        $this->duzenliTakipciRozetiKontrol();
        $this->kiloKaybiUstasiRozetiKontrol();
        $this->kasInşaacisiRozetiKontrol();
        $this->suPerisiRozetiKontrol();
        $this->menteeRozetiKontrol();
        $this->celikDisiplinRozetiKontrol();
        $this->fitnessUstadiRozetiKontrol();
    }
} 