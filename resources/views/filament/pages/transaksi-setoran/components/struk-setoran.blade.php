<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Setoran</title>
    <style>
        body {
            font-family: monospace;
            max-width: 320px;
            margin: auto;
            color: #000;
        }
        .center { text-align: center; }
        .line { border-top: 1px dashed #000; margin: 6px 0; }
        .row { display: flex; justify-content: space-between; }
        .small { font-size: 12px; }
        .bold { font-weight: bold; }
    </style>
</head>
<body
    onload="window.print()"
    onafterprint="window.location.href='{{ url('/admin/transaksi-setoran') }}'"
>

    {{-- HEADER TOKO --}}
    <div class="center">
        @if ($toko?->logo)
            <img src="{{ asset('storage/' . $toko->logo) }}" width="60" style="margin-bottom:6px;">
        @endif

        <div class="bold" style="font-size:16px;">
            {{ strtoupper($toko->nama_toko ?? 'BANK SAMPAH') }}
        </div>

        <div class="small">
            {{ $toko->alamat ?? '-' }},
            {{ $toko->desa ?? '' }}<br>
            {{ $toko->kecamatan ?? '' }},
            {{ $toko->kabupaten ?? '' }}<br>
            Telp: {{ $toko->no_telepon ?? '-' }}<br>
            {{ $toko->email ?? '' }}
        </div>
    </div>

    <div class="line"></div>

    {{-- IDENTITAS --}}
    <div class="small">
        @if ($nasabah)
            Nama : {{ $nasabah->nama }} <br>
            No Nasabah  : {{ $nasabah->nik }} <br>
        @else
            Nama : Donatur Umum <br>
            NIK  : - <br>
        @endif

        Tgl  : {{ now()->format('d/m/Y H:i') }} <br>
        Petugas : {{ $petugas ?? '-' }}
    </div>

    <div class="line"></div>

    {{-- RINGKASAN --}}
    <div class="row small">
        <span>Jenis</span>
        <span>{{ $jenis }}</span>
    </div>
    <div class="row small">
        <span>Total Berat</span>
        <span>{{ number_format($berat ?? 0, 2) }} Kg</span>
    </div>
    <div class="row small">
        <span>Nilai</span>
        <span>Rp {{ number_format($nilai ?? 0, 0, ',', '.') }}</span>
    </div>
    <div class="row small">
        <span>Poin</span>
        <span>{{ $poin ?? 0 }}</span>
    </div>

    <div class="line"></div>

    <div class="center small">
        <em>
            “Sampah hari ini,<br>
            tabungan untuk masa depan.”
        </em>
        <br><br>
        Terima kasih telah menjaga bumi 🌱
    </div>

</body>
</html>
