<?php
namespace Tests\Feature;
use App\Models\{User,Role,Client,Product,Order,Category};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;
class SanctumApiTest extends TestCase
{
 use RefreshDatabase;
 private function account(string $role): User
 {
  $user=User::factory()->create();
  $user->roles()->attach(Role::firstOrCreate(['name'=>$role]));
  Client::factory()->create(['user_id'=>$user->id,'email'=>$user->email]);
  return $user;
 }
 public function test_registration_login_and_role(): void
 {
  $payload=['name'=>'Test User','email'=>'test@example.test','password'=>'Password123!','password_confirmation'=>'Password123!'];
  $this->postJson('/api/auth/register',$payload)->assertCreated()->assertJsonStructure(['access_token','token_type']);
  $this->assertTrue(User::where('email',$payload['email'])->first()->hasRole('USER'));
  $this->postJson('/api/auth/login',['email'=>$payload['email'],'password'=>'bad','device_name'=>'Postman'])->assertUnauthorized();
  $this->postJson('/api/auth/login',['email'=>$payload['email'],'password'=>$payload['password'],'device_name'=>'Postman'])->assertOk()->assertJsonStructure(['access_token']);
 }
 public function test_profile_and_logout_revokes_token(): void
 {
  $user=$this->account('USER');
  $token=$user->createToken('test',['order:view'])->plainTextToken;
  $this->withToken($token)->getJson('/api/auth/me')->assertOk()->assertJsonPath('id',$user->id);
  $this->app['auth']->forgetGuards();
  $this->withToken($token)->postJson('/api/auth/logout')->assertOk();
  $this->assertDatabaseCount('personal_access_tokens',0);
  $this->app['auth']->forgetGuards();
  $this->withToken($token)->getJson('/api/auth/me')->assertUnauthorized();
 }
 public function test_public_products_and_user_denied(): void
 {
  $this->getJson('/api/products')->assertOk();
  $this->postJson('/api/products',[])->assertUnauthorized();
  Sanctum::actingAs($this->account('USER'),['order:view']);
  $this->postJson('/api/products',[])->assertForbidden();
 }
 public function test_admin_product_crud(): void
 {
  Sanctum::actingAs($this->account('ADMIN'),['*']);
  $category=Category::factory()->create();
  $id=$this->postJson('/api/products',['name'=>'Clavier','price'=>49.90,'stock'=>10,'category_id'=>$category->id])->assertCreated()->json('data.id');
  $this->patchJson('/api/products/'.$id,['stock'=>5])->assertOk()->assertJsonPath('data.stock',5);
  $this->deleteJson('/api/products/'.$id)->assertNoContent();
 }
 public function test_order_total_and_ownership(): void
 {
  $user=$this->account('USER');$other=$this->account('USER');
  $product=Product::factory()->create(['price'=>49.90]);
  Sanctum::actingAs($user,['order:create','order:view']);
  $id=$this->postJson('/api/orders',['items'=>[['product_id'=>$product->id,'quantity'=>2]]])->assertCreated()->assertJsonPath('data.total_amount','99.80')->json('data.id');
  $this->getJson('/api/orders/'.$id)->assertOk();
  $this->postJson('/api/orders',['client_id'=>$other->client->id,'items'=>[['product_id'=>$product->id,'quantity'=>1]]])->assertForbidden();
  Sanctum::actingAs($other,['order:view']);
  $this->getJson('/api/orders/'.$id)->assertForbidden();
  $this->getJson('/api/orders')->assertOk()->assertJsonCount(0,'data');
  $this->postJson('/api/orders',['items'=>[['product_id'=>$product->id,'quantity'=>1]]])->assertForbidden();
 }
}
