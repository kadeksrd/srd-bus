<x-filament-panels::page>

    @php
        $hasGa4    = !empty($this->ga4_id);
        $hasMeta   = !empty($this->meta_pixel_id);
        $hasTiktok = !empty($this->tiktok_pixel_id);
        $enabled   = $this->tracking_enabled;
    @endphp

    <!-- Status badges -->
    <div class="flex flex-wrap gap-3 mb-6">
        <div @class([
            'flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold border-2',
            'bg-green-50 border-green-200 text-green-700' => $enabled && $hasGa4,
            'bg-gray-50 border-gray-200 text-gray-400'   => !$enabled || !$hasGa4,
        ])>
            <div @class(['w-2 h-2 rounded-full', 'bg-green-500 animate-pulse' => $enabled && $hasGa4, 'bg-gray-300' => !$enabled || !$hasGa4])></div>
            Google Analytics 4
            <span class="font-mono text-xs opacity-70">{{ $this->ga4_id ? substr($this->ga4_id, 0, 12) . '...' : 'Belum dikonfigurasi' }}</span>
        </div>

        <div @class([
            'flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold border-2',
            'bg-blue-50 border-blue-200 text-blue-700'   => $enabled && $hasMeta,
            'bg-gray-50 border-gray-200 text-gray-400'   => !$enabled || !$hasMeta,
        ])>
            <div @class(['w-2 h-2 rounded-full', 'bg-blue-500 animate-pulse' => $enabled && $hasMeta, 'bg-gray-300' => !$enabled || !$hasMeta])></div>
            Meta Pixel
            <span class="font-mono text-xs opacity-70">{{ $this->meta_pixel_id ? substr($this->meta_pixel_id, 0, 8) . '...' : 'Belum dikonfigurasi' }}</span>
        </div>

        <div @class([
            'flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold border-2',
            'bg-purple-50 border-purple-200 text-purple-700' => $enabled && $hasTiktok,
            'bg-gray-50 border-gray-200 text-gray-400'       => !$enabled || !$hasTiktok,
        ])>
            <div @class(['w-2 h-2 rounded-full', 'bg-purple-500 animate-pulse' => $enabled && $hasTiktok, 'bg-gray-300' => !$enabled || !$hasTiktok])></div>
            TikTok Pixel
            <span class="font-mono text-xs opacity-70">{{ $this->tiktok_pixel_id ? substr($this->tiktok_pixel_id, 0, 8) . '...' : 'Belum dikonfigurasi' }}</span>
        </div>
    </div>

    <!-- Event mapping table -->
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden mb-6">
        <div class="px-5 py-3 bg-gray-50 border-b border-gray-100 flex items-center gap-2">
            <span class="text-sm font-bold text-gray-700">📊 Event Mapping — Booking Funnel</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="text-left px-4 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Halaman / Aksi</th>
                        <th class="text-left px-4 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">GA4 Event</th>
                        <th class="text-left px-4 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Meta Event</th>
                        <th class="text-left px-4 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">TikTok Event</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach([
                        ['page' => 'Semua Halaman',    'ga4' => 'page_view',          'meta' => 'PageView',           'tiktok' => 'PageView'],
                        ['page' => 'Cari Tiket',       'ga4' => 'search',             'meta' => 'Search',             'tiktok' => 'Search'],
                        ['page' => 'Detail Jadwal',    'ga4' => 'view_item',          'meta' => 'ViewContent',        'tiktok' => 'ViewContent'],
                        ['page' => 'Pilih Kursi',      'ga4' => 'add_to_cart',        'meta' => 'AddToCart',          'tiktok' => 'AddToCart'],
                        ['page' => 'Checkout',         'ga4' => 'begin_checkout',     'meta' => 'InitiateCheckout',   'tiktok' => 'InitiateCheckout'],
                        ['page' => 'Halaman Bayar',    'ga4' => 'add_payment_info',   'meta' => 'AddPaymentInfo',     'tiktok' => 'AddPaymentInfo'],
                        ['page' => '✅ Bayar Sukses',  'ga4' => 'purchase',           'meta' => 'Purchase',           'tiktok' => 'CompletePayment'],
                    ] as $row)
                    <tr class="{{ str_starts_with($row['page'], '✅') ? 'bg-green-50' : '' }}">
                        <td class="px-4 py-3 font-semibold text-gray-900">{{ $row['page'] }}</td>
                        <td class="px-4 py-3 font-mono text-xs {{ $hasGa4 && $enabled ? 'text-orange-600' : 'text-gray-400' }}">{{ $row['ga4'] }}</td>
                        <td class="px-4 py-3 font-mono text-xs {{ $hasMeta && $enabled ? 'text-blue-600' : 'text-gray-400' }}">{{ $row['meta'] }}</td>
                        <td class="px-4 py-3 font-mono text-xs {{ $hasTiktok && $enabled ? 'text-purple-600' : 'text-gray-400' }}">{{ $row['tiktok'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Form -->
    <x-filament-panels::form wire:submit="save">
        {{ $this->form }}
        <div class="flex justify-end mt-4 pt-4 border-t border-gray-200">
            <x-filament::button type="submit" size="lg" icon="heroicon-o-check">
                Simpan Pengaturan
            </x-filament::button>
        </div>
    </x-filament-panels::form>

</x-filament-panels::page>
