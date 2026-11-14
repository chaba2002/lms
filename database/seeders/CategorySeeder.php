<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $names = ['Ufugaji wa Kuku', 'Kilimo cha Mbogamboga', 'Ufugaji wa Samaki', 'Chakula cha Mifugo', 'Biashara ya Kilimo'];

        foreach ($names as $i => $name) {
            Category::firstOrCreate(['name' => $name], ['sort_order' => $i]);
        }
    }
}
