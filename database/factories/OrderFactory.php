<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = \App\Models\Order::class;

    public function definition(): array
    {
        return [
            'customer_name' => $this->faker->name(),
            'total_price' => 0, // dihitung belakangan
            'note' => $this->faker->sentence(),
        ];
    }
}
