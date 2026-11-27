<?php
namespace App\Http\Controllers\Customer;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
class AccountOrderController extends Controller {
 public function index() {
  $orders=Auth::guard('customer')->user()->orders()->with('items')->latest()->paginate(10);
  return view('customer.orders.index',compact('orders'));
 }
 public function show(Order $order) {
  abort_unless((int)$order->customer_id === (int)Auth::guard('customer')->id(),404);
  $order->load(['items','customer']);
  return view('customer.orders.show',compact('order'));
 }
}
