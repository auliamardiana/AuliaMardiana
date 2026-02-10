<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Siswa::create([
            [
                'kelas_id' => 1,
                'nis' => '242510183',
                'nama_siswa' => 'AULIA MARDIANA',
                'jenis_kelamin' => 'PEREMPUAN',
                'tanggal_lahir' => '14-03-2008',
                'alamat' => 'BANJARWARU,PANJALU',
                'email' => 'auliamardiana14@gmail.com',
                'no_telepon' => '085748586926',
            ],
            [
                'kelas_id' => 1,
                'nis' => '242510167',
                'nama_siswa' => 'RESTI AWALIA',
                'jenis_kelamin' => 'PEREMPUAN',
                'tanggal_lahir' => '22-10-2008',
                'alamat' => 'MANCAGAR,KAWALI',
                'email' => 'resti244@gmail.com',
                'no_telepon' => '0881023443816',
            ],
        ]);
    }
}

