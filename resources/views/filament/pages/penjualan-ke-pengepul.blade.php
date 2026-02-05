<x-filament::page>
    {{-- HEADER FULL WIDTH --}}
    @include('filament.pages.penjualan.header-form')

    {{-- BODY --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">
        {{-- KIRI --}}
        <div class="lg:col-span-2 space-y-4">
            @include('filament.pages.penjualan.items-table')
        </div>

        {{-- KANAN --}}
        <div class="space-y-4">
            @include('filament.pages.penjualan.summary')
        </div>
    </div>
</x-filament::page>
