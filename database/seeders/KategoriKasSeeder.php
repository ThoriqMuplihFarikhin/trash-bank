<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriKasSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('kategori_kas')->insert([
            [
                'nama' => 'Saldo Awal',
                'tipe_default' => 'masuk',
                'keterangan' => 'Saldo awal kasir saat buka',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Tambah Modal',
                'tipe_default' => 'masuk',
                'keterangan' => 'Penambahan uang ke kasir',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Penjualan',
                'tipe_default' => 'masuk',
                'keterangan' => 'Pemasukan dari transaksi penjualan ke pengepul',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Pembelian',
                'tipe_default' => 'keluar',
                'keterangan' => 'Pembelian barang atau stok dari kasir',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Operasional',
                'tipe_default' => 'keluar',
                'keterangan' => 'Biaya operasional harian kasir',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Penarikan Kas',
                'tipe_default' => 'keluar',
                'keterangan' => 'Pengambilan kas dari laci kasir',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}
