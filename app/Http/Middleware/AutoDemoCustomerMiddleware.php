<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AutoDemoCustomerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (
            ! Auth::check()
            && ! $request->session()->get('demo_logged_out')
            && ! $request->is('login', 'register', 'logout', 'demo-login/*', 'payment/notification', 'up')
        ) {
            $customer = User::where('email', 'user@gmail.com')->first()
                ?? User::where('role', 'user')->orderBy('id')->first();

            if ($customer) {
                Auth::login($customer);
            }
        }

        return $next($request);
    }
}
