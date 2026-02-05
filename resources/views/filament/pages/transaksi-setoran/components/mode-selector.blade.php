<div class="grid grid-cols-2 gap-3">
    <button
        wire:click="$set('mode', 'pembelian')"
        class="w-full py-4 rounded-2xl text-lg font-semibold transition-all duration-200
        {{ $mode === 'pembelian'
            ? 'bg-linear-to-r from-indigo-600 via-violet-600 to-fuchsia-600
               text-white shadow-lg ring-2 ring-indigo-300/60 dark:ring-indigo-500/60'
            : 'bg-white/70 dark:bg-slate-900/60
               text-indigo-700 dark:text-indigo-200
               border border-indigo-200/40 dark:border-indigo-800/40
               hover:bg-indigo-50/80 dark:hover:bg-indigo-900/30' }}">

        🛒 PEMBELIAN
    </button>

    <button
        wire:click="$set('mode', 'donasi')"
        class="w-full py-4 rounded-2xl text-lg font-semibold transition-all duration-200
        {{ $mode === 'donasi'
            ? 'bg-linear-to-r from-indigo-600 via-violet-600 to-fuchsia-600
               text-white shadow-lg ring-2 ring-violet-300/60 dark:ring-violet-500/60'
            : 'bg-white/70 dark:bg-slate-900/60
               text-violet-700 dark:text-violet-200
               border border-violet-200/40 dark:border-violet-800/40
               hover:bg-violet-50/80 dark:hover:bg-violet-900/30' }}">

        🤝 DONASI
    </button>
</div>
