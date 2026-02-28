<?php
session_start();
$sifre = "1234";
$kullanici = "kullanici";
$sifr = $_POST["sifre"] ?? '';
$kullan = $_POST["kullanici"] ?? '';
$mesaj = '';

if ($sifr === '' && $kullan === '') {
    $mesaj = "Lütfen bilgilerinizi giriniz";
} elseif ($kullanici === $kullan && $sifr === $sifre) {
    $_SESSION["admin_logged_in"] = true;
    header("Location: askeriyedashboard.php");
    exit("Dashboard'a yönlendiriliyorsunuz...");
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş - Yönetim Paneli</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.07);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 2.5rem 2rem;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.37);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }

        h1 {
            text-align: center;
            margin-bottom: 2rem;
            font-size: 1.9rem;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .form-group {
            margin-bottom: 1.6rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
            font-weight: 500;
        }

        input {
            width: 100%;
            padding: 0.9rem 1.1rem;
            border: none;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.15);
            color: white;
            font-size: 1.05rem;
            transition: all 0.25s ease;
        }

        input::placeholder {
            color: rgba(255, 255, 255, 0.55);
        }

        input:focus {
            outline: none;
            background: rgba(255, 255, 255, 0.25);
            box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.3);
        }

        button {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(90deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.45);
        }

        .error {
            color: #ff9eae;
            text-align: center;
            margin-top: 1.2rem;
            font-size: 0.95rem;
            background: rgba(255, 105, 135, 0.15);
            padding: 0.8rem;
            border-radius: 8px;
            border: 1px solid rgba(255, 105, 135, 0.3);
        }
    </style>
</head>
<body>

    <div class="login-container">
        <h1>Yönetim Paneli</h1>

        <form method="post">
            <div class="form-group">
                <label for="kullanici">Kullanıcı Adı</label>
                <input type="text" id="kullanici" name="kullanici" placeholder="Kullanıcı adınızı girin" required>
            </div>

            <div class="form-group">
                <label for="sifre">Şifre</label>
                <input type="password" id="sifre" name="sifre" placeholder="Şifrenizi girin" required>
            </div>

            <button type="submit">Giriş Yap</button>
        </form>

        <?php if ($mesaj !== ''): ?>
            <div class="error">
                <?= htmlspecialchars($mesaj) ?>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>