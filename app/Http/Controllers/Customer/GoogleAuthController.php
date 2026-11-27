<?php
namespace App\Http\Controllers\Customer;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Support\CustomerLoginRedirect;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use Throwable;
class GoogleAuthController extends Controller {
 public function login(Request $request) {
  if (Auth::guard('customer')->check()) return redirect()->route('customer.orders.index');
  if ($request->query('lanjut') === 'checkout') $request->session()->put('customer.return_to', route('orders.create'));
  return view('customer.auth.login');
 }
 public function redirect() {
  if (!$this->ready()) return redirect()->route('customer.login')->with('error','Login Google sedang disiapkan. Silakan coba lagi nanti.');
  return Socialite::driver('google')->redirect();
 }
 public function callback(Request $request) {
  if (!$this->ready()) return redirect()->route('customer.login');
  try {
   // Socialite memeriksa state sesi sebelum menukar kode OAuth.
   $google=Socialite::driver('google')->user();
   $raw=$google->getRaw();
   $verified=filter_var($raw['email_verified'] ?? $raw['verified_email'] ?? false,FILTER_VALIDATE_BOOLEAN);
   if (!$google->getId() || !mb_strtolower(trim((string) $google->getEmail())) || !$verified) throw new \RuntimeException('Identitas Google belum diverifikasi.');
   $customer=DB::transaction(function () use ($google) {
    $customer=Customer::where('google_id',$google->getId())->first();
    if (!$customer) {
     // Email/nomor HP yang cocok tidak cukup untuk mengambil alih akun lain.
     if (Customer::where('email',mb_strtolower(trim((string) $google->getEmail())))->exists()) throw new \DomainException('Email sudah digunakan akun lain.');
     $customer=new Customer;
     $customer->forceFill(['name'=>mb_substr($google->getName() ?: 'Pelanggan',0,255),'email'=>mb_strtolower(trim((string) $google->getEmail())),'email_verified_at'=>now(),'google_id'=>$google->getId()])->save();
    }
    return $customer;
   });
  } catch (Throwable $e) {
   // Jangan mencatat pesan penyedia yang bisa mengandung kode/token OAuth.
   Log::warning('Login Google pelanggan gagal.',['type'=>get_class($e)]);
   return redirect()->route('customer.login')->with('error',$e instanceof \DomainException ? 'Email ini sudah terdaftar. Masuk menggunakan email dan password akun tersebut.' : 'Login Google belum berhasil. Silakan coba lagi.');
  }
  Auth::guard('customer')->login($customer);
  $request->session()->regenerate();
  return CustomerLoginRedirect::respond($request, $customer);
 }
 public function logout(Request $request) {
  Auth::guard('customer')->logout();
  $request->session()->forget(['customer.return_to','url.intended','state']);
  $request->session()->regenerate(true);
  return redirect()->route('home')->with('success','Anda sudah keluar dari akun pelanggan.');
 }
 private function ready(): bool { return filled(config('services.google.client_id')) && filled(config('services.google.client_secret')); }
}
