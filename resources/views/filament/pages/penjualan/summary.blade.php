<div class="fi-fo-card p-5 space-y-4">

    <div class="text-lg font-semibold text-indigo-900 dark:text-indigo-100">
        Ringkasan Penjualan
    </div>

    <div class="h-px bg-indigo-200/40 dark:bg-indigo-900/40"></div>

    {{-- Total Jenis --}}
    <div class="rounded-2xl p-4
                bg-indigo-50/70 dark:bg-indigo-950/40
                border border-indigo-200/40 dark:border-indigo-900/40
                flex items-center gap-4">
        <div class="w-10 h-10 rounded-xl
                    bg-indigo-500 text-white
                    flex items-center justify-center shadow">
            <x-heroicon-o-cube class="w-5 h-5" />
        </div>
        <div class="flex-1">
            <div class="text-sm text-indigo-600 dark:text-indigo-400">Total Jenis</div>
            <div class="text-lg font-semibold text-indigo-900 dark:text-indigo-100">
                {{ count($items) }}
            </div>
        </div>
    </div>

    {{-- Total Berat --}}
    <div class="rounded-2xl p-4
                bg-emerald-50/70 dark:bg-emerald-950/30
                border border-emerald-200/40 dark:border-emerald-900/40
                flex items-center gap-4">
        <div class="w-10 h-10 rounded-xl
                    bg-emerald-500 text-white
                    flex items-center justify-center shadow">
            <x-heroicon-o-scale class="w-5 h-5" />
        </div>
        <div class="flex-1">
            <div class="text-sm text-emerald-600 dark:text-emerald-400">Total Berat</div>
            <div class="text-lg font-semibold text-emerald-900 dark:text-emerald-100">
                {{ number_format($this->totalBerat, 2) }} Kg
            </div>
        </div>
    </div>

    {{-- Total Nilai --}}
    <div class="rounded-2xl p-4
                bg-amber-50/70 dark:bg-amber-950/30
                border-2 border-amber-300/60 dark:border-amber-800/60
                flex items-center gap-4">
        <div class="w-10 h-10 rounded-xl
                    bg-amber-400 text-amber-900
                    flex items-center justify-center shadow">
            <x-heroicon-o-currency-dollar class="w-5 h-5" />
        </div>
        <div class="flex-1">
            <div class="text-sm text-amber-700 dark:text-amber-400">
                Total Nilai Penjualan
            </div>
            <div class="text-2xl font-bold text-amber-800 dark:text-amber-200">
                Rp {{ number_format($this->totalNilai, 0, ',', '.') }}
            </div>
        </div>
    </div>

    {{-- Action --}}
    <button
        wire:click="$set('showCheckout', true)"
        class="fi-btn w-full py-3 text-base"
    >
        $ Selesaikan Penjualan
    </button>

    <p class="text-xs text-center text-indigo-600/70 dark:text-indigo-400/70">
        Pastikan semua data sudah benar sebelum menyelesaikan transaksi
    </p>
</div>

@if ($showCheckout)
<div
    x-data
    @keydown.escape.prevent="$wire.set('showCheckout', false)"
    class="fixed inset-0 bg-black/40 dark:bg-black/70 backdrop-blur-[2px]
           flex items-center justify-center z-50"
>
    <div
        class="w-full max-w-sm rounded-2xl shadow-2xl px-5 py-6 space-y-6
               bg-linear-to-br from-white via-indigo-50 to-violet-100
               dark:from-slate-900 dark:via-indigo-950/40 dark:to-slate-900
               border border-indigo-200/60 dark:border-indigo-800/60"
    >
        <div class="text-center font-bold text-lg text-indigo-800 dark:text-indigo-200">
            CHECKOUT PENJUALAN
        </div>

        @error('jenisPembayaran')
            <div class="text-center text-sm text-red-600">
                {{ $message }}
            </div>
        @enderror

        <div class="text-center text-sm space-y-2">
            <div class="text-2xl font-extrabold text-indigo-800 dark:text-indigo-200">
                {{ number_format($this->totalBerat, 2) }} Kg
            </div>

            <div class="text-sm">
                Rp {{ number_format($this->totalNilai, 0, ',', '.') }}
            </div>
        </div>

        <div class="space-y-2">
            <label class="flex items-center gap-3 p-3 rounded-xl border cursor-pointer">
                <input type="radio" wire:model.live="jenisPembayaran" value="cash">
                Cash
            </label>

            <label class="flex items-center gap-3 p-3 rounded-xl border cursor-pointer">
                <input type="radio" wire:model.live="jenisPembayaran" value="bank">
                Bank
            </label>
        </div>

        <button wire:click="checkout" class="w-full py-3 fi-btn">
            Proses Penjualan
        </button>

        <button wire:click="$set('showCheckout', false)" class="w-full text-sm">
            Batal
        </button>
    </div>
</div>
@endif
