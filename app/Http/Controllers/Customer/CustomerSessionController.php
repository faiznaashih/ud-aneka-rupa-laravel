<?php
namespace App\Http\Controllers\Customer;
use App\Http\Controllers\Controller;
use App\Support\CustomerLoginRedirect;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
class CustomerSessionController extends Controller
{
    public function create(Request $request)
    {
        if (Auth::guard('customer')->check()) return redirect()->route('customer.orders.index');
        if ($request->query('lanjut') === 'checkout') $request->session()->put('customer.return_to', route('orders.create'));
        return view('customer.auth.login');
    }
    public function store(Request $request)
    {
        if (Auth::guard('customer')->check()) return redirect()->route('customer.orders.index');
        $request->merge(['email' => mb_strtolower(trim((string) $request->input('email')))]);
        $credentials = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);
        if (! Auth::guard('customer')->attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email' => 'Email atau password salah. Jika mendaftar dengan Google, gunakan Continue with Google.']);
        }
        $request->session()->regenerate();
        return CustomerLoginRedirect::respond($request, Auth::guard('customer')->user());
    }
    public function destroy(Request $request)
    {
        Auth::guard('customer')->logout();
        $request->session()->forget(['customer.return_to', 'url.intended', 'state']);
        $request->session()->regenerate(true);
        return redirect()->route('home')->with('success', 'Anda telah keluar dari akun.');
    }
}
