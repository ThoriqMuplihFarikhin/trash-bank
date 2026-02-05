<div class="fi-fo-card p-5 space-y-4">

    @foreach ($items as $i => $item)
        <div class="rounded-2xl p-4
                    bg-white/60 dark:bg-slate-900/50
                    border border-indigo-200/30 dark:border-indigo-900/30">

            <div class="grid grid-cols-12 gap-3 items-end">

    {{-- Jenis Sampah --}}
    <div class="col-span-4 space-y-1">
        <label class="text-sm font-medium text-indigo-800 dark:text-indigo-300">
            Jenis Sampah
        </label>

        <div class="fi-input-wrp h-11 flex items-center">
            <select wire:model="items.{{ $i }}.id_sampah"
                    class="fi-input w-full h-full bg-transparent">
                <option value="">-- Pilih --</option>
                @foreach ($this->stocks as $s)
                    <option value="{{ $s->id_sampah }}">
                        {{ $s->sampah->nama }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Berat --}}
    <div class="col-span-2 space-y-1">
        <label class="text-sm font-medium text-indigo-800 dark:text-indigo-300">
            Berat ({{ $item['satuan'] ?: '-' }})
        </label>

        <div class="fi-input-wrp h-11 flex items-center">
            <input type="number" step="0.01"
                   wire:model.live="items.{{ $i }}.berat"
                   class="fi-input w-full h-full bg-transparent"
                   placeholder="0">
        </div>
    </div>

    {{-- Harga --}}
    <div class="col-span-3 space-y-1">
        <label class="text-sm font-medium text-indigo-800 dark:text-indigo-300">
            Harga / {{ $item['satuan'] ?: '-' }}
        </label>

        <div class="fi-input-wrp h-11 flex items-center">
            <input type="number"
                   wire:model.live="items.{{ $i }}.harga"
                   class="fi-input w-full h-full bg-transparent"
                   placeholder="0">
        </div>
    </div>

    <div class="col-span-2 space-y-1">
    <label class="text-sm font-medium text-indigo-800 dark:text-indigo-300">
        Subtotal
    </label>

    @php
        $formatted = number_format($item['subtotal'], 0, ',', '.');
        $len = strlen($formatted);
    @endphp

    <div
        class="
            h-11
            rounded-xl
            flex items-center px-4
            bg-emerald-500/90 dark:bg-emerald-600/80
            text-white
            font-bold
            whitespace-nowrap
            overflow-hidden
            shadow-inner
        "
        style="
            font-size:
                {{ $len <= 3 ? '1.1rem' :
                   ($len <= 6 ? '0.95rem' :
                   ($len <= 7 ? '0.85rem' : '0.75rem')) }};
        "
    >
        <span class="tabular-nums">
            Rp {{ $formatted }}
        </span>
    </div>
</div>


    {{-- Remove --}}
    <div class="col-span-1 flex items-center justify-center h-11 mt-6">
        <button wire:click="removeItem({{ $i }})"
                class="text-rose-500 dark:text-rose-400 hover:underline">
            ✕
        </button>
    </div>
</div>
        </div>
    @endforeach

    <button wire:click="addItem"
        class="w-full py-3 rounded-2xl border-2 border-dashed
               border-emerald-400/60 dark:border-emerald-600/60
               text-emerald-700 dark:text-emerald-400
               hover:bg-emerald-50/50 dark:hover:bg-emerald-950/30
               transition font-medium">
        + Tambah Item
    </button>
</div>
