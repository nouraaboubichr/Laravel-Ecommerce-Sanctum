<?php
namespace App\Providers;
use App\Models\{User,Product,Order,Category,Client};
use App\Policies\{ProductPolicy,OrderPolicy};
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [Product::class => ProductPolicy::class, Order::class => OrderPolicy::class];
    public function boot(): void
    {
        $this->registerPolicies();
        Gate::define('admin-only', fn (User $user) => $user->hasRole('ADMIN'));
        Gate::define('view-client', fn (User $user, Client $client) => $user->hasRole('ADMIN') || $client->user_id === $user->id);
    }
}
