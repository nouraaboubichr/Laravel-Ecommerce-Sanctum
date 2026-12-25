<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Resources\ClientResource;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class ClientController extends Controller
{
 public function index(){return ClientResource::collection(Client::orderBy('id')->paginate(15));}
 public function show(Client $client){return new ClientResource($client->load('orders'));}
 public function store(Request $request)
 {
  $data=$request->validate(['first_name'=>'required|string|max:255','last_name'=>'required|string|max:255','email'=>'required|email|max:255|unique:clients,email','phone'=>'nullable|string|max:50','address'=>'nullable|string']);
  return (new ClientResource(Client::create($data)))->response()->setStatusCode(201);
 }
 public function update(Request $request,Client $client)
 {
  $client->update($request->validate(['first_name'=>'sometimes|required|string|max:255','last_name'=>'sometimes|required|string|max:255','email'=>['sometimes','required','email','max:255',Rule::unique('clients','email')->ignore($client->id)],'phone'=>'sometimes|nullable|string|max:50','address'=>'sometimes|nullable|string']));
  return new ClientResource($client);
 }
 public function destroy(Client $client)
 {
  if($client->user_id || $client->orders()->exists()) return response()->json(['message'=>'Client associé à un compte ou à une commande'],409);
  $client->delete();return response()->noContent();
 }
}
