# SRD Bus — Sistem Pemesanan Tiket Bus Online

**Single PO white-label bus ticket booking system** untuk SRD Bus.
Built with Laravel + Inertia.js + Vue 3 + Filament + MySQL.

---

## Tech Stack

| Layer     | Technology                          |
|-----------|-------------------------------------|
| Backend   | Laravel 11                          |
| Frontend  | Inertia.js + Vue 3 + Tailwind CSS   |
| Admin     | Filament v3                         |
| Auth      | Laravel Breeze (Inertia)            |
| Database  | MySQL                               |
| Queue     | Redis                               |
| Payment   | Midtrans / Xendit / DOKU (switchable) |

---

## Phase Summary

| Phase | Status | Keterangan |
|-------|--------|------------|
| 1  | ✅ | Project Setup — Laravel, Vite, Tailwind, config |
| 2  | ✅ | Database Design — PO Bus, Rute, Jadwal, Seat, Booking |
| 3  | ✅ | Admin Panel — Filament Resources (PO, Bus, Jadwal, Booking) |
| 4  | ✅ | Homepage Search — Hero, SearchForm, CityAutocomplete |
| 5  | ✅ | Search Results — ScheduleCard, DateNav, Filter, Sort |
| 6  | ✅ | Ticket Detail — Fasilitas, Boarding/Drop Points, Sidebar |
| 7  | ✅ | Seat Selection — Double Decker, Sleeper, Executive layouts |
| 8  | ✅ | Checkout — PassengerForm, PromoInput, countdown timer |
| 9  | ✅ | Payment System — Midtrans Snap, Xendit, DOKU + webhooks |
| 10 | ✅ | Payment Switch — Admin panel gateway switcher |
| 11 | ✅ | SEO System — Dynamic meta, Schema.org, Sitemap |
| 12 | ✅ | Tracking — GA4, Meta Pixel, TikTok Pixel + event funnel |
| 13 | ✅ | Security — CSP headers, rate limiting, middleware stack |

---

## Quick Start

```bash
# 1. Copy environment
cp .env.example .env

# 2. Fill in your values in .env:
#    - DB_DATABASE, DB_USERNAME, DB_PASSWORD
#    - PO_NAME, PO_SLUG, PO_CODE (e.g. SRD Bus / srd-bus / SRD)
#    - MIDTRANS_SERVER_KEY, MIDTRANS_CLIENT_KEY
#    - GOOGLE_ANALYTICS_ID (optional)
#    - META_PIXEL_ID (optional)

# 3. Install dependencies
composer install
npm install

# 4. Generate key & migrate
php artisan key:generate
php artisan migrate
php artisan db:seed

# 5. Build frontend
npm run dev   # development
npm run build # production

# 6. Start queue worker (for email notifications)
php artisan queue:work

# 7. Schedule (add to crontab)
# * * * * * php /path/to/artisan schedule:run
```

---

## Key Directories

```
app/
  Enums/           — BookingStatus, BusClass, PaymentStatus, SeatStatus
  Filament/        — Admin panel resources & pages
  Helpers/         — Rupiah formatter, BookingCode generator
  Http/
    Controllers/   — All route controllers
    Middleware/    — Security, sanitization, booking validation
    Requests/      — Form validation (SearchRequest, CheckoutRequest)
  Jobs/            — SendBookingConfirmation (queued)
  Models/          — All Eloquent models
  Services/
    Payment/       — Midtrans, Xendit, DOKU services + Manager
    BookingService.php
    SeatGeneratorService.php
    SeoService.php
    TrackingService.php

resources/js/
  Components/
    Bus/           — ScheduleCard, BusClassBadge, FacilityGrid, BoardingPointCard
    Checkout/      — PassengerForm, PromoInput
    Seat/          — SeatItem, SeatRow, SeatLayout, SeatLegend, FloorSwitcher
    UI/            — SearchForm, CityAutocomplete, DateNav, SeoHead
  composables/     — useTracking.js, useInertiaTracking.js
  Layouts/         — AppLayout.vue
  Pages/
    Home/          — Index.vue
    Search/        — Index.vue
    Ticket/        — Show.vue
    Seat/          — Index.vue
    Checkout/      — Index.vue
    Payment/       — Show.vue, Success.vue, Failed.vue
```

---

## Payment Gateway Switch

Admin dapat mengganti gateway aktif dari panel tanpa restart:

```
Admin → Pengaturan → Gateway Pembayaran → Pilih Midtrans/Xendit/DOKU → Simpan
```

---

## Webhook URLs

Register these in your payment gateway dashboard:

| Gateway  | URL                                   |
|----------|---------------------------------------|
| Midtrans | `https://yourdomain.id/webhook/payment/midtrans` |
| Xendit   | `https://yourdomain.id/webhook/payment/xendit`   |
| DOKU     | `https://yourdomain.id/webhook/payment/doku`     |

---

## Bus Seat Layouts

| Kelas        | Layout      | Deck |
|--------------|-------------|------|
| Executive    | 2-2         | 1    |
| Sleeper      | 1-1 bed     | 1    |
| Suite Combi  | bed + 2-2   | 1    |
| Family       | bed + 2-seat| 1    |
| Double Decker| bed+exec / exec | 2 |

---

## License

Proprietary — SRD Bus internal use only.
