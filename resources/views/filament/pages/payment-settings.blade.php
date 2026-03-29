<x-filament-panels::page>

    {{-- ─── Gateway Status Cards ──────────────────────────── --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

        @php
            $gateways = [
                'midtrans' => [
                    'name'    => 'Midtrans',
                    'desc'    => 'Snap · VA · e-Wallet · QRIS',
                    'color'   => 'blue',
                    'logo'    => '💳',
                ],
                'xendit' => [
                    'name'    => 'Xendit',
                    'desc'    => 'Invoice · VA · e-Wallet · QRIS',
                    'color'   => 'purple',
                    'logo'    => '💜',
                ],
                'doku' => [
                    'name'    => 'DOKU',
                    'desc'    => 'Checkout · VA · e-Wallet · CC',
                    'color'   => 'orange',
                    'logo'    => '🟠',
                ],
            ];
            $activeGateway = $this->active_gateway;
        @endphp

        @foreach ($gateways as $key => $gw)
            <div @class([
                'relative rounded-2xl border-2 p-5 transition-all',
                'border-primary-500 bg-primary-50 shadow-lg'  => $activeGateway === $key,
                'border-gray-200 bg-white hover:border-gray-300' => $activeGateway !== $key,
            ])>
                {{-- Active badge --}}
                @if ($activeGateway === $key)
                    <div class="absolute top-3 right-3 flex items-center gap-1.5
                                bg-primary-600 text-white text-xs font-bold
                                px-2.5 py-1 rounded-full">
                        <div class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></div>
                        AKTIF
                    </div>
                @endif

                <div class="flex items-center gap-3 mb-3">
                    <div class="text-2xl">{{ $gw['logo'] }}</div>
                    <div>
                        <h3 class="font-bold text-gray-900">{{ $gw['name'] }}</h3>
                        <p class="text-xs text-gray-500">{{ $gw['desc'] }}</p>
                    </div>
                </div>

                <div class="flex gap-2 mt-3">
                    {{-- Quick switch --}}
                    @if ($activeGateway !== $key)
                        <button
                            wire:click="switchGateway('{{ $key }}')"
                            wire:loading.attr="disabled"
                            class="flex-1 text-xs font-bold px-3 py-2 rounded-xl
                                   bg-gray-100 hover:bg-primary-100 hover:text-primary-700
                                   text-gray-600 transition-colors"
                        >
                            Aktifkan
                        </button>
                    @else
                        <div class="flex-1 text-xs font-bold px-3 py-2 rounded-xl
                                    bg-primary-100 text-primary-700 text-center">
                            ✓ Sedang Aktif
                        </div>
                    @endif

                    {{-- Test connection --}}
                    <button
                        wire:click="testConnection('{{ $key }}')"
                        wire:loading.attr="disabled"
                        wire:target="testConnection('{{ $key }}')"
                        class="text-xs font-bold px-3 py-2 rounded-xl
                               bg-gray-100 hover:bg-green-100 hover:text-green-700
                               text-gray-600 transition-colors"
                    >
                        <span wire:loading.remove wire:target="testConnection('{{ $key }}')">
                            Test
                        </span>
                        <span wire:loading wire:target="testConnection('{{ $key }}')">
                            ⟳
                        </span>
                    </button>
                </div>
            </div>
        @endforeach

    </div>

    {{-- ─── Production Mode Warning ───────────────────────── --}}
    @php
        $isProd = match($activeGateway) {
            'midtrans' => $this->midtrans_production,
            'xendit'   => $this->xendit_production,
            'doku'     => $this->doku_production,
            default    => false,
        };
    @endphp

    @if ($isProd)
        <div class="mb-5 bg-red-50 border border-red-200 rounded-2xl p-4 flex items-start gap-3">
            <span class="text-red-500 text-xl flex-shrink-0">⚠️</span>
            <div>
                <p class="text-sm font-bold text-red-700">Mode Produksi Aktif</p>
                <p class="text-xs text-red-600 mt-1">
                    Gateway <strong>{{ strtoupper($activeGateway) }}</strong> sedang berjalan di mode PRODUKSI.
                    Semua transaksi adalah transaksi nyata dan uang sungguhan.
                </p>
            </div>
        </div>
    @else
        <div class="mb-5 bg-amber-50 border border-amber-200 rounded-2xl p-4 flex items-start gap-3">
            <span class="text-xl flex-shrink-0">🧪</span>
            <div>
                <p class="text-sm font-bold text-amber-700">Mode Sandbox / Testing</p>
                <p class="text-xs text-amber-600 mt-1">
                    Gateway <strong>{{ strtoupper($activeGateway) }}</strong> berjalan di mode sandbox.
                    Gunakan kartu/akun testing — tidak ada uang sungguhan.
                </p>
            </div>
        </div>
    @endif

    {{-- ─── Settings Form ──────────────────────────────────── --}}
    <x-filament-panels::form wire:submit="save">
        {{ $this->form }}

        <div class="flex items-center justify-between mt-6 pt-5 border-t border-gray-200">
            <p class="text-xs text-gray-500">
                Perubahan langsung berlaku — tidak perlu restart server.
            </p>
            <x-filament::button type="submit" size="lg" icon="heroicon-o-check">
                Simpan Pengaturan
            </x-filament::button>
        </div>
    </x-filament-panels::form>

</x-filament-panels::page>
