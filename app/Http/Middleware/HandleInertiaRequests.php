<?php

namespace App\Http\Middleware;

use App\Services\TrackingService;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Shared data available in ALL Vue pages via usePage().props
     */
    public function share(Request $request): array
    {
        $tracking = app(TrackingService::class);

        return array_merge(parent::share($request), [

            // Auth user
            'auth' => [
                'user' => $request->user() ? [
                    'id'    => $request->user()->id,
                    'name'  => $request->user()->name,
                    'email' => $request->user()->email,
                ] : null,
            ],

            // Flash messages
            'flash' => [
                'success' => $request->session()->get('success'),
                'error'   => $request->session()->get('error'),
                'info'    => $request->session()->get('info'),
            ],

            // SRD Bus config (available in all components)
            'config' => [
                'po_name'      => config('sipetik.po.name'),
                'po_whatsapp'  => config('sipetik.po.whatsapp'),
                'po_email'     => config('sipetik.po.email'),
                'cs_hours'     => config('sipetik.contact.cs_hours'),
                'currency'     => config('sipetik.currency.symbol'),
                'max_passengers' => config('sipetik.booking.max_passengers'),
            ],

            // Tracking pixel IDs (for client-side events)
            'tracking' => [
                'enabled'         => $tracking->isEnabled(),
                'ga4_id'          => $tracking->hasGa4()    ? $tracking->ga4Id()    : null,
                'meta_pixel_id'   => $tracking->hasMeta()   ? $tracking->metaId()   : null,
                'tiktok_pixel_id' => $tracking->hasTiktok() ? $tracking->tiktokId() : null,
            ],
        ]);
    }
}
