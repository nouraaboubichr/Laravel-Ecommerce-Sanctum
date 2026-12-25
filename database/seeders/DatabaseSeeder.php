<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\{Hash,DB};
use App\Models\{User,Role,Client,Category,Product};
class DatabaseSeeder extends Seeder
{
 public function run(): void
 {
  $userRole=Role::firstOrCreate(['name'=>'USER']);
  $adminRole=Role::firstOrCreate(['name'=>'ADMIN']);
  foreach(['Informatique','Accessoires'] as $name) Category::firstOrCreate(['name'=>$name]);
  $computer=Category::where('name','Informatique')->first();
  $accessory=Category::where('name','Accessoires')->first();
  foreach([['Lenovo',8500,10,$computer->id],['HP',7200,8,$computer->id],['Dell',9500,5,$computer->id],['Ecran',1800,12,$accessory->id],['Clavier',150,25,$accessory->id],['Souris',120,30,$accessory->id],['SSD',650,9,$computer->id],['Casque',450,14,$accessory->id]] as [$name,$price,$stock,$category]){
   Product::firstOrCreate(['name'=>$name],['price'=>$price,'stock'=>$stock,'category_id'=>$category,'description'=>'Produit de démonstration']);
  }
  $password=env('ADMIN_PASSWORD');
  if(is_string($password) && strlen($password)>=12){
    DB::transaction(function() use($password,$adminRole){
     $admin=User::firstOrCreate(['email'=>env('ADMIN_EMAIL','admin@example.test')],['name'=>'Administrateur','password'=>Hash::make($password)]);
     if($admin->wasRecentlyCreated){$admin->roles()->syncWithoutDetaching([$adminRole->id]);Client::create(['user_id'=>$admin->id,'first_name'=>'Administrateur','last_name'=>'','email'=>$admin->email]);}
     elseif(!$admin->hasRole('ADMIN')) {throw new \RuntimeException('ADMIN_EMAIL existe déjà sans rôle ADMIN. Choisissez une autre adresse.');}
    });
  }
 }
}
