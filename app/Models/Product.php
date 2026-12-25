<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Product extends Model {
 use HasFactory;
 protected $fillable=['name','price','stock','description','category_id'];
 protected $casts=['price'=>'decimal:2','stock'=>'integer'];
public function category(){return $this->belongsTo(Category::class);}
public function scopeSearch($query,$term){return $query->when($term !== null && $term !== '',fn($q)=>$q->where(fn($sub)=>$sub->where('name','like','%'.$term.'%')->orWhere('description','like','%'.$term.'%')));}
}
