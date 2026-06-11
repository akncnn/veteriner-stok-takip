# 🐾 Veteriner Stok Takip Sistemi

Veteriner klinikleri için geliştirilmiş, ilaç stok yönetimi ve satış takibi yapan özel web uygulaması. Sisteme erişim yalnızca yetkili kullanıcılara açıktır.

> 🔒 Uygulama kullanıcı bazlı çalışmaktadır. Ziyaretçiler yalnızca giriş ekranını görebilir.

## ✨ Özellikler

- 💊 **İlaç Yönetimi** — İlaç ekleme, düzenleme, pasife alma; birim (adet/kutu vb.) desteği
- 📦 **Stok Takibi** — Anlık stok miktarı, kritik stok eşiği ve uyarı sistemi
- 💰 **Satış Kaydı** — Tekil veya toplu satış, müşteri adı, kâr ve kâr marjı otomatik hesaplama
- 🏷️ **Satış Tipi** — Perakende ve spot satış ayrımı; her birine ayrı fiyat tanımlama
- 📅 **Son Kullanma Tarihi (SKT)** — İlaç bazında SKT takibi
- 📊 **Dashboard** — Yıllık toplam satış, kâr özeti ve son satışlar
- 🖨️ **Satış Makbuzu** — Her satış için yazdırılabilir makbuz
- 👥 **Kullanıcı Yönetimi** — Admin / kullanıcı rol ayrımı, kullanıcı aktif/pasif kontrolü
- 🔐 **Kimlik Doğrulama** — Laravel Breeze tabanlı login sistemi

## 🛠️ Teknolojiler

- [Laravel 12](https://laravel.com/) + PHP 8.2
- [Laravel Breeze](https://laravel.com/docs/starter-kits#breeze) — Auth scaffolding
- [Alpine.js](https://alpinejs.dev/) + [Blade](https://laravel.com/docs/blade) — Frontend
- [Tailwind CSS v3](https://tailwindcss.com/)
- MySQL

## 🚀 Kurulum

```bash
# Bağımlılıkları yükle ve ortamı kur
composer setup
```

Bu komut sırasıyla şunları yapar: `composer install` → `.env` oluştur → `key:generate` → `migrate` → `npm install` → `npm run build`

### Geliştirme ortamı

```bash
composer dev
```

PHP sunucusu, queue worker, log izleyici ve Vite'ı eş zamanlı başlatır.

## ⚙️ Gereksinimler

- PHP >= 8.2
- Composer
- Node.js & npm
- MySQL

## 📂 Proje Yapısı (Önemli Dosyalar)

```
veteriner-stok-takip/
├── app/
│   ├── Http/Controllers/
│   │   ├── MedicineController.php   # İlaç & satış işlemleri
│   │   └── UserController.php       # Kullanıcı yönetimi
│   └── Models/
│       ├── Medicine.php
│       └── Sale.php
├── database/migrations/             # Tüm tablo şemaları
├── resources/views/                 # Blade şablonları
└── routes/web.php
