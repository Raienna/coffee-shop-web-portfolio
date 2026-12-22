<?php

namespace Database\Factories;
use App\Models\Tables;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tables>
 */
class TablesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Tables::class;

    public function definition(): array
    {
        return [
            'uuid' => (string) Str::uuid(),
            'name' => 'Meja ' . $this->faker->unique()->numberBetween(1, 20),
            'code' => 'TBL' . Str::upper(Str::random(6)), // buat QR
            'status' => $this->faker->randomElement(['available', 'occupied']),
        ];
    }
}
