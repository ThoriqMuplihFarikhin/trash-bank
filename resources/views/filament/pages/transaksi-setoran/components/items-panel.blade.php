<div class="rounded-2xl
            bg-linear-to-br from-white/80 via-indigo-50/70 to-white/60
            dark:from-slate-900/70 dark:via-indigo-950/40 dark:to-slate-900/60
            p-4 space-y-3 shadow-sm border border-indigo-200/40 dark:border-indigo-800/40">

    @foreach ($items as $i => $item)
        @php
            $selected = $item['id_sampah']
                ? \App\Models\Sampah::find($item['id_sampah'])
                : null;
        @endphp

        <div class="space-y-1">

            {{-- Search kecil --}}


            <div class="grid grid-cols-4 gap-2 items-end">
                <select
                    wire:model="items.{{ $i }}.id_sampah"
                    wire:change="recalculate"
                    class="col-span-2 rounded-xl border
                           border-indigo-200/40 dark:border-indigo-800/40
                           p-2
                           bg-white/90 dark:bg-slate-900/70
                           text-indigo-800 dark:text-indigo-200
                           focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400">
                    <option value="">Pilih Sampah</option>
                    @foreach (\App\Models\Sampah::where('status', true)->get() as $s)
                        <option value="{{ $s->id }}">
                            {{ $s->nama }} ({{ $s->satuan }})
                        </option>
                    @endforeach
                </select>

                <div class="relative">
                    <input
                        type="number"
                        wire:model="items.{{ $i }}.berat"
                        wire:input="recalculate"
                        placeholder="Berat"
                        class="w-full rounded-xl border
                               border-indigo-200/40 dark:border-indigo-800/40
                               p-2 pr-10
                               bg-white/90 dark:bg-slate-900/70
                               text-indigo-800 dark:text-indigo-200
                               focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400">

                    @if ($selected)
                        <span class="absolute right-2 top-1/2 -translate-y-1/2 text-xs
                                     text-indigo-500 dark:text-indigo-300">
                            {{ $selected->satuan }}
                        </span>
                    @endif
                </div>

                <div class="text-sm text-right font-semibold
                            text-indigo-700 dark:text-indigo-300">
                    Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                </div>
            </div>

            @if ($selected && $selected->keterangan)
                <div class="ml-1 text-xs text-slate-500 dark:text-slate-400">
                    {{ $selected->keterangan }}
                </div>
            @endif
        </div>
    @endforeach

    <button
        wire:click="addItem"
        class="mt-2 inline-flex items-center gap-1 text-sm font-medium
               text-indigo-600 dark:text-indigo-300
               hover:text-indigo-800 dark:hover:text-indigo-200
               transition">
        + Tambah Sampah
    </button>
</div>
