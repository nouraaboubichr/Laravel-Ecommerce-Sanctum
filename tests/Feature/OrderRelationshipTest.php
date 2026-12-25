<?php
namespace Tests\Feature;
use App\Models\{Client,Order,OrderItem,Product};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class OrderRelationshipTest extends TestCase
{
 use RefreshDatabase;
 public function test_order_has_items_and_client(): void
 {
  $product=Product::factory()->create(['price'=>10]);
  $order=Order::factory()->create(['total_amount'=>60]);
  OrderItem::factory()->count(3)->create(['order_id'=>$order->id,'product_id'=>$product->id,'unit_price'=>10,'quantity'=>2]);
  $this->assertInstanceOf(Client::class,$order->client);
  $this->assertCount(3,$order->items);
  $this->assertEquals($order->total_amount,$order->items->sum(fn($item)=>$item->unit_price*$item->quantity));
 }
}
