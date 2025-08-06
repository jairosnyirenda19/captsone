<?php

namespace App\Providers;

use App\Models\PlotPayment;
use App\Models\Receipt;
use App\Observers\PlotPaymentObserver;
use App\Observers\ReceiptObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        PlotPayment::observe(PlotPaymentObserver::class);
        Receipt::observe(ReceiptObserver::class);

        \Laravel\Pulse\Facades\Pulse::users(function ($ids) {
            return \App\Models\User::findMany($ids)->map(function ($user) { 
                return [
                    'id'     => $user->id,
                    'name'   => "{$user->firstname} {$user->lastname}",
                    'extra'  => $user->email,
                    'email'  => $user->email,
                    'avatar' => (new \Laravolt\Avatar\Avatar())->create("{$user->firstname} {$user->lastname}")->toBase64(),
                ];
            });
        });
    }
}
