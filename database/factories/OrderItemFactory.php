<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use App\Models\{User,Category,Product,Client,Order,OrderItem};
class OrderItemFactory extends Factory {
 public function definition(): array {return ['order_id'=>Order::factory(),'product_id'=>Product::factory(),'quantity'=>1,'unit_price'=>10.00];}
}
