<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\{RegisterRequest,LoginRequest};
use App\Models\{User,Role,Client};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Hash};
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;
class AuthController extends Controller
{
 private function abilities(User $user): array
 {
  return $user->hasRole('ADMIN') ? ['*'] : ['order:create','order:view'];
 }
 public function register(RegisterRequest $request)
 {
  $data=$request->validated();
  $user=DB::transaction(function() use($data){
    $user=User::create(['name'=>$data['name'],'email'=>$data['email'],'password'=>Hash::make($data['password'])]);
    $user->roles()->attach(Role::firstOrCreate(['name'=>'USER'])->id);
    Client::create(['user_id'=>$user->id,'first_name'=>$data['name'],'last_name'=>'','email'=>$data['email']]);
    return $user;
  });
  return response()->json(['access_token'=>$user->createToken('api-token',$this->abilities($user))->plainTextToken,'token_type'=>'Bearer'],201);
 }
 public function login(LoginRequest $request)
 {
  $data=$request->validated();
  $user=User::where('email',$data['email'])->first();
  if(!$user || !Hash::check($data['password'],$user->password)) return response()->json(['message'=>'Invalid credentials'],401);
  return response()->json(['access_token'=>$user->createToken($data['device_name'],$this->abilities($user))->plainTextToken,'token_type'=>'Bearer']);
 }
 public function me(Request $request){return response()->json($request->user()->load('roles'));}
 public function logout(Request $request)
 {
  $token=$request->user()->currentAccessToken();
  if($token instanceof PersonalAccessToken) {$token->delete();}
  else { \Illuminate\Support\Facades\Auth::guard('web')->logout(); if($request->hasSession()) {$request->session()->invalidate();$request->session()->regenerateToken();} }
  return response()->json(['message'=>'Logged out']);
 }
}
