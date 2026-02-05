<div class="rounded-2xl
            bg-linear-to-br from-white/90 via-indigo-50/80 to-white/70
            dark:from-slate-900/80 dark:via-indigo-950/40 dark:to-slate-900/70
            p-4 space-y-4 shadow-sm border border-indigo-200/40 dark:border-indigo-800/40">

    {{-- Header --}}
    <div class="border-b border-indigo-200/40 dark:border-indigo-900/40 pb-3">
        <div class="text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400">
            Petugas
        </div>

        <div class="mt-0.5 font-semibold text-indigo-800 dark:text-indigo-200">
            {{ $petugasNama }}
        </div>

        <div class="mt-1 text-xs text-slate-500 dark:text-slate-400">
            {{ $tanggalHariIni }}
        </div>
    </div>

    {{-- Mode --}}
    @if ($mode === 'pembelian')
        <input
            type="text"
            wire:model.debounce.500ms="nik"
            placeholder="Masukkan NIK Nasabah"
            class="w-full rounded-xl border
                   border-indigo-200/40 dark:border-indigo-800/40
                   p-2
                   bg-white/90 dark:bg-slate-900/70
                   text-indigo-800 dark:text-indigo-200
                   focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400">

        @if ($nasabah)
            <div class="mt-2 rounded-xl
                        bg-indigo-50/70 dark:bg-indigo-900/30
                        p-2 border border-indigo-200/40 dark:border-indigo-800/40
                        text-sm">
                <div class="font-semibold text-indigo-800 dark:text-indigo-200">
                    {{ $nasabah->nama }}
                </div>
                <div class="text-slate-500 dark:text-slate-400">
                    {{ $nasabah->alamat }}
                </div>
            </div>
        @endif
    @else
        <div class="rounded-xl
                    bg-violet-50/70 dark:bg-violet-900/30
                    p-2 border border-violet-200/40 dark:border-violet-800/40
                    text-sm text-violet-700 dark:text-violet-300">
            Mode Donasi – Nasabah Umum
        </div>
    @endif

    <hr class="border-indigo-200/40 dark:border-indigo-900/40">

    <div class="text-sm flex justify-between">
        <span class="text-slate-600 dark:text-slate-300">Total Berat</span>
        <span class="font-medium text-indigo-700 dark:text-indigo-300">
            {{ number_format($totalBerat, 2) }} kg
        </span>
    </div>

    <div class="text-sm flex justify-between">
        <span class="text-slate-600 dark:text-slate-300">Total Nilai</span>
        <span class="font-medium text-indigo-700 dark:text-indigo-300">
            Rp {{ number_format($totalNilai, 0, ',', '.') }}
        </span>
    </div>

    <div class="text-sm flex justify-between font-semibold
                text-indigo-800 dark:text-indigo-200">
        <span>Poin</span>
        <span>{{ $totalPoin }}</span>
    </div>

    <x-filament::button
    wire:click="openCheckout"
    :disabled="!$sesiAktif || ($mode === 'pembelian' && blank($nik))"
    class="w-full mt-4 py-3 rounded-xl
           disabled:opacity-50 disabled:cursor-not-allowed"
>
    {{ $sesiAktif ? 'Selesaikan Transaksi' : 'Sesi Belum Dibuka' }}
</x-filament::button>

</div>
