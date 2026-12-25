<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use App\Models\{User,Category,Product,Client,Order,OrderItem};
class ProductFactory extends Factory {
 public function definition(): array {return ['category_id'=>Category::factory(),'name'=>fake()->word(),'price'=>fake()->randomFloat(2,5,200),'stock'=>fake()->numberBetween(1,100),'description'=>fake()->sentence()];}
}
