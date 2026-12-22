<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MenuOption>
 */
class MenuOptionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = \App\Models\MenuOption::class;

    public function definition(): array
    {
        return [
            'menu_id' => \App\Models\Menu::inRandomOrder()->first()?->id ?? \App\Models\Menu::factory(),
            'name' => $this->faker->randomElement(['Hot', 'Ice']),
            'extra_price' => $this->faker->numberBetween(0, 5000),
        ];
    }
}
