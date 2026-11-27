<?php
namespace App\Http\Controllers\Customer;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\InvoicePdf;
use Illuminate\Support\Facades\Auth;
class InvoiceController extends Controller
{
    public function download(Order $order, InvoicePdf $pdf)
    {
        abort_unless((int) $order->customer_id === (int) Auth::guard('customer')->id(), 404);
        $order->load(['items', 'customer']);
        $filename = 'Invoice-'.preg_replace('/[^A-Za-z0-9_-]/', '', $order->order_code).'.pdf';
        return response($pdf->render($order), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
