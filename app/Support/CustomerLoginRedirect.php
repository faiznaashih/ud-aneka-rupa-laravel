<?php
namespace App\Support;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
class CustomerLoginRedirect
{
    public static function respond(Request $request, Customer $customer): RedirectResponse
    {
        if ($request->session()->pull('customer.return_to') === route('orders.create')) {
            $request->session()->put('url.intended', route('orders.create'));
        }
        if (! $customer->profilLengkap()) {
            return redirect()->route('customer.profil.lengkapi');
        }
        return redirect()->intended(route('customer.orders.index'));
    }
}
