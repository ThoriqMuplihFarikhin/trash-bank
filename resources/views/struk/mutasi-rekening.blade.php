<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Mutasi Rekening</title>

    <style>
        body { font-family: monospace; max-width: 320px; margin: auto; color: #000; padding: 10px; }
        .center { text-align: center; }
        .line { border-top: 1px dashed #000; margin: 8px 0; }
        .row { display: flex; justify-content: space-between; gap: 12px; }
        .small { font-size: 12px; }
        .bold { font-weight: bold; }
    </style>
</head>

<body
    onload="window.print()"
    onafterprint="window.location.href='{{ $backUrl }}'"
>
    {{-- HEADER --}}
    <div class="center">
        @if ($toko?->logo)
            <img src="{{ asset('storage/' . $toko->logo) }}" width="55" style="margin-bottom:6px;">
        @endif

        <div class="bold" style="font-size:16px;">
            {{ strtoupper($toko->nama_toko ?? 'BANK SAMPAH') }}
        </div>

        <div class="small">
            {{ $toko->alamat ?? '-' }} <br>
            {{ $toko->desa ?? '' }},
            {{ $toko->kecamatan ?? '' }},
            {{ $toko->kabupaten ?? '' }} <br>
            Telp: {{ $toko->no_telepon ?? '-' }}
        </div>
    </div>

    <div class="line"></div>

    {{-- IDENTITAS --}}
    <div class="small">
        <div>Nama : {{ $trx->rekening?->nasabah?->nama ?? '-' }}</div>
        <div>NIK  : {{ $trx->rekening?->nasabah?->nik ?? '-' }}</div>
        <div>Tgl  : {{ \Carbon\Carbon::parse($trx->tanggal)->format('d/m/Y') }}</div>
    </div>

    <div class="line"></div>

    {{-- DETAIL --}}
    <div class="row small">
        <span>Jenis</span>
        <span>{{ strtoupper($trx->tipe) }}</span>
    </div>

    <div class="row small">
        <span>Judul</span>
        <span style="text-align:right">{{ $trx->judul }}</span>
    </div>

    <div class="row small">
        <span>Poin</span>
        <span>
            {{ $trx->tipe === 'masuk' ? '+' : '-' }}
            {{ number_format((int) ($trx->poin ?? 0)) }}
        </span>
    </div>

    <div class="row small">
        <span>Saldo</span>
        <span>
            {{ $trx->tipe === 'masuk' ? '+' : '-' }}
            Rp {{ number_format((float) ($trx->saldo ?? 0), 0, ',', '.') }}
        </span>
    </div>

    <div class="line"></div>

    <div class="small">
        Sumber: {{ $trx->sumber ?? '-' }} <br>
        Ket: {{ $trx->keterangan ?? '-' }}
    </div>

    <div class="line"></div>

    <div class="center small">
        Terima kasih 🙏
    </div>
</body>
</html>
