<?php
namespace App\Services;
use App\Models\Order;
use Dompdf\Dompdf;
use Dompdf\Options;
class InvoicePdf
{
    public function render(Order $order): string
    {
        $temp = storage_path('app/invoices');
        if (! is_dir($temp)) mkdir($temp, 0700, true);
        if (! is_dir($temp.'/fonts')) mkdir($temp.'/fonts', 0700, true);
        $options = new Options;
        $options->set('isRemoteEnabled', false);
        $options->set('isPhpEnabled', false);
        $options->set('isJavascriptEnabled', false);
        $options->set('chroot', resource_path('views/invoices'));
        $options->set('tempDir', $temp);
        $options->set('fontCache', $temp.'/fonts');
        $options->set('defaultFont', 'DejaVu Sans');
        $pdf = new Dompdf($options);
        $pdf->loadHtml(view('invoices.order', compact('order'))->render(), 'UTF-8');
        $pdf->setPaper('A4');
        $pdf->render();
        $pdf->getCanvas()->page_text(42, 809, 'UD Aneka Rupa | '.$order->order_code.' | Halaman {PAGE_NUM} / {PAGE_COUNT}', $pdf->getFontMetrics()->getFont('Helvetica'), 8, [0.45, 0.45, 0.45]);
        return $pdf->output();
    }
}
