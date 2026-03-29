<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

/**
 * TrackingService — manages analytics pixel injection.
 *
 * Supports:
 *  - Google Analytics 4 (GA4)
 *  - Meta (Facebook) Pixel
 *  - TikTok Pixel
 *
 * All IDs can be overridden from admin Settings panel.
 * Falls back to .env values if no DB setting found.
 */
class TrackingService
{
    private array $config;

    public function __construct()
    {
        $this->config = Cache::remember('tracking_config', 300, function () {
            $settings = Setting::where('group', 'tracking')->pluck('value', 'key');

            return [
                'ga4_id'          => $settings->get('ga4_id',          env('GOOGLE_ANALYTICS_ID', '')),
                'meta_pixel_id'   => $settings->get('meta_pixel_id',   env('META_PIXEL_ID', '')),
                'tiktok_pixel_id' => $settings->get('tiktok_pixel_id', env('TIKTOK_PIXEL_ID', '')),
                'enabled'         => (bool) $settings->get('tracking_enabled', '1'),
            ];
        });
    }

    public function isEnabled(): bool
    {
        return $this->config['enabled'] ?? false;
    }

    public function ga4Id(): string   { return $this->config['ga4_id'] ?? ''; }
    public function metaId(): string  { return $this->config['meta_pixel_id'] ?? ''; }
    public function tiktokId(): string{ return $this->config['tiktok_pixel_id'] ?? ''; }

    public function hasGa4(): bool    { return !empty($this->ga4Id()); }
    public function hasMeta(): bool   { return !empty($this->metaId()); }
    public function hasTiktok(): bool { return !empty($this->tiktokId()); }

    public function any(): bool
    {
        return $this->isEnabled() && ($this->hasGa4() || $this->hasMeta() || $this->hasTiktok());
    }

    /**
     * Build the complete tracking script block for injection into <head>.
     * Called from a Blade View Composer or middleware.
     */
    public function headScripts(): string
    {
        if (!$this->any()) return '';

        $scripts = '';

        if ($this->hasGa4()) {
            $scripts .= $this->ga4Script();
        }

        if ($this->hasMeta()) {
            $scripts .= $this->metaPixelScript();
        }

        if ($this->hasTiktok()) {
            $scripts .= $this->tiktokScript();
        }

        return $scripts;
    }

    /**
     * Build noscript fallback tags for <body>.
     */
    public function bodyNoscript(): string
    {
        if (!$this->any()) return '';

        $html = '';

        if ($this->hasMeta()) {
            $id   = $this->metaId();
            $html .= "<noscript><img height='1' width='1' style='display:none' "
                . "src='https://www.facebook.com/tr?id={$id}&ev=PageView&noscript=1'/></noscript>\n";
        }

        return $html;
    }

    // ─────────────────────────────────────────────────────────────
    // GA4 Events — for server-side event data injection
    // ─────────────────────────────────────────────────────────────

    /**
     * Build a GA4 event payload for view_item (schedule detail page).
     */
    public function ga4ViewItem(array $schedule, string $travelDate): array
    {
        return [
            'event'     => 'view_item',
            'ecommerce' => [
                'currency' => 'IDR',
                'value'    => $schedule['base_price'] ?? 0,
                'items'    => [[
                    'item_id'       => $schedule['slug'] ?? '',
                    'item_name'     => "Bus {$schedule['bus_name']} {$schedule['origin_city']}–{$schedule['destination_city']}",
                    'item_category' => $schedule['bus_class_label'] ?? '',
                    'item_variant'  => $travelDate,
                    'price'         => $schedule['base_price'] ?? 0,
                    'quantity'      => 1,
                ]],
            ],
        ];
    }

    /**
     * GA4 begin_checkout event.
     */
    public function ga4BeginCheckout(array $booking): array
    {
        return [
            'event'     => 'begin_checkout',
            'ecommerce' => [
                'currency'    => 'IDR',
                'value'       => $booking['total_amount'] ?? 0,
                'coupon'      => $booking['promo_code']   ?? '',
                'items'       => array_map(fn ($seat) => [
                    'item_id'  => $seat,
                    'item_name'=> "Kursi {$seat}",
                    'price'    => ($booking['subtotal'] ?? 0) / max(count($booking['seat_numbers'] ?? [1]), 1),
                    'quantity' => 1,
                ], $booking['seat_numbers'] ?? []),
            ],
        ];
    }

    /**
     * GA4 purchase event — fired after successful payment.
     */
    public function ga4Purchase(array $booking): array
    {
        return [
            'event'     => 'purchase',
            'ecommerce' => [
                'transaction_id' => $booking['code'] ?? '',
                'currency'       => 'IDR',
                'value'          => $booking['total_amount'] ?? 0,
                'tax'            => 0,
                'shipping'       => 0,
                'coupon'         => $booking['promo_code'] ?? '',
                'items'          => array_map(fn ($seat) => [
                    'item_id'  => $seat,
                    'item_name'=> "Kursi {$seat} — {$booking['origin_city']} ke {$booking['destination_city']}",
                    'price'    => ($booking['subtotal'] ?? 0) / max(count($booking['seat_numbers'] ?? [1]), 1),
                    'quantity' => 1,
                ], $booking['seat_numbers'] ?? []),
            ],
        ];
    }

    // ─────────────────────────────────────────────────────────────
    // Private script builders
    // ─────────────────────────────────────────────────────────────

    private function ga4Script(): string
    {
        $id = $this->ga4Id();
        return <<<HTML
<!-- Google Analytics 4 -->
<script async src="https://www.googletagmanager.com/gtag/js?id={$id}"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', '{$id}', {
    page_title: document.title,
    page_location: window.location.href,
    send_page_view: false
  });
</script>
HTML;
    }

    private function metaPixelScript(): string
    {
        $id = $this->metaId();
        return <<<HTML
<!-- Meta Pixel -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '{$id}');
fbq('track', 'PageView');
</script>
HTML;
    }

    private function tiktokScript(): string
    {
        $id = $this->tiktokId();
        return <<<HTML
<!-- TikTok Pixel -->
<script>
!function (w, d, t) {
  w.TiktokAnalyticsObject=t;
  var ttq=w[t]=w[t]||[];
  ttq.methods=["page","track","identify","instances","debug","on","off","once","ready","alias","group","enableCookie","disableCookie"];
  ttq.setAndDefer=function(t,e){t[e]=function(){t.push([e].concat(Array.prototype.slice.call(arguments,0)))}};
  for(var i=0;i<ttq.methods.length;i++)ttq.setAndDefer(ttq,ttq.methods[i]);
  ttq.instance=function(t){for(var e=ttq._i[t]||[],n=0;n<ttq.methods.length;n++)ttq.setAndDefer(e,ttq.methods[n]);return e};
  ttq.load=function(e,n){var i="https://analytics.tiktok.com/i18n/pixel/events.js";ttq._i=ttq._i||{};ttq._i[e]=[];ttq._i[e]._u=i;ttq._t=ttq._t||{};ttq._t[e]=+new Date;ttq._o=ttq._o||{};ttq._o[e]=n||{};var o=document.createElement("script");o.type="text/javascript";o.async=!0;o.src=i+"?sdkid="+e+"&lib="+t;var a=document.getElementsByTagName("script")[0];a.parentNode.insertBefore(o,a)};
  ttq.load('{$id}');
  ttq.page();
}(window, document, 'ttq');
</script>
HTML;
    }
}
