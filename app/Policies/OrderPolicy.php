<?php
namespace App\Policies;
use App\Models\{User,Order};
class OrderPolicy
{
 public function viewAny(User $user): bool{return $user->tokenCan('order:view') && ($user->hasRole('ADMIN') || $user->hasRole('USER'));}
 public function view(User $user,Order $order): bool{return $this->viewAny($user) && ($user->hasRole('ADMIN') || (int)$order->client->user_id === (int)$user->id);}
 public function create(User $user): bool{return $user->tokenCan('order:create') && ($user->hasRole('USER') || $user->hasRole('ADMIN'));}
 public function update(User $user,Order $order): bool{return $user->hasRole('ADMIN') && $user->tokenCan('order:write');}
}
