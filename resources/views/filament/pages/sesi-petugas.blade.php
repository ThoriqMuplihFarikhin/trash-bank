<x-filament-panels::page>

    {{-- ========================= --}}
    {{-- FORM (JANGAN DIHILANGKAN) --}}
    {{-- ========================= --}}
    <form wire:submit.prevent="save">
        {{ $this->form }}
        <br>
        <x-filament::actions :actions="$this->getFormActions()" />
    </form>

    {{-- ========================= --}}
    {{-- RIWAYAT TRANSAKSI SESI --}}
    {{-- ========================= --}}
    <x-filament::section>
        <x-slot name="heading">
            <div class="w-full text-center text-lg font-bold tracking-wide">
                Riwayat Transaksi Sesi Kasir
            </div>
            <div class="text-center text-sm text-gray-500 dark:text-gray-400">
                Pergerakan saldo tunai & non-tunai pada sesi ini
            </div>
        </x-slot>

        @php
            $record = $this->record;

            $rows = collect();

            /* =========================
            | SALDO AWAL
            ========================= */
            $saldoCash     = (int) ($record->saldo_awal ?? 0);
            $saldoTransfer = 0;

            /* ============================================================
            | 1) RIWAYAT SESI DARI KAS_TRANSAKSIS (SUMBER UTAMA)
            ============================================================ */
            $kasTransaksis = \App\Models\KasTransaksi::query()
                ->with(['kategori', 'akunKas'])
                ->where('id_sesi_petugas', $record->id)
                ->orderBy('waktu')
                ->get();

            foreach ($kasTransaksis as $kas) {
                $time = \Carbon\Carbon::parse($kas->waktu);

                $metode = 'Tunai';
                if ($kas->akunKas && $kas->akunKas->jenis !== 'cash') {
                    $metode = 'Bank';
                }

                $amount = $kas->tipe === 'masuk'
                    ? (float) $kas->nominal
                    : - (float) $kas->nominal;

                $kategoriLabel = $kas->kategori->nama ?? $kas->judul ?? '-';

                $rows->push([
                    'timestamp'   => $time->timestamp,
                    'time'        => $time,
                    'source'      => ucfirst($kategoriLabel),
                    'method'      => $metode,
                    'ref'         => 'KS-' . $time->format('Ymd') . '-' . $kas->id,
                    'amount'      => $amount,
                    'affectsCash' => $metode === 'Tunai',
                    'affectsBank' => $metode === 'Bank',
                ]);
            }

            /* ============================================================
            | 2) TAMPILKAN NABUNG (TABUNGAN) & DONASI
            |    -> hanya info, tidak memengaruhi saldo kas
            |    -> ambil dari tabel setoran
            ============================================================ */
            $setoransInfo = \App\Models\Setoran::query()
                ->where('id_petugas', $record->id_petugas)
                ->where('waktu_transaksi', '>=', $record->waktu_mulai)
                ->when(
                    $record->waktu_selesai,
                    fn ($q) => $q->where('waktu_transaksi', '<=', $record->waktu_selesai)
                )
                ->where(function ($q) {
                    $q->where('metode', 'tabungan')
                      ->orWhere('jenis', 'donasi');
                })
                ->orderBy('waktu_transaksi')
                ->get();

            foreach ($setoransInfo as $setoran) {
                $time = \Carbon\Carbon::parse($setoran->waktu_transaksi);

                $methodLabel = match (true) {
                    $setoran->jenis === 'pembelian' && $setoran->metode === 'tabungan' => 'Tabungan',
                    $setoran->jenis === 'donasi' => 'Donasi',
                    default => strtoupper($setoran->metode ?? 'INFO'),
                };

                $ref = 'ST-' . $time->format('Ymd') . '-' . $setoran->id;

                $rows->push([
                    'timestamp'   => $time->timestamp,
                    'time'        => $time,
                    'source'      => 'Pembelian',
                    'method'      => $methodLabel,
                    'ref'         => $ref,
                    'amount'      => 0,          // <- penting: tidak mengubah saldo
                    'affectsCash' => false,
                    'affectsBank' => false,
                ]);
            }

            /* =========================
            | URUTKAN KRONOLOGIS
            ========================= */
            $rows = $rows->sortBy('timestamp')->values();
        @endphp

        <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800">
            <table class="w-full text-sm text-center">

                <thead class="bg-slate-50 dark:bg-gray-900/40 font-bold">
                    <tr>
                        <th class="px-4 py-3">Waktu</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Metode</th>
                        <th class="px-4 py-3">Referensi</th>
                        <th class="px-4 py-3">Perubahan</th>
                        <th class="px-4 py-3 text-emerald-600">Tunai</th>
                        <th class="px-4 py-3 text-sky-600">Non-Tunai</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">

                    {{-- SALDO AWAL --}}
                    <tr class="font-semibold bg-slate-50 dark:bg-gray-900/40">
                        <td>{{ \Carbon\Carbon::parse($record->waktu_mulai)->format('d/m/Y H:i') }}</td>
                        <td>Saldo Awal</td>
                        <td>OPEN</td>
                        <td>-</td>
                        <td class="text-gray-400">—</td>
                        <td>Rp {{ number_format($saldoCash, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($saldoTransfer, 0, ',', '.') }}</td>
                    </tr>

                    @forelse ($rows as $row)
                        @php
                            if ($row['affectsCash']) {
                                $saldoCash += $row['amount'];
                            }
                            if ($row['affectsBank']) {
                                $saldoTransfer += $row['amount'];
                            }
                        @endphp

                        <tr class="hover:bg-slate-50 dark:hover:bg-gray-900/40 transition">
                            <td class="px-4 py-3">{{ $row['time']->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3">{{ $row['source'] }}</td>

                            <td class="px-4 py-3">
                                <x-filament::badge
                                    :color="match($row['method']) {
                                        'Tunai'    => 'success',
                                        'Bank'     => 'info',
                                        'Tabungan' => 'warning',
                                        'Donasi'   => 'gray',
                                        default    => 'gray',
                                    }">
                                    {{ strtoupper($row['method']) }}
                                </x-filament::badge>
                            </td>

                            <td class="px-4 py-3">{{ $row['ref'] }}</td>

                            <td class="px-4 py-3 font-semibold {{ $row['amount'] >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $row['amount'] >= 0 ? '+' : '-' }}
                                Rp {{ number_format(abs($row['amount']), 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3">Rp {{ number_format($saldoCash, 0, ',', '.') }}</td>
                            <td class="px-4 py-3">Rp {{ number_format($saldoTransfer, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="italic text-gray-500 py-6">
                                Belum ada transaksi pada sesi ini
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

    </x-filament::section>

</x-filament-panels::page>
