<?php

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('settings')->insert([
          'name'    => 'RSIA Sayang Ibu',
          'alamat'  => 'Jl. Hamka, No.273 Parak Juar, Batusangkar, Tanah Datar',
          'telp'    => '(0752) 73729',
          'images'  => 'NULL',
          'created_at' => Carbon::now(),
          'updated_at' => Carbon::now()
        ]);
    }
}
