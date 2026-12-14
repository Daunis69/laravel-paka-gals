# KEO rūpnīca — aizmugursistēma (Laravel)

Rūpnīcas ražošanas uzskaites sistēma. Administrators pieslēdzas admin panelī un pārvalda:

- **produktus** (nosaukums, veids, alkohols %, apraksts, attēls)
- **ražošanas partijas** (produkts, numurs, datums, litri, statuss, piezīmes)

Dati caur API tiek padoti React priekšgalsistēmai: https://github.com/Daunis69/react-priek-gals

> Skolas projekts, nav oficiāla KEO lapa.

## Prasības

- PHP 8.3+ (piem., Laragon)
- Composer

## Palaišana

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Admin panelis: http://localhost:8000/login

| E-pasts | Parole |
|---|---|
| admin@keo.lv | password |

Datu bāze ir SQLite (`database/database.sqlite`). Ja tās nav, `php artisan migrate` piedāvās to izveidot.
Lai sāktu no jauna ar parauga datiem: `php artisan migrate:fresh --seed`.

## API

| Metode | Adrese | Apraksts |
|---|---|---|
| GET | `/api/products` | visi produkti (ar `image_url`) |
| GET | `/api/batches` | visas partijas kopā ar produktu |

API drīkst lasīt tikai lapa no `FRONTEND_URL` adreses (`.env`, pēc noklusējuma `http://localhost:5173`), skat. `config/cors.php`.

## Datu bāze

- `products` — produkti
- `batches` — partijas; `product_id` norāda uz `products` (viens produkts → daudzas partijas)

## Drošība

- admin lapas aizsargā `auth` starpprogrammatūra
- pieteikšanās: max 5 mēģinājumi minūtē (`throttle`)
- visas formas ar `@csrf`, dati tiek validēti
- augšupielādē atļauti tikai jpg, png, webp attēli līdz 2 MB

## Testi

```bash
php artisan test
```
