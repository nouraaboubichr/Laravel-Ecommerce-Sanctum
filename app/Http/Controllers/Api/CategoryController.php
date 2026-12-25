<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\{Category,OrderItem};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class CategoryController extends Controller
{
 public function index(){return CategoryResource::collection(Category::orderBy('id')->paginate(15));}
 public function show(Category $category){return new CategoryResource($category->load('products'));}
 public function store(Request $request){return (new CategoryResource(Category::create($request->validate(['name'=>'required|string|max:255|unique:categories,name','description'=>'nullable|string']))))->response()->setStatusCode(201);}
 public function update(Request $request,Category $category){$category->update($request->validate(['name'=>['sometimes','required','string','max:255',Rule::unique('categories','name')->ignore($category->id)],'description'=>'sometimes|nullable|string']));return new CategoryResource($category);}
 public function destroy(Category $category){
  if(OrderItem::whereIn('product_id',$category->products()->select('id'))->exists()) return response()->json(['message'=>'Catégorie liée à une commande'],409);
  $category->delete();return response()->noContent();
 }
}
