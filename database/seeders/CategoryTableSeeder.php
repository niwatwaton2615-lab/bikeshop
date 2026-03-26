<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class CategoryTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('category')->insert([
            ['name' => 'อะไหล่'],
            ['name' => 'เครื่องแต่งกาย'],
            ['name' => 'รองเท้า'],
            ['name' => 'แว่นตา'],
            ['name' => 'อุปกรณ์เสริม'],
            ['name' => 'อิเล็กทรอนิกส์'],
        ]);
    }
}
