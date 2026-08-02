<?php

namespace Database\Factories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Produto>
 */
class ProdutoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    
    public function definition(): array
    {
        $adjetivos = ['Premium', 'Gamer', 'Wireless', 'Importado', 'Edição Limitada', 'Pro', 'Vintage'];
        $objetos = ['Teclado', 'Mouse', 'Monitor', 'Cadeira', 'Headset', 'Smartphone', 'Notebook'];

    $nome = $this->faker->randomElement($adjetivos) . ' ' . $this->faker->randomElement($objetos) . ' ' . $this->faker->bothify('##??');
        return [
            'nome_produto' => $nome,
            'preco_base' => fake()->randomFloat(2,10,500),
            'descricao'=> fake()->paragraph(),
            'categoria_id' => Categoria::factory(),
            'estoque' => $this->faker->numberBetween(0, 100),
            'sku' =>strtoupper(fake()->bothify('???-####')),
            'slug' => Str::slug($nome) . '-' . $this->faker->unique()->numberBetween(1, 9999),
        ];
    }
}
