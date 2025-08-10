<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;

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
        // Custom global unauthenticated handler for API
        App::singleton(
            \Illuminate\Contracts\Debug\ExceptionHandler::class,
            function ($app) {
                return new class($app) extends \Illuminate\Foundation\Exceptions\Handler {
                    public function unauthenticated($request, AuthenticationException $exception)
                    {
                        if ($request->expectsJson() || $request->is('api/*')) {
                            return response()->json(['error' => 'Unauthenticated.'], 401);
                        }
                        return redirect()->guest('login');
                    }
                };
            }
        );

        // Bagikan tautan navigasi ke komponen 'components.navigation'
        View::composer('components.navigation', function ($view) {
        $navLinks = [];
        if (Auth::check()) {
            $role = Auth::user()->role->name;
            $allLinks = [
                'admin' => [
                    ['label' => 'Dashboard', 'route' => 'admin.dashboard'],
                    ['label' => 'Users', 'route' => 'admin.users'],
                    ['label' => 'Siswa', 'route' => 'admin.siswa'],
                ],
                'bank' => [
                    ['label' => 'Dashboard', 'route' => 'bank.dashboard'],
                    ['label' => 'Top Up', 'route' => 'bank.topups'],
                    ['label' => 'Withdrawal', 'route' => 'bank.withdrawals'],
                ],
                'kantin' => [
                    ['label' => 'Dashboard', 'route' => 'kantin.dashboard'],
                    ['label' => 'Barang', 'route' => 'kantin.barang'],
                    ['label' => 'Transaksi', 'route' => 'kantin.transaksi'],
                ],
                'siswa' => [
                    ['label' => 'Dashboard', 'route' => 'siswa.dashboard'],
                    ['label' => 'Dompet', 'route' => 'siswa.wallet'],
                    ['label' => 'Transaksi', 'route' => 'siswa.transaksi'],
                ],
            ];
            $navLinks = $allLinks[$role] ?? [];
        }
        $view->with('navLinks', $navLinks);
    });
    }
}
