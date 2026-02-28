# Asker Kayıt Sistemi

Modern ve kullanışlı bir askeri personel kayıt ve yönetim sistemi.

## 📋 Özellikler

- **Güvenli Giriş Sistemi** - Oturum tabanlı kimlik doğrulama
- **Personel Kaydı** - Yeni asker bilgilerini veritabanına ekleme
- **Liste Görünümü** - Kayıtlı tüm askerleri tablo halinde görüntüleme
- **Modern Arayüz** - Temiz ve profesyonel UI tasarımı

## 🛠️ Gereksinimler

- PHP 7.4+
- MySQL / MariaDB
- Web Sunucusu (Apache/Nginx)

## 🚀 Kurulum

### 1. Projeyi Klonlayın
```bash
git clone https://github.com/kullanici/askeriye.git
```

### 2. Veritabanı Oluşturun
MySQL'de `calismalar` adında bir veritabanı oluşturun:

```sql
CREATE DATABASE calismalar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 3. Veritabanı Bağlantısını Yapılandırın
`askeriyedashboard.php` dosyasındaki bağlantı bilgilerini düzenleyin:

```php
$pdo = new PDO("mysql:host=localhost;dbname=calismalar;charset=utf8mb4", "root", "SIFRENIZ");
```

| Parametre | Açıklama |
|-----------|----------|
| host | Veritabanı sunucusu (localhost) |
| dbname | Veritabanı adı (calismalar) |
| root | MySQL kullanıcı adı |
| SIFRENIZ | MySQL şifreniz |

### 4. Uygulamayı Çalıştırın
Web sunucunuzda projeyi açarak kullanmaya başlayabilirsiniz.

## 📁 Dosya Yapısı

```
askeriye/
├── index.php              # Giriş sayfası (Yönlendirme)
├── hesapgiris.php        # Kullanıcı giriş sayfası
├── askeriyedashboard.php # Ana dashboard ve işlemler
└── README.md             # Bu dosya
```

## 🔐 Giriş Bilgileri

| Alan | Değer |
|------|-------|
| Kullanıcı Adı | `kullanici` |
| Şifre | `1234` |

> ⚠️ **Güvenlik Uyarısı:** Üretim ortamında bu bilgileri mutlaka değiştirin!

## 💻 Kullanım

1. Tarayıcıdan uygulamaya erişin
2. Giriş bilgileriyle oturum açın
3. "Yeni Asker Ekle" formundan personel ekleyin
4. Kayıtlı askerleri tablodan görüntüleyin

## 🖼️ Ekran Görüntüleri

### Giriş Sayfası
Modern gradient arka plan ile şık bir giriş formu.

### Dashboard
- Personnel ekleme formu
- Kayıtlı personeli listeleyen tablo

## 🛠️ Teknolojiler

- **PHP** - Sunucu tarafı programlama
- **MySQL** - Veritabanı
- **PDO** - Veritabanı bağlantısı
- **HTML5/CSS3** -Frontend
- **Modern UI** - Glassmorphism tasarım



