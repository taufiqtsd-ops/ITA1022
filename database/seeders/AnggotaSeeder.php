<?php

namespace Database\Seeders;

use App\Models\Anggota;
use Illuminate\Database\Seeder;

class AnggotaSeeder extends Seeder
{
    public function run(): void
    {
        Anggota::create([
            'nama' => 'Nama Wali Kelas',
            'ptn' => 'Wali kelas ITA 1022',
            'is_guru' => true,
            'foto' => 'PakMa.jpg',
        ]);

        $data = [
            ['Jamal', 'FH UI'],
            ['Auliyah', 'FKG UB'],
            ['Alyaa', 'FK UNPAD'],
            ['Arief', 'FK UNMUL'],
            ['Safira', 'FK UNDIP'],
            ['Taufiq', 'STEI ITB', 'SMK Negeri 1 Balikpapan'],
            ['Fadhil', 'FT UB'],
            ['Alfons', 'FF UNAIR'],
            ['Annisa', 'FK UI'],
            ['Valen', 'FK UGM'],
            ['Andre', 'FT UB'],
            ['Fauzan', 'FAPET UB'],
        ];

        $foto = [
            'Jamal' => 'Jamal.jpg', 'Auliyah' => 'Aulia.jpg', 'Alyaa' => 'Alya.jpg',
            'Arief' => 'Arief.jpg', 'Safira' => 'Safira.jpg', 'Taufiq' => 'Taufiq.jpg',
            'Fadhil' => 'Fadhil.jpg', 'Alfons' => 'Alfons.jpg', 'Annisa' => 'Annisa.jpg',
            'Valen' => 'Valen.jpg', 'Andre' => 'Andre.jpg', 'Fauzan' => 'Fauzan.jpg',
        ];

        foreach ($data as $i => $d) {
            Anggota::create([
                'nama' => $d[0],
                'ptn' => $d[1],
                'sekolah' => $d[2] ?? 'Belum diisi',
                'foto' => $foto[$d[0]],
                'urutan' => $i + 1,
            ]);
        }
    }
}