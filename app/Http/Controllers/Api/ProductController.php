<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\{StoreProductRequest,UpdateProductRequest};
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
class ProductController extends Controller
{
 public function index(Request $request)
 {
  $data=$request->validate(['q'=>'sometimes|nullable|string|max:255','sort'=>'sometimes|in:id,name,price,stock,created_at','direction'=>'sometimes|in:asc,desc','per_page'=>'sometimes|integer|min:1|max:100','page'=>'sometimes|integer|min:1','price_min'=>'sometimes|numeric|min:0','price_max'=>'sometimes|numeric|min:0']);
  $q=Product::with('category')->search($data['q']??null);
  if(isset($data['price_min'])) $q->where('price','>=',$data['price_min']);
  if(isset($data['price_max'])) $q->where('price','<=',$data['price_max']);
  return ProductResource::collection($q->orderBy($data['sort']??'name',$data['direction']??'asc')->orderBy('id')->paginate($data['per_page']??15)->withQueryString());
 }
 public function store(StoreProductRequest $request){return (new ProductResource(Product::create($request->validated())->load('category')))->response()->setStatusCode(201);}
 public function show(Product $product){return new ProductResource($product->load('category'));}
 public function update(UpdateProductRequest $request,Product $product){$product->update($request->validated());return new ProductResource($product->fresh()->load('category'));}
 public function destroy(Product $product){
  if(\App\Models\OrderItem::where('product_id',$product->id)->exists()) return response()->json(['message'=>'Produit lié à une commande'],409);
  $product->delete();return response()->noContent();
 }
}
