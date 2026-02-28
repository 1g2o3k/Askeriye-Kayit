<?php
session_start();

if (empty($_SESSION["admin_logged_in"])) {
    header("Location: hesapgiris.php");
    exit();
}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", "$usr", "$psw");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Veritabanı bağlantı hatası: " . htmlspecialchars($e->getMessage()));
}

// Tablo yoksa oluştur (bir kere çalışsın diye IF NOT EXISTS kullanıyoruz)
try {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS askerler (
            id       INT AUTO_INCREMENT PRIMARY KEY,
            ad       VARCHAR(50) NOT NULL,
            soy_ad   VARCHAR(50) NOT NULL,
            yas      INT,
            boy      INT,
            kilo     INT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
} catch (PDOException $e) {
    // sessiz geç (zaten varsa hata vermesin)
}

// Ekleme işlemi — sadece POST ve doluysa
$mesaj = '';
$mesaj_tipi = 'error';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ad     = trim($_POST['ad']     ?? '');
    $soy_ad = trim($_POST['soy_ad'] ?? '');
    $yas    = trim($_POST['yas']    ?? '');
    $boy    = trim($_POST['boy']    ?? '');
    $kilo   = trim($_POST['kilo']   ?? '');

    if ($ad !== '' && $soy_ad !== '') {
        try {
            $stmt = $pdo->prepare("INSERT INTO askerler (ad, soy_ad, yas, boy, kilo) VALUES (?,?,?,?,?)");
            $stmt->execute([$ad, $soy_ad, $yas ?: null, $boy ?: null, $kilo ?: null]);
            $mesaj = "Asker başarıyla eklendi!";
            $mesaj_tipi = 'success';
        } catch (PDOException $e) {
            $mesaj = "Ekleme hatası: " . $e->getMessage();
        }
    } else {
        $mesaj = "Ad ve Soyad alanları zorunludur!";
    }
}

// Tüm kayıtları çek
try {
    $stmt = $pdo->query("SELECT * FROM askerler ORDER BY id DESC");
    $askerler = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $askerler = [];
    $mesaj = "Kayıtlar çekilemedi: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asker Kayıt Sistemi</title>
    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3f37c9;
            --success: #4cc9f0;
            --danger: #f72585;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
        }

        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: var(--dark);
            min-height: 100vh;
            padding: 2rem 1rem;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
        }

        h1 {
            color: white;
            text-align: center;
            margin-bottom: 2.5rem;
            font-size: 2.4rem;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }

        .card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
            margin-bottom: 2.5rem;
        }

        .card-header {
            background: var(--primary);
            color: white;
            padding: 1.4rem 2rem;
            font-size: 1.4rem;
            font-weight: 600;
        }

        .form-container {
            padding: 2rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.4rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        label {
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: #444;
        }

        input {
            padding: 0.9rem 1.1rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1.05rem;
            transition: all 0.2s;
        }

        input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67,97,238,0.2);
        }

        .btn {
            grid-column: 1 / -1;
            padding: 1rem;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s;
            margin-top: 1rem;
        }

        .btn:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(67,97,238,0.4);
        }

        .message {
            padding: 1rem;
            border-radius: 8px;
            margin: 1rem 2rem;
            text-align: center;
            font-weight: 500;
        }

        .success { background: #d4f4e2; color: #1e7e34; }
        .error   { background: #f8d7da; color: #b02a37; }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 1.1rem 1.2rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #f1f3f5;
            color: #495057;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.9rem;
        }

        tr:hover {
            background: #f8f9fa;
        }

        .empty {
            text-align: center;
            padding: 3rem;
            color: #6c757d;
            font-style: italic;
        }

        @media (max-width: 768px) {
            .form-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Asker Kayıt Sistemi</h1>

    <div class="card">
        <div class="card-header">Yeni Asker Ekle</div>
        <div class="form-container">

            <?php if ($mesaj): ?>
                <div class="message <?= $mesaj_tipi === 'success' ? 'success' : 'error' ?>">
                    <?= htmlspecialchars($mesaj) ?>
                </div>
            <?php endif; ?>

            <form method="post" class="form-grid">
                <div class="form-group">
                    <label for="ad">Ad *</label>
                    <input type="text" id="ad" name="ad" placeholder="Ad" required>
                </div>

                <div class="form-group">
                    <label for="soy_ad">Soyad *</label>
                    <input type="text" id="soy_ad" name="soy_ad" placeholder="Soyad" required>
                </div>

                <div class="form-group">
                    <label for="yas">Yaş</label>
                    <input type="number" id="yas" name="yas" placeholder="Yaş" min="0">
                </div>

                <div class="form-group">
                    <label for="boy">Boy (cm)</label>
                    <input type="number" id="boy" name="boy" placeholder="Boy" min="0">
                </div>

                <div class="form-group">
                    <label for="kilo">Kilo (kg)</label>
                    <input type="number" id="kilo" name="kilo" placeholder="Kilo" min="0">
                </div>

                <button type="submit" class="btn">Asker Ekle</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Kayıtlı Askerler</div>
        <div class="table-container">
            <?php if (empty($askerler)): ?>
                <div class="empty">Henüz kayıtlı asker bulunmuyor.</div>
            <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Ad</th>
                        <th>Soyad</th>
                        <th>Yaş</th>
                        <th>Boy (cm)</th>
                        <th>Kilo (kg)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($askerler as $row): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['ad']) ?></td>
                        <td><?= htmlspecialchars($row['soy_ad']) ?></td>
                        <td><?= $row['yas'] ?? '-' ?></td>
                        <td><?= $row['boy'] ?? '-' ?></td>
                        <td><?= $row['kilo'] ?? '-' ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>