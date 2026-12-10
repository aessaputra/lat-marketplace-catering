<?php

namespace Database\Factories;

use App\Models\Menu;
use App\Models\Merchant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Menu>
 */
class MenuFactory extends Factory
{
    protected $model = Menu::class;

    public function definition(): array
    {
        return [
            'merchant_id' => Merchant::factory(),
            'name' => fake()->words(3, true),
            'description' => fake()->sentence(),
            'image_path' => null,
            'price' => fake()->numberBetween(10000, 75000),
            'category' => fake()->randomElement(Menu::CATEGORIES),
            'is_available' => true,
        ];
    }
}
