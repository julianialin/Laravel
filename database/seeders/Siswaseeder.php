<?php

namespace Database\Seeders;

use App\Models\Siswa;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class Siswaseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       Siswa::create([
            'kelas_id' => 'XI RPL 1',
            'nis' => '242510182',
            'nama_siswa' => 'Alin Juliani',
            'jenis_kelamin' => 'Perempuan',
            'tanggal_lahir' => '10 Juli 2008',
            'alamat' => 'panawangan',
            'email' => 'julianialin053@gmail.com',
            'no_telepon' => '098766554',
        ]); 
    }
}