<?php

namespace App\Services;

use App\Models\City;
use App\Models\Route;
use App\Models\Schedule;

/**
 * SeoService — generates dynamic SEO metadata for every page type.
 *
 * Indonesian bus SEO patterns:
 *  - "Tiket Bus Jakarta ke Yogyakarta Murah — SRD Bus"
 *  - "Jadwal Bus SRD Jakarta Yogyakarta 2024"
 *  - "Harga Tiket Bus SRD Hari Ini"
 */
class SeoService
{
    private string $siteName;
    private string $baseUrl;
    private string $defaultDescription;
    private string $defaultImage;

    public function __construct()
    {
        $this->siteName           = config('sipetik.seo.site_name',   'SRD Bus');
        $this->baseUrl            = config('app.url');
        $this->defaultDescription = config('sipetik.seo.description');
        $this->defaultImage       = $this->baseUrl . config('sipetik.seo.og_image', '/images/og-srdbus.jpg');
    }

    // ─────────────────────────────────────────────────────────────
    // Homepage
    // ─────────────────────────────────────────────────────────────
    public function homepage(): array
    {
        $poName  = config('sipetik.po.name');
        $tagline = config('sipetik.po.tagline', 'Nyaman, Aman & Tepat Waktu');

        return $this->build(
            title: "{$poName} — Pesan Tiket Bus Online Mudah & Murah",
            description: "Pesan tiket bus {$poName} secara online. {$tagline}. "
                . "Jadwal lengkap, kursi tersedia, bayar mudah via transfer, e-wallet & QRIS. "
                . "Konfirmasi instan.",
            keywords: [
                "tiket bus {$poName}",
                "pesan tiket bus {$poName}",
                "jadwal bus {$poName}",
                "harga tiket bus {$poName}",
                'tiket bus online Indonesia',
                'pesan tiket bus online',
            ],
            canonical: $this->baseUrl,
            type: 'website',
            schema: $this->organizationSchema(),
        );
    }

    // ─────────────────────────────────────────────────────────────
    // Search Results Page — /cari?asal=jakarta&tujuan=yogyakarta
    // ─────────────────────────────────────────────────────────────
    public function searchResults(City $origin, City $destination, string $date, int $passengers): array
    {
        $poName    = config('sipetik.po.name');
        $dateLabel = \Carbon\Carbon::parse($date)->locale('id')->translatedFormat('d F Y');
        $originName = $origin->name;
        $destName   = $destination->name;

        return $this->build(
            title: "Tiket Bus {$poName} {$originName} ke {$destName} — {$dateLabel} | {$this->siteName}",
            description: "Pesan tiket bus {$poName} rute {$originName} ke {$destName} tanggal {$dateLabel}. "
                . "Lihat jadwal tersedia, pilih kursi, bayar mudah. Harga terjangkau & konfirmasi instan.",
            keywords: [
                "tiket bus {$originName} {$destName}",
                "bus {$poName} {$originName} ke {$destName}",
                "jadwal bus {$originName} {$destName} {$dateLabel}",
                "harga tiket bus {$originName} {$destName}",
            ],
            canonical: $this->baseUrl . "/cari?asal={$origin->slug}&tujuan={$destination->slug}&tanggal={$date}&penumpang={$passengers}",
            schema: $this->breadcrumbSchema([
                ['name' => 'Beranda',                              'url' => $this->baseUrl],
                ['name' => "Bus {$originName} ke {$destName}",    'url' => $this->baseUrl . "/bus/{$origin->slug}-ke-{$destination->slug}"],
                ['name' => $dateLabel,                             'url' => null],
            ]),
        );
    }

    // ─────────────────────────────────────────────────────────────
    // SEO Route Page — /bus/jakarta-ke-yogyakarta
    // ─────────────────────────────────────────────────────────────
    public function routePage(City $origin, City $destination, array $schedules = []): array
    {
        $poName     = config('sipetik.po.name');
        $originName = $origin->name;
        $destName   = $destination->name;

        $minPrice = collect($schedules)->min('base_price');
        $priceStr = $minPrice ? ' mulai Rp ' . number_format($minPrice, 0, ',', '.') : '';

        return $this->build(
            title: "Tiket Bus {$poName} {$originName} ke {$destName} Murah{$priceStr} | {$this->siteName}",
            description: "Pesan tiket bus {$poName} {$originName} ke {$destName}{$priceStr}. "
                . "Tersedia " . count($schedules) . " jadwal setiap harinya. "
                . "Pilih kursi favorit, bayar via transfer bank, GoPay, OVO, ShopeePay, atau QRIS.",
            keywords: [
                "tiket bus {$originName} ke {$destName}",
                "bus {$poName} {$originName} {$destName}",
                "harga tiket bus {$originName} {$destName} murah",
                "jadwal bus {$originName} ke {$destName}",
                "bus {$originName} {$destName} hari ini",
            ],
            canonical: $this->baseUrl . "/bus/{$origin->slug}-ke-{$destination->slug}",
            schema: array_merge(
                [$this->breadcrumbSchema([
                    ['name' => 'Beranda',                           'url' => $this->baseUrl],
                    ['name' => "Bus {$originName} ke {$destName}", 'url' => null],
                ])],
                $this->eventSchemaForSchedules($schedules, $origin, $destination),
            ),
        );
    }

    // ─────────────────────────────────────────────────────────────
    // Ticket Detail Page
    // ─────────────────────────────────────────────────────────────
    public function ticketDetail(Schedule $schedule, string $travelDate, int $passengers): array
    {
        $poName     = config('sipetik.po.name');
        $origin     = $schedule->route->originCity->name;
        $dest       = $schedule->route->destinationCity->name;
        $dateLabel  = \Carbon\Carbon::parse($travelDate)->locale('id')->translatedFormat('l, d F Y');
        $depTime    = substr($schedule->departure_time, 0, 5);
        $busClass   = $schedule->bus->busType->name;
        $price      = 'Rp ' . number_format($schedule->base_price, 0, ',', '.');

        return $this->build(
            title: "Bus {$poName} {$origin}–{$dest} {$depTime} {$dateLabel} Kelas {$busClass} {$price} | {$this->siteName}",
            description: "Detail jadwal bus {$poName} rute {$origin} ke {$dest}. "
                . "Berangkat {$depTime}, tanggal {$dateLabel}. "
                . "Kelas {$busClass}. Harga {$price} per orang. "
                . "Pesan sekarang — bayar mudah, konfirmasi instan.",
            keywords: [
                "bus {$poName} {$origin} {$dest} {$depTime}",
                "tiket {$busClass} {$origin} {$dest}",
                "jadwal bus {$origin} ke {$dest} {$depTime}",
            ],
            canonical: $this->baseUrl . "/jadwal/{$schedule->slug}?tanggal={$travelDate}&penumpang={$passengers}",
            schema: $this->breadcrumbSchema([
                ['name' => 'Beranda',                        'url' => $this->baseUrl],
                ['name' => "Bus {$origin} ke {$dest}",      'url' => $this->baseUrl . "/bus/{$schedule->route->originCity->slug}-ke-{$schedule->route->destinationCity->slug}"],
                ['name' => "{$depTime} — {$dateLabel}",     'url' => null],
            ]),
        );
    }

    // ─────────────────────────────────────────────────────────────
    // Booking Confirmation
    // ─────────────────────────────────────────────────────────────
    public function bookingConfirmation(string $bookingCode): array
    {
        return $this->build(
            title: "Booking {$bookingCode} Terkonfirmasi | {$this->siteName}",
            description: "Pembayaran tiket bus berhasil. Booking {$bookingCode} terkonfirmasi.",
            noindex: true, // Don't index individual booking pages
        );
    }

    // ─────────────────────────────────────────────────────────────
    // Sitemap data
    // ─────────────────────────────────────────────────────────────
    public function getSitemapUrls(): array
    {
        $urls = [
            ['loc' => $this->baseUrl, 'changefreq' => 'daily', 'priority' => '1.0'],
            ['loc' => $this->baseUrl . '/cari', 'changefreq' => 'daily', 'priority' => '0.9'],
        ];

        // SEO route pages (highest value pages)
        $routes = Route::with(['originCity', 'destinationCity'])
            ->active()
            ->orderByDesc('popularity')
            ->get();

        foreach ($routes as $route) {
            $urls[] = [
                'loc'        => $this->baseUrl . "/bus/{$route->originCity->slug}-ke-{$route->destinationCity->slug}",
                'changefreq' => 'daily',
                'priority'   => '0.9',
                'lastmod'    => $route->updated_at->toAtomString(),
            ];
        }

        return $urls;
    }

    // ─────────────────────────────────────────────────────────────
    // Private helpers
    // ─────────────────────────────────────────────────────────────

    private function build(
        string  $title,
        string  $description = '',
        array   $keywords    = [],
        ?string $canonical   = null,
        string  $type        = 'website',
        bool    $noindex     = false,
        array|string|null $schema = null,
        ?string $ogImage     = null,
    ): array {
        return [
            'title'       => $title,
            'description' => $description ?: $this->defaultDescription,
            'keywords'    => implode(', ', $keywords),
            'canonical'   => $canonical,
            'og_title'    => $title,
            'og_description' => $description ?: $this->defaultDescription,
            'og_image'    => $ogImage ?? $this->defaultImage,
            'og_type'     => $type,
            'og_url'      => $canonical,
            'twitter_title'       => $title,
            'twitter_description' => $description ?: $this->defaultDescription,
            'twitter_image'       => $ogImage ?? $this->defaultImage,
            'noindex'     => $noindex,
            'schema'      => is_array($schema)
                ? (isset($schema[0]) ? $schema : [$schema])
                : ($schema ? [$schema] : []),
        ];
    }

    private function organizationSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type'    => 'Organization',
            'name'     => config('sipetik.po.name'),
            'url'      => $this->baseUrl,
            'logo'     => $this->baseUrl . '/images/logo-srdbus.png',
            'contactPoint' => [[
                '@type'             => 'ContactPoint',
                'telephone'         => config('sipetik.po.phone'),
                'contactType'       => 'customer service',
                'availableLanguage' => 'Indonesian',
                'hoursAvailable'    => 'Mo-Su 07:00-22:00',
            ]],
            'sameAs' => [],
        ];
    }

    private function breadcrumbSchema(array $items): array
    {
        $elements = [];
        foreach ($items as $idx => $item) {
            $el = [
                '@type'    => 'ListItem',
                'position' => $idx + 1,
                'name'     => $item['name'],
            ];
            if ($item['url']) {
                $el['item'] = $item['url'];
            }
            $elements[] = $el;
        }

        return [
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => $elements,
        ];
    }

    private function eventSchemaForSchedules(array $schedules, City $origin, City $destination): array
    {
        $schemas = [];
        $poName  = config('sipetik.po.name');

        foreach (array_slice($schedules, 0, 5) as $schedule) {
            $schemas[] = [
                '@context'   => 'https://schema.org',
                '@type'      => 'Event',
                'name'       => "Bus {$poName} {$origin->name} ke {$destination->name}",
                'startDate'  => now()->format('Y-m-d') . 'T' . ($schedule['departure_time'] ?? '00:00') . ':00',
                'location'   => [
                    '@type' => 'Place',
                    'name'  => $origin->name,
                    'address' => ['@type' => 'PostalAddress', 'addressLocality' => $origin->name, 'addressCountry' => 'ID'],
                ],
                'offers' => [[
                    '@type'         => 'Offer',
                    'price'         => $schedule['base_price'] ?? 0,
                    'priceCurrency' => 'IDR',
                    'availability'  => 'https://schema.org/InStock',
                    'url'           => $this->baseUrl . "/jadwal/" . ($schedule['slug'] ?? ''),
                ]],
                'organizer' => [
                    '@type' => 'Organization',
                    'name'  => $poName,
                    'url'   => $this->baseUrl,
                ],
            ];
        }

        return $schemas;
    }
}
