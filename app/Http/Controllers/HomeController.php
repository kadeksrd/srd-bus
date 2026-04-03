<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Po;
use App\Models\Route;
use App\Models\Schedule;
use App\Services\SeoService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __construct(private SeoService $seo) {}

    public function index(): Response
    {
        // Kota populer untuk quick select (Cached)
        $popularCities = \Illuminate\Support\Facades\Cache::remember('popular_cities', 3600, fn() => 
            City::active()
                ->popular(12)
                ->get(['id', 'name', 'slug', 'code', 'province'])
                ->map(fn ($city) => [
                    'id'       => $city->id,
                    'name'     => $city->name,
                    'slug'     => $city->slug,
                    'code'     => $city->code,
                    'province' => $city->province,
                ])
        );

        // Rute populer SRD Bus untuk quick links (Cached)
        $popularRoutes = \Illuminate\Support\Facades\Cache::remember('popular_routes', 3600, fn() => 
            Route::with(['originCity', 'destinationCity'])
                ->active()
                ->orderByDesc('popularity')
                ->limit(12)
                ->get()
                ->map(fn ($route) => [
                    'id'          => $route->id,
                    'origin'      => $route->originCity->name,
                    'destination' => $route->destinationCity->name,
                    'origin_slug' => $route->originCity->slug,
                    'dest_slug'   => $route->destinationCity->slug,
                    'slug'        => $route->slug,
                ])
        );

        // Semua kota untuk search autocomplete (Shared Cache)
        $allCities = \Illuminate\Support\Facades\Cache::remember('active_cities', 3600, fn() => 
            City::active()
                ->orderByDesc('popularity')
                ->get(['id', 'name', 'slug', 'province', 'code'])
        );

        // Info SRD Bus (single PO — dari config, bukan DB query)
        $poInfo = [
            'name'     => config('sipetik.po.name'),
            'tagline'  => config('sipetik.po.tagline'),
            'whatsapp' => config('sipetik.po.whatsapp'),
            'email'    => config('sipetik.po.email'),
            'phone'    => config('sipetik.po.phone'),
        ];

        // Statistik ringkas
        $stats = [
            'total_routes'    => Route::active()->count(),
            'total_schedules' => \App\Models\Schedule::active()->count(),
        ];

        return Inertia::render('Home/Index', [
            'popularCities' => $popularCities,
            'popularRoutes' => $popularRoutes,
            'allCities'     => $allCities,
            'poInfo'        => $poInfo,
            'stats'         => $stats,
            'meta'          => $this->seo->homepage(),
        ]);
    }
}
