<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ProdutoSeeder::class,
        ]);

        $categorias = Categoria::factory()->count(5)->create();
        Produto::factory()->count(30)->create([
            'categoria_id' => $categorias->random()->id,
        ]);
    }
}
