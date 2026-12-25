<?php
namespace App\Providers;
class AppServiceProvider extends \Illuminate\Support\ServiceProvider
{
 public function register(): void { \Laravel\Sanctum\Sanctum::ignoreMigrations(); }
}
