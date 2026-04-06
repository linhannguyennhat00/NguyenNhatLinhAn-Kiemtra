<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Food>
 */
class FoodFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['Hoa quả', 'Thực phẩm hữu cơ', 'Thực phẩm khô', 'Sản phẩm nổi bật', 'Rau hữu cơ'];
        $price = $this->faker->numberBetween(10, 50) * 1000;
        return [
            'name' => $this->faker->words(3, true),
            'category' => $this->faker->randomElement($categories),
            'price' => $price,
            'old_price' => $price + $this->faker->numberBetween(2, 10) * 1000,
            'sodium' => $this->faker->numberBetween(5, 50) . 'mg Sodium',
            'fiber' => $this->faker->numberBetween(1, 10) . 'g Fiber',
            'vitamin_c' => $this->faker->numberBetween(10, 100) . 'mg Vitamin C',
            'description' => $this->faker->paragraph(),
            'image' => 'https://via.placeholder.com/400x400.png?text=Food',
        ];
    }
}
