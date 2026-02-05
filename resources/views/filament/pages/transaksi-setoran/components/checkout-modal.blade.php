@if ($showCheckout)
<div
    x-data
    @keydown.escape.prevent="$wire.set('showCheckout', false)"
    class="fixed inset-0
           bg-black/40 dark:bg-black/70
           backdrop-blur-[2px]
           flex items-center justify-center z-50"
>
    <div
        class="w-full max-w-sm rounded-2xl shadow-2xl px-5 py-6 space-y-6
               bg-linear-to-br from-white via-indigo-50 to-violet-100
               dark:from-slate-900 dark:via-indigo-950/40 dark:to-slate-900
               border border-indigo-200/60 dark:border-indigo-800/60"
    >

        {{-- JUDUL --}}
        <div class="text-center font-bold text-lg text-indigo-800 dark:text-indigo-200">
            {{ $mode === 'donasi' ? 'CHECKOUT DONASI' : 'CHECKOUT SETORAN' }}
        </div>

        {{-- RINGKASAN --}}
        <div class="text-center text-sm space-y-2">

            {{-- IDENTITAS NASABAH (HANYA PEMBELIAN) --}}
            @if ($mode === 'pembelian' && $nasabah)
                <div class="rounded-xl
                            bg-indigo-100/70 dark:bg-indigo-900/30
                            p-2 border border-indigo-200/60 dark:border-indigo-800/60">
                    <div class="font-semibold text-indigo-800 dark:text-indigo-200">
                        {{ $nasabah->nama }}
                    </div>
                    <div class="text-xs text-slate-600 dark:text-slate-400">
                        NIK: {{ $nasabah->nik }}
                    </div>
                </div>
            @endif

            <div class="font-semibold text-indigo-700 dark:text-indigo-300">
                Total Berat
            </div>

            <div class="text-2xl font-extrabold text-indigo-800 dark:text-indigo-200">
                {{ number_format($totalBerat, 2) }} Kg
            </div>

            @if ($mode === 'pembelian')
                <div class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                    Nilai:
                    <span class="font-semibold text-indigo-700 dark:text-indigo-300">
                        Rp {{ number_format($totalNilai, 0, ',', '.') }}
                    </span>
                </div>

                <div class="text-sm text-slate-600 dark:text-slate-400">
                    Poin:
                    <span class="font-semibold text-violet-700 dark:text-violet-300">
                        {{ $totalPoin }}
                    </span>
                </div>
            @endif
        </div>

        {{-- ACTION --}}
        @if ($mode === 'donasi')
            <button
                wire:click="checkoutDonasi"
                class="w-full py-3 rounded-xl text-white font-bold transition
                       bg-linear-to-r from-emerald-500 to-teal-500
                       hover:from-emerald-600 hover:to-teal-600
                       shadow"
            >
                Terima Donasi
            </button>
        @else
            <div class="grid grid-cols-2 gap-3 pt-2">
                <button
    wire:click="checkoutTabung"
    @disabled(! $sesiAktif)
    class="py-3 rounded-xl disabled:opacity-50 disabled:cursor-not-allowed">
    Tabung
</button>

                <button
                    wire:click="checkoutTarik"
                    class="py-3 rounded-xl text-white font-bold transition
                           bg-linear-to-r from-amber-500 to-orange-500
                           hover:from-amber-600 hover:to-orange-600
                           shadow"
                >
                    Tarik
                </button>
            </div>
        @endif

        <button
            wire:click="$set('showCheckout', false)"
            class="w-full mt-2 text-sm text-slate-500
                   hover:text-indigo-700 dark:hover:text-indigo-300"
        >
            Batal
        </button>

    </div>
</div>
@endif
