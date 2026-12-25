<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use App\Models\{User,Category,Product,Client,Order,OrderItem};
class CategoryFactory extends Factory {
 public function definition(): array {return ['name'=>fake()->unique()->word(),'description'=>fake()->sentence()];}
}
