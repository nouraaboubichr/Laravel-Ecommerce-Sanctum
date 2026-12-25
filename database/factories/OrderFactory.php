<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use App\Models\{User,Category,Product,Client,Order,OrderItem};
class OrderFactory extends Factory {
 public function definition(): array {return ['client_id'=>Client::factory(),'total_amount'=>0,'status'=>'pending'];}
}
