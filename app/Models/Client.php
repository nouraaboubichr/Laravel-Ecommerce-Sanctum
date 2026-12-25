<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Client extends Model {
 use HasFactory;
 protected $fillable=['user_id','first_name','last_name','email','phone','address'];
 public function user(){return $this->belongsTo(User::class);} public function orders(){return $this->hasMany(Order::class);}
}
