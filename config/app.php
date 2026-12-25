<?php
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Facade;
return [
 'name'=>env('APP_NAME','Ecommerce'), 'env'=>env('APP_ENV','production'), 'debug'=>(bool)env('APP_DEBUG',false),
 'url'=>env('APP_URL','http://localhost'), 'timezone'=>'UTC','locale'=>'en','fallback_locale'=>'en','faker_locale'=>'en_US',
 'key'=>env('APP_KEY'),'cipher'=>'AES-256-CBC','maintenance'=>['driver'=>'file'],
 'providers'=>ServiceProvider::defaultProviders()->merge([
 App\Providers\AppServiceProvider::class, App\Providers\AuthServiceProvider::class, App\Providers\RouteServiceProvider::class,
 ])->toArray(),
 'aliases'=>Facade::defaultAliases()->toArray(),
];
