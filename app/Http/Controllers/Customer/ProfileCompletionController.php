<?php
namespace App\Http\Controllers\Customer;
use App\Http\Controllers\Controller;
use App\Support\CustomerLoginRedirect;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class ProfileCompletionController extends Controller
{
    public function edit()
    {
        $customer = Auth::guard('customer')->user();
        if ($customer->profilLengkap()) return redirect()->intended(route('customer.orders.index'));
        return view('customer.auth.lengkapi-profil', compact('customer'));
    }
    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s]{10,20}$/'],
            'address' => ['required', 'string', 'max:1500'],
        ], ['phone.regex' => 'Masukkan nomor WhatsApp yang valid.']);
        $customer = Auth::guard('customer')->user();
        $customer->fill($data)->save();
        return CustomerLoginRedirect::respond($request, $customer)->with('success', 'Data pengiriman berhasil disimpan.');
    }
}
