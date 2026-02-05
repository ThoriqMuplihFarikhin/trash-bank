<x-filament-panels::page>
    <div class="space-y-10">

        {{-- Header Profile --}}
        <div class="relative overflow-hidden rounded-3xl">
            <div class="absolute inset-0
                bg-linear-to-br
                from-indigo-200/40 via-white/20 to-violet-300/30
                dark:from-indigo-950/40 dark:via-slate-900/20 dark:to-violet-950/40">
            </div>

            <div class="relative flex items-center gap-6 p-8">
                <div class="h-24 w-24 overflow-hidden rounded-2xl
                            bg-white/70 dark:bg-slate-900/60
                            ring-2 ring-indigo-300/40 dark:ring-indigo-700/40
                            flex items-center justify-center">
                    @if ($this->data['logo'] ?? false)
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::url($this->data['logo']) }}"
                            alt="Logo Toko"
                            class="h-full w-full object-cover"
                        >
                    @else
                        <x-heroicon-o-building-storefront class="h-12 w-12 text-white-400" />
                    @endif
                </div>

                <div class="flex-1">
                    <h1 class="text-3xl font-bold text-indigo-800 dark:text-indigo-200">
                        {{ $this->data['nama_toko'] ?? 'Nama Toko' }}
                    </h1>

                    <p class="mt-1 text-sm text-indigo-700/80 dark:text-indigo-400/80">
                        {{ $this->data['alamat'] ?? 'Alamat toko belum diisi' }}
                    </p>

                    <div class="mt-2 text-xs text-indigo-600/70 dark:text-indigo-500/70">
                        {{ ($this->data['desa'] ?? 'Desa') }},
                        {{ ($this->data['kecamatan'] ?? 'Kecamatan') }},
                        {{ ($this->data['kabupaten'] ?? 'Kabupaten') }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Form --}}
        <form wire:submit.prevent="save" class="space-y-6">
            {{ $this->form }}

            <div class="flex justify-end pt-4">
                <x-filament::button type="submit" size="lg">
                    Simpan Informasi Toko
                </x-filament::button>
            </div>
        </form>

    </div>
</x-filament-panels::page>
