<!doctype html>
<html lang="id"><head><meta charset="UTF-8"><title>Invoice {{ $order->order_code }}</title>
<style>
@page { margin: 40px 42px 58px; }
body { font-family: "DejaVu Sans", sans-serif; font-size: 10px; line-height: 1.5; color: #292524; }
table { width: 100%; border-collapse: collapse; }
td, th { vertical-align: top; }
.brand { font-size: 23px; font-weight: bold; color: #EA580C; margin-bottom: 2px; }
.subtitle { font-size: 9px; color: #78716C; letter-spacing: 1px; }
.header { border-bottom: 3px solid #EA580C; padding-bottom: 18px; margin-bottom: 22px; }
.heading { font-size: 24px; font-weight: bold; text-align: right; }
.right { text-align: right; }
.label { color: #78716C; font-size: 9px; text-transform: uppercase; margin-bottom: 5px; }
.meta td { padding-bottom: 6px; }
.parties { margin-bottom: 24px; table-layout: fixed; }
.parties td { width: 50%; word-wrap: break-word; }
.name { font-size: 12px; font-weight: bold; margin-bottom: 5px; }
.items { table-layout: fixed; margin-bottom: 16px; }
.items thead { display: table-header-group; }
.items th { background: #FFF7ED; color: #9A3412; padding: 10px 7px; border-bottom: 1px solid #FDBA74; font-size: 9px; }
.items td { padding: 11px 7px; border-bottom: 1px solid #E7E5E4; word-wrap: break-word; }
.items tr { page-break-inside: avoid; }
.totals { page-break-inside: avoid; margin-top: 12px; }
.totals td { padding: 12px; background: #FFF7ED; border-bottom: 2px solid #EA580C; font-size: 13px; font-weight: bold; }
.notice { margin-top: 20px; padding: 12px 14px; background: #FAFAF9; border-left: 3px solid #EA580C; page-break-inside: avoid; }
.notes { margin-top: 18px; white-space: pre-line; word-wrap: break-word; }
.small { color: #78716C; font-size: 9px; }
.cancelled { color: #B91C1C; font-weight: bold; }
.paid { color: #15803D; font-weight: bold; }
</style></head><body>
<table class="header"><tr><td style="width:56%"><img src="{{ resource_path('views/invoices/logo.png') }}" style="width:62px;height:62px;margin-bottom:6px"><div class="brand">UD Aneka Rupa</div><div class="subtitle">PABRIK KERUPUK</div><p>Desa Tlasih, Tulangan, Sidoarjo<br>Jawa Timur<br>WhatsApp: +62 819-1320-7335</p></td><td class="right"><div class="heading">INVOICE</div><strong>INV-{{ $order->order_code }}</strong><p>Tanggal pesanan:<br>{{ $order->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</p></td></tr></table>
<table class="parties"><tr><td style="padding-right:24px"><div class="label">Ditagihkan / dikirim kepada</div><div class="name">{{ $order->recipient_name ?? $order->customer->name }}</div><div>{{ $order->recipient_phone ?? $order->customer->phone }}</div><div style="white-space:pre-line">{{ $order->shipping_address ?? $order->customer->address }}</div></td><td>
<table class="meta">
    <tr><td class="label">Nomor pesanan</td><td class="right">{{ $order->order_code }}</td></tr>
    <tr><td class="label">Metode pembayaran</td><td class="right">{{ $order->isTransfer() ? 'Transfer Bank' : 'COD' }}</td></tr>
    @if($order->isTransfer())
    <tr><td class="label">Status pembayaran</td><td class="right {{ $order->payment_status === 'lunas' ? 'paid' : '' }}">{{ $order->paymentStatusLabel() }}</td></tr>
    @endif
    <tr><td class="label">Status pesanan</td><td class="right {{ $order->status === 'dibatalkan' ? 'cancelled' : '' }}">{{ \App\Support\StatusBadge::map($order->status)['text'] }}</td></tr>
</table>
</td></tr></table>
<table class="items"><thead><tr><th style="width:6%">No.</th><th style="width:40%;text-align:left">Produk</th><th style="width:10%">Jumlah</th><th style="width:21%" class="right">Harga Satuan</th><th style="width:23%" class="right">Subtotal</th></tr></thead><tbody>
@foreach($order->items as $item)<tr><td>{{ $loop->iteration }}</td><td>{{ $item->product_name }}</td><td style="text-align:center">{{ $item->quantity }}</td><td class="right">Rp {{ number_format($item->price, 0, ',', '.') }}</td><td class="right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td></tr>@endforeach
</tbody></table>
<div style="page-break-inside:avoid"><table class="totals"><tr><td>Total Tagihan</td><td class="right">Rp {{ number_format($order->total, 0, ',', '.') }}</td></tr></table>
@if($order->notes)<div class="notes"><strong>Catatan pesanan</strong><br>{{ $order->notes }}</div>@endif
<div class="notice">
@if($order->status === 'dibatalkan')
    <strong class="cancelled">PESANAN DIBATALKAN</strong><br>Invoice ini tidak berlaku untuk penagihan.
@elseif($order->isTransfer() && $order->payment_status === 'lunas')
    <strong class="paid">Pembayaran via transfer bank telah diverifikasi.</strong><br>Diverifikasi pada {{ $order->paid_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB.
@elseif($order->isTransfer())
    <strong>Pembayaran melalui transfer bank.</strong><br>Pembayaran belum diverifikasi. Dokumen ini merupakan invoice/tagihan dan bukan tanda terima pembayaran.
@else
    <strong>Pembayaran saat barang diterima (COD).</strong><br>Dokumen ini merupakan invoice/tagihan dan bukan tanda terima pembayaran.
@endif
</div>
<p class="small">Terima kasih telah memesan produk UD Aneka Rupa.</p>
</div>
</body></html>