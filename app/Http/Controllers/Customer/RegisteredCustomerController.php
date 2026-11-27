<?php
namespace App\Http\Controllers\Customer;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Support\CustomerLoginRedirect;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
class RegisteredCustomerController extends Controller
{
    public function create()
    {
        if (Auth::guard('customer')->check()) return redirect()->route('customer.orders.index');
        return view('customer.auth.register');
    }
    public function store(Request $request)
    {
        if (Auth::guard('customer')->check()) return redirect()->route('customer.orders.index');
        $request->merge(['email' => mb_strtolower(trim((string) $request->input('email')))]);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('customers', 'email')],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s]{10,20}$/'],
            'address' => ['required', 'string', 'max:1500'],
            'password' => ['required', 'string', 'confirmed', Password::min(8), 'max:72'],
        ], [
            'email.unique' => 'Email sudah terdaftar. Silakan masuk menggunakan akun Anda.',
            'phone.regex' => 'Masukkan nomor WhatsApp yang valid.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);
        // Nomor HP belum diverifikasi: jangan mengklaim data pelanggan lama.
        $customer = new Customer;
        $customer->forceFill($data)->save();
        Auth::guard('customer')->login($customer);
        $request->session()->regenerate();
        return CustomerLoginRedirect::respond($request, $customer)->with('success', 'Akun berhasil dibuat. Selamat datang!');
    }
}
