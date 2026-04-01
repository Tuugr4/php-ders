<?php
function paraYaz($sayi)
{
    return number_format($sayi, 2, ',', '.') . ' TL';
}

$urunAdi = isset($_POST["urun_adi"]) ? trim($_POST["urun_adi"]) : "";
$urunFiyati = isset($_POST["urun_fiyati"]) ? (float) $_POST["urun_fiyati"] : 0;
$adet = isset($_POST["adet"]) ? (int) $_POST["adet"] : 0;
$kdvOrani = isset($_POST["kdv_orani"]) ? (float) $_POST["kdv_orani"] : 0;
$indirimKodu = isset($_POST["indirim_kodu"]) ? trim($_POST["indirim_kodu"]) : "";

$hatalar = array();

if ($urunAdi == "") {
    $hatalar[] = "Ürün adı boş bırakılamaz.";
}

if (!isset($_POST["urun_fiyati"]) || $_POST["urun_fiyati"] === "" || !is_numeric($_POST["urun_fiyati"]) || $urunFiyati < 0) {
    $hatalar[] = "Ürün fiyatı doğru girilmelidir.";
}

if (!isset($_POST["adet"]) || $_POST["adet"] === "" || filter_var($_POST["adet"], FILTER_VALIDATE_INT) === false || $adet <= 0) {
    $hatalar[] = "Adet bilgisi 1 veya daha büyük tam sayı olmalıdır.";
}

if (!isset($_POST["kdv_orani"]) || $_POST["kdv_orani"] === "" || !is_numeric($_POST["kdv_orani"])) {
    $hatalar[] = "KDV oranı sayı olmalıdır.";
}

if ($kdvOrani < 0 || $kdvOrani > 20) {
    $hatalar[] = "KDV oranı 0 ile 20 arasında olmalıdır.";
}

$indirimOrani = 0;

if ($indirimKodu != "") {
    if (preg_match('/(\d{1,2})$/', $indirimKodu, $bulunan)) {
        $indirimOrani = (int) $bulunan[1];
    } else {
        $hatalar[] = "İndirim kodunun sonunda sayı olmalıdır. Örnek: IND80";
    }
}

$araToplam = 0;
$kdvTutari = 0;
$indirimTutari = 0;
$genelToplam = 0;

if (count($hatalar) == 0) {
    $araToplam = $urunFiyati * $adet;
    $kdvTutari = $araToplam * $kdvOrani / 100;
    $indirimTutari = $araToplam * $indirimOrani / 100;
    $genelToplam = $araToplam + $kdvTutari - $indirimTutari;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soru 2 - Sonuç</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="card">
        <h1>Sepet Sonucu</h1>

        <?php if (count($hatalar) > 0): ?>
            <div class="message error">
                <?php foreach ($hatalar as $hata): ?>
                    <p><?php echo htmlspecialchars($hata, ENT_QUOTES, 'UTF-8'); ?></p>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="summary">
                <p><strong>Ürün Adı:</strong> <?php echo htmlspecialchars($urunAdi, ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Birim Fiyat:</strong> <?php echo paraYaz($urunFiyati); ?></p>
                <p><strong>Adet:</strong> <?php echo $adet; ?></p>
                <p><strong>Ara Toplam:</strong> <?php echo paraYaz($araToplam); ?></p>
                <p><strong>KDV Tutarı:</strong> <?php echo paraYaz($kdvTutari); ?></p>
                <p><strong>İndirim Kodu:</strong> <?php echo $indirimKodu != "" ? htmlspecialchars($indirimKodu, ENT_QUOTES, 'UTF-8') : 'Yok'; ?></p>
                <p><strong>İndirim Oranı:</strong> %<?php echo $indirimOrani; ?></p>
                <p><strong>İndirim Tutarı:</strong> <?php echo paraYaz($indirimTutari); ?></p>
                <p class="total"><strong>Genel Toplam:</strong> <?php echo paraYaz($genelToplam); ?></p>
            </div>
        <?php endif; ?>

        <a class="back-link" href="index.html">Geri Dön</a>
    </main>
</body>
</html>
