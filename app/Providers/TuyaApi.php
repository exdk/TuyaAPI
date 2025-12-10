<?php
namespace App\Providers;
  
use Illuminate\Support\ServiceProvider;
use Illuminate\Contracts\Support\DeferrableProvider;
use App\libs\tuya\TuyaApi as Tuya;

class TuyaApi extends ServiceProvider
{  
    public function register()
    {
        $this->app->singleton('App\libs\tuya\TuyaApi', function ($app) {
          return new Tuya(config('tuya.config'));
        });
    }

    public function boot()
    {
      //
    }
}
