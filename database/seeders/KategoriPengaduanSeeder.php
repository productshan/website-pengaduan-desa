<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriPengaduanSeeder extends Seeder
{
    public function run()
    {
        DB::table('kategori_pengaduans')->insert([
            [
                'nama_kategori' => 'Infrastruktur Jalan',
                'deskripsi' => 'Laporan terkait jalan rusak, berlubang, atau tidak layak digunakan.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kategori' => 'Kebersihan Lingkungan',
                'deskripsi' => 'Laporan mengenai sampah menumpuk, drainase tersumbat, atau pencemaran.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kategori' => 'Keamanan dan Ketertiban',
                'deskripsi' => 'Laporan tentang gangguan keamanan, keributan, atau tindak kriminal.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kategori' => 'Pelayanan Publik',
                'deskripsi' => 'Masalah terkait pelayanan pemerintah desa seperti administrasi dan surat menyurat.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kategori' => 'Sosial dan Kesejahteraan',
                'deskripsi' => 'Laporan mengenai bantuan sosial, kemiskinan, atau kesejahteraan warga.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
