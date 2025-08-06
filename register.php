<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ad_soyad = $_POST['ad_soyad'];
    $email = $_POST['email'];
    $sifre = password_hash($_POST['sifre'], PASSWORD_DEFAULT);
    $telefon = $_POST['telefon'];
    $dogum_tarihi = $_POST['dogum_tarihi'];
    $cinsiyet = $_POST['cinsiyet'];

    try {
        $stmt = $conn->prepare("INSERT INTO kullanicilar (ad_soyad, email, sifre, telefon, dogum_tarihi, cinsiyet) 
                               VALUES (:ad_soyad, :email, :sifre, :telefon, :dogum_tarihi, :cinsiyet)");
        $stmt->execute([
            ':ad_soyad' => $ad_soyad,
            ':email' => $email,
            ':sifre' => $sifre,
            ':telefon' => $telefon,
            ':dogum_tarihi' => $dogum_tarihi,
            ':cinsiyet' => $cinsiyet
        ]);
        
        // Başarılı kayıt mesajı
        echo "<div class='success'>Kayıt başarıyla tamamlandı! Giriş yapabilirsiniz.</div>";
        header("refresh:2;url=login.php"); // 2 saniye sonra login sayfasına yönlendir
        exit();
    } catch(PDOException $e) {
        if ($e->getCode() == 23000) { // Duplicate entry hatası
            echo "<div class='error'>Bu e-posta adresi zaten kullanılıyor!</div>";
        } else {
            echo "<div class='error'>Kayıt hatası: " . $e->getMessage() . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kayıt Ol - Fitness Rehberi</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="form-container">
        <h2>Kayıt Ol</h2>
        <form method="POST" action="register.php">
            <div class="form-group">
                <label for="ad_soyad">Ad Soyad:</label>
                <input type="text" id="ad_soyad" name="ad_soyad" required>
            </div>

            <div class="form-group">
                <label for="email">E-posta:</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="sifre">Şifre:</label>
                <input type="password" id="sifre" name="sifre" required>
            </div>

            <div class="form-group">
                <label for="telefon">Telefon:</label>
                <input type="tel" id="telefon" name="telefon" pattern="[0-9]{10}" placeholder="5XX1234567" required>
            </div>

            <div class="form-group">
                <label for="dogum_tarihi">Doğum Tarihi:</label>
                <input type="date" id="dogum_tarihi" name="dogum_tarihi" required>
            </div>

            <div class="form-group">
                <label for="cinsiyet">Cinsiyet:</label>
                <select id="cinsiyet" name="cinsiyet" required>
                    <option value="erkek">Erkek</option>
                    <option value="kadin">Kadın</option>
                </select>
            </div>

            <button type="submit">Kayıt Ol</button>
        </form>
        <p>Zaten hesabınız var mı? <a href="login.php">Giriş yapın</a></p>
    </div>
</body>
</html> 