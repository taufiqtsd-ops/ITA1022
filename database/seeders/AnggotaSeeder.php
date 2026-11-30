<?php

namespace Database\Seeders;

use App\Models\Anggota;
use Illuminate\Database\Seeder;

class AnggotaSeeder extends Seeder
{
    public function run(): void
    {
        Anggota::create([
            'nama' => 'Pak MA',
            'ptn' => 'Wali kelas ITA 1022',
            'is_guru' => true,
            'foto' => 'PakMa.jpg',
            'julukan' => 'Wali Kelas ITA1022'
        ]);

        $data = [
            ['Jamal', 'FH UI', 'SMAN 6 PPU', 'Jamal.jpg'],
            ['Auliyah', 'FKG UB', 'SMAS Muhammadiyah 1 Balikpapan','Aulia.jpg'],
            ['Alyaa', 'FK UNPAD', 'SMAN 4 Balikpapan,', 'Alya.jpg'],
            ['Arief', 'FK UNMUL','MAN 2 Samarinda', 'Arief.jpg'],
            ['Safira', 'FK UNDIP', 'SMAN 1 Balikpapan', 'Safira.jpg'],
            ['Taufiq', 'STEI ITB', 'SMK Negeri 1 Balikpapan', 'Taufiq.jpg'],
            ['Fadhil', 'FT UB', 'SMA IT Istiqomah Balikpapan', 'Fadhil.jpg'],
            ['Alfons', 'FF UNAIR', 'SMAN 1 Tenggarong', 'Alfons.jpg'],
            ['Annisa', 'FK UI', 'SMAN 3 Bandung', 'Annisa.jpg'],
            ['Valen', 'FK UGM', 'SMAN 2 Sendawar', 'Valen.jpg'],
            ['Andre', 'FT UB','SMAN 5 Balikpapan', 'Andre.jpg'],
            ['Fauzan', 'FAPET UB', 'SMAN 1 Tenjolaya', 'Fauzan.jpg'],
        ];


        foreach ($data as $i => $d) {
            Anggota::create([
                'nama' => $d[0],
                'ptn' => $d[1],
                'sekolah' => $d[2],
                'foto' => $d[3],
                'julukan' => 'Penghuni INTEN ITA1022',
                'urutan' => $i + 1,
            ]);
        }
    }
}