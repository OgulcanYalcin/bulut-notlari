# Bulut Notları – Ödev 03

Tech Istanbul Bulut Teknolojileri Eğitimi, Ödev 03 – Oğulcan Yalçın

Laravel ile geliştirilmiş basit bir web projesi. Aynı uygulama iki ortamda yayınlanır:

| Ortam | Klasör | Çalışma şekli |
|---|---|---|
| Google Cloud Compute Engine | (kök klasör) | Ubuntu 24.04 + Nginx + PHP 8.3-FPM + Laravel |
| Cloudflare Workers (Free) | `workers/` | Statik arayüz + JavaScript ile yeniden yazılmış API |

## Sayfalar ve uç noktalar

| Adres | Açıklama |
|---|---|
| `/` | Ana sayfa (rastgele ipucu + tüm notlar) |
| `/hakkinda` | Proje hakkında |
| `GET /api/ipuclari` | Tüm ipuçları, `?konu=AWS` ile filtrelenebilir |
| `GET /api/ipuclari/rastgele` | Rastgele ipucu |
| `GET /api/ipuclari/{id}` | Tek ipucu |
| `GET /api/durum` | Uygulamanın çalıştığı platform |

## Yerelde çalıştırma (Laravel)

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
# http://localhost:8000
```

## GCP'ye kurulum

Sunucuya SSH ile bağlandıktan sonra:

```bash
curl -fsSL https://raw.githubusercontent.com/KULLANICI_ADI/REPO_ADI/main/deploy/gcp-kurulum.sh -o kurulum.sh
bash kurulum.sh https://github.com/KULLANICI_ADI/REPO_ADI.git
```

Script; Nginx, PHP 8.3, Composer kurar, projeyi çeker, `.env` dosyasını `APP_ENV=production` ve `APP_DEBUG=false` ile oluşturur ve Nginx'in belge kökünü `public/` klasörüne yönlendirir.

## Cloudflare Workers

```bash
cd workers
npm install
npx wrangler dev      # yerelde test: http://localhost:8787
npx wrangler deploy   # yayınlama
```

## Laravel → Workers uyarlaması

| Laravel bileşeni | Workers karşılığı |
|---|---|
| `routes/web.php` + Blade görünümleri | `workers/public/index.html`, `hakkinda.html` (statik) |
| `public/css/app.css`, `public/js/app.js` | Aynı dosyalar, değiştirilmeden |
| `routes/api.php` + `IpucuController` | `workers/src/index.js` (JavaScript) |
| `resources/data/ipuclari.json` | `workers/src/ipuclari.json` (aynı veri) |
| Nginx + PHP-FPM | Cloudflare'in sunucusuz çalışma ortamı |
