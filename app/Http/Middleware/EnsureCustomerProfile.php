<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class EnsureCustomerProfile
{
    public function handle(Request $request, Closure $next)
    {
        if (! Auth::guard('customer')->user()->profilLengkap()) {
            $request->session()->put('url.intended', route('orders.create'));
            return redirect()->route('customer.profil.lengkapi');
        }
        return $next($request);
    }
}
