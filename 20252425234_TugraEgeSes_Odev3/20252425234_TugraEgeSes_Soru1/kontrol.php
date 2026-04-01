<?php
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

$message = '';
$messageClass = 'error';

if ($username === '' || $password === '') {
    $message = 'Lütfen tüm alanları doldurunuz.';
} elseif ($username === 'admin' && $password === '1234') {
    $message = 'Giriş başarılı, hoş geldiniz admin.';
    $messageClass = 'success';
} else {
    $message = 'Kullanıcı adı veya şifre hatalı.';
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soru 1 - Sonuç</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="card">
        <h1>Giriş Sonucu</h1>
        <div class="message <?php echo $messageClass; ?>">
            <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
        </div>
        <a class="back-link" href="index.html">Geri Dön</a>
    </main>
</body>
</html>
