<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\OrderItem>
 */
class OrderItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = \App\Models\OrderItem::class;

    public function definition(): array
    {
        $menu = \App\Models\Menu::inRandomOrder()->first() ?? \App\Models\Menu::factory()->create();

        return [
            'order_id' => \App\Models\Order::inRandomOrder()->first()?->id ?? \App\Models\Order::factory(),
            'menu_id' => $menu->id,
            'status' => $this->faker->randomElement(['waiting', 'processing', 'done']),
            'quantity' => $this->faker->numberBetween(1, 3),
            'options' => json_encode([
                'variant' => $this->faker->randomElement(['Hot', 'Ice']),
            ]),
        ];
    }
}
