<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\{StoreOrderRequest,UpdateOrderRequest};
use App\Http\Resources\OrderResource;
use App\Models\{Order,Product,Client};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class OrderController extends Controller
{
 public function index(Request $request)
 {
  $this->authorize('viewAny',Order::class);
  $query=Order::with(['client','items.product']);
  if(!$request->user()->hasRole('ADMIN')) $query->whereHas('client',fn($q)=>$q->where('user_id',$request->user()->id));
  return OrderResource::collection($query->orderByDesc('id')->paginate(15));
 }
 public function store(StoreOrderRequest $request)
 {
  $this->authorize('create',Order::class);
  $data=$request->validated();$user=$request->user();
  $client=$user->client;
  if($user->hasRole('ADMIN') && isset($data['client_id'])) $client=Client::findOrFail($data['client_id']);
  elseif(isset($data['client_id']) && (int)$data['client_id']!==(int)($client?->id)) abort(403,'Accès refusé');
  if(!$client) throw ValidationException::withMessages(['client_id'=>'Profil client requis.']);
  $order=DB::transaction(function() use($data,$client){
    $order=Order::create(['client_id'=>$client->id,'total_amount'=>0,'status'=>'pending']);
    $total=0;
    foreach($data['items'] as $item) {
      $product=Product::findOrFail($item['product_id']);
      // Prix issu de la base, jamais du client HTTP. Calcul exact en centimes.
      $cents=(int)str_replace('.','',$product->price);
      $total += $cents * (int)$item['quantity'];
      if($total>9999999999) throw ValidationException::withMessages(['items'=>'Montant maximal dépassé.']);
      $order->items()->create(['product_id'=>$product->id,'quantity'=>$item['quantity'],'unit_price'=>$product->price]);
    }
    $order->update(['total_amount'=>sprintf('%d.%02d',intdiv($total,100),$total%100)]);
    return $order;
  });
  return response()->json(['message'=>'Order created successfully','data'=>new OrderResource($order->load(['client','items.product']))],201);
 }
 public function show(Order $order){$this->authorize('view',$order);return new OrderResource($order->load(['client','items.product']));}
 public function update(UpdateOrderRequest $request,Order $order){$this->authorize('update',$order);$order->update($request->validated());return new OrderResource($order->load(['client','items.product']));}
}
