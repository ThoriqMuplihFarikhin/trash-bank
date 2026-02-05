<div class="fi-fo-card p-6 space-y-5">
    {{-- Title --}}
    <div class="flex items-center gap-4">
        <div class="w-12 h-12 rounded-2xl
                    bg-linear-to-br from-indigo-500 to-violet-600
                    flex items-center justify-center
                    shadow-md">
            <x-heroicon-o-cube class="w-6 h-6 text-white" />
        </div>

        <div>
            <h2 class="text-2xl font-semibold text-indigo-900 dark:text-indigo-100">
                Penjualan Sampah ke Pengepul
            </h2>
            <p class="text-sm text-indigo-600/80 dark:text-indigo-400/80">
                Kelola transaksi penjualan dari gudang ke pengepul
            </p>
        </div>
    </div>

    {{-- Info Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        {{-- Petugas --}}
        <div class="rounded-2xl p-4
                    bg-indigo-50/70 dark:bg-indigo-950/40
                    border border-indigo-200/40 dark:border-indigo-900/40">
            <div class="flex items-center gap-3">
                <x-heroicon-o-user class="w-5 h-5 text-indigo-600 dark:text-indigo-400" />
                <div>
                    <div class="text-xs text-indigo-600/80 dark:text-indigo-400/80">Petugas</div>
                    <div class="font-medium text-indigo-900 dark:text-indigo-100">
                        {{ auth()->user()->name ?? 'Petugas' }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Tanggal --}}
        <div class="rounded-2xl p-4
                    bg-emerald-50/70 dark:bg-emerald-950/30
                    border border-emerald-200/40 dark:border-emerald-900/40">
            <div class="flex items-center gap-3">
                <x-heroicon-o-calendar class="w-5 h-5 text-emerald-600 dark:text-emerald-400" />
                <div>
                    <div class="text-xs text-emerald-600/80 dark:text-emerald-400/80">
                        Tanggal Transaksi
                    </div>
                    <div class="font-medium text-emerald-900 dark:text-emerald-100">
                        {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}
                    </div>
                </div>
            </div>
        </div>


       {{-- Pilih Pengepul --}}
<div class="space-y-1">
    <label class="text-sm font-medium text-indigo-200">
        Pilih Pengepul
    </label>

    <div class="
        fi-input-wrp
        h-12
        flex items-center gap-3 px-4
        bg-white/5 dark:bg-slate-900/60
        border border-indigo-400/30 dark:border-indigo-700/40
        rounded-xl
    ">
        <x-heroicon-o-building-storefront
            class="w-5 h-5 text-indigo-400" />

        <select
            wire:model="pengepul_id"
            class="
                fi-input
                w-full h-full
                bg-transparent
                text-indigo-100
                focus:outline-none
            ">
            <option value="">-- Pilih Pengepul --</option>
            @foreach ($this->pengepuls as $p)
                <option value="{{ $p->id }}">{{ $p->nama }}</option>
            @endforeach
        </select>
    </div>

    <p class="text-xs text-indigo-400/80">
        Tentukan tujuan penjualan sampah dari gudang
    </p>
</div>




        {{-- Catatan --}}
        {{-- Catatan Transaksi --}}
<div class="space-y-1">
    <label class="flex items-center gap-2 text-sm font-medium text-indigo-200">
        <x-heroicon-o-pencil-square class="w-4 h-4 text-indigo-400" />
        Catatan Transaksi
    </label>

    <div class="
        fi-input-wrp
        h-12
        flex items-center gap-3 px-4
        bg-white/5 dark:bg-slate-900/60
        border border-indigo-400/30 dark:border-indigo-700/40
        rounded-xl
    ">
        <x-heroicon-o-chat-bubble-left-right
            class="w-5 h-5 text-indigo-400" />

        <input
            type="text"
            wire:model="catatan"
            placeholder="Contoh: dijual ke pengepul A, pembayaran tunai"
            class="
                fi-input
                w-full h-full
                bg-transparent
                text-indigo-100
                placeholder:text-indigo-400/60
                focus:outline-none
            "
        />
    </div>

    <p class="text-xs text-indigo-400/80">
        Informasi tambahan untuk membantu pelacakan dan audit transaksi.
    </p>
</div>

    </div>
</div>
