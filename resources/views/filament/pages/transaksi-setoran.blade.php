<x-filament-panels::page>
    <div class="relative">

        {{-- Background aura --}}
        <div class="absolute inset-0 -z-10
                    bg-linear-to-br
                    from-indigo-50/60 via-white/40 to-violet-100/60
                    dark:from-slate-950 dark:via-indigo-950/30 dark:to-slate-900">
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- KIRI --}}
            <div class="lg:col-span-2 space-y-4">
                @include('filament.pages.transaksi-setoran.components.mode-selector')
                @include('filament.pages.transaksi-setoran.components.items-panel')
            </div>

            {{-- KANAN --}}
            <div class="space-y-4">
                @include('filament.pages.transaksi-setoran.components.summary-panel')
            </div>

        </div>
    </div>
    @include('filament.pages.transaksi-setoran.components.checkout-modal')
</x-filament-panels::page>
