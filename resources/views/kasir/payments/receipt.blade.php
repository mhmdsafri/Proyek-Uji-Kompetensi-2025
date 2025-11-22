<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Struk - {{ $order->order_number }}</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
  <style>
    /* Thermal receipt width fixed 80mm (seperti minimarket) */
    @page { size: 80mm auto; margin: 0; }
    body { font-family: Consolas, Menlo, Monaco, "Courier New", monospace; font-size: 12px; color:#111; }
    .receipt { width: 80mm; max-width: 80mm; margin: 0 auto; padding: 8px; border: 1px solid #ddd; border-radius: 6px; background:#fff; }
    .brand { display:flex; align-items:flex-start; justify-content:space-between; }
    .brand .title { font-family: 'Great Vibes', cursive; font-size: 20px; font-weight:700; }
    .brand small { display:block; font-weight: 400; color:#6b7280; }
    table { width: 100%; border-collapse: collapse; }
    th, td { padding: 6px 2px; vertical-align: top; border-bottom: 1px dashed #c8c8c8; }
    thead th { border-bottom: 1px solid #999; font-weight: 700; }
    tfoot th { border-top: 1px solid #999; border-bottom: none; }
    .text-right{ text-align:right; }
    .text-center{ text-align:center; }
    .muted{ color:#6b7280; }
    .meta{ line-height: 1.35; }
    .sep { margin: 6px 0; border-top:1px dashed #c8c8c8; }
    .toolbar{ display:flex; gap:8px; }
    @media print {
      html, body { width: 80mm; margin: 0 auto !important; }
      body { padding: 0 !important; background: #fff !important; }
      .no-print{ display:none !important; }
      .receipt{ width: 80mm; max-width: 80mm; margin: 0 auto; padding: 0; border:0; border-radius:0; }
      table { width: 100%; }
    }
  </style>
</head>
<body class="p-3">
  <div class="receipt">
    <div class="brand mb-1">
      <div class="title">{{ config('app.name', 'Kopi Kenangan') }}</div>
      <small>{{ \Illuminate\Support\Carbon::parse($order->created_at)->format('d M Y H:i') }}</small>
    </div>
    <div class="sep"></div>
    <div class="mb-2 meta">
      <div><strong>No Order:</strong> {{ $order->order_number }}</div>
      <div><strong>Pelanggan:</strong> {{ $order->customer_name ?? '-' }}</div>
      <div><strong>Meja:</strong> {{ $order->table_number ?? '-' }}</div>
      <div><strong>Status:</strong> {{ ucfirst($order->status) }}</div>
    </div>

    <table>
      <thead>
        <tr>
          <th>Item</th>
          <th class="text-right">Qty</th>
          <th class="text-right">Harga</th>
          <th class="text-right">Subtotal</th>
        </tr>
      </thead>
      <tbody>
        @foreach($order->items as $it)
          <tr>
            <td>
              {{ $it->menu?->name }}
              @if($it->notes)
                <div class="muted"><small>{{ $it->notes }}</small></div>
              @endif
            </td>
            <td class="text-right">{{ $it->quantity }}</td>
            <td class="text-right">Rp {{ number_format($it->price, 0, ',', '.') }}</td>
            <td class="text-right">Rp {{ number_format($it->subtotal, 0, ',', '.') }}</td>
          </tr>
        @endforeach
      </tbody>
      <tfoot>
        @php
          $total = (int) $order->total_amount;
          $paid  = (int) $order->paid_amount;
          $sisa = $total - $paid;
          $kembalian = $paid > $total ? $paid - $total : 0;
        @endphp
        <tr>
          <th colspan="3" class="text-right">Total</th>
          <th class="text-right">Rp {{ number_format($total, 0, ',', '.') }}</th>
        </tr>
        <tr>
          <th colspan="3" class="text-right">Dibayar</th>
          <th class="text-right">Rp {{ number_format($paid, 0, ',', '.') }}</th>
        </tr>
        @if($sisa > 0)
        <tr>
          <th colspan="3" class="text-right">Sisa</th>
          <th class="text-right">Rp {{ number_format($sisa, 0, ',', '.') }}</th>
        </tr>
        @elseif($kembalian > 0)
        <tr>
          <th colspan="3" class="text-right">Kembalian</th>
          <th class="text-right">Rp {{ number_format($kembalian, 0, ',', '.') }}</th>
        </tr>
        @endif
      </tfoot>
    </table>

    <div class="mt-2">Metode Pembayaran: <strong>{{ strtoupper($order->payment_method ?? '-') }}</strong></div>
    <div class="sep"></div>
    <div class="text-center" style="line-height:1.4">
      <div class="fw-bold">Terima Kasih</div>
      <div>Sudah berbelanja di {{ config('app.name', 'Kopi Kenangan') }}.</div>
      <div class="muted"><small>Semoga harimu menyenangkan. Simpan struk ini sebagai bukti pembayaran.</small></div>
    </div>

    <div class="toolbar mt-3 no-print">
      <a href="{{ route('kasir.orders.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
      <a href="{{ route('kasir.payments.receipt_pdf', $order) }}" class="btn btn-outline-dark btn-sm" target="_blank">Unduh PDF</a>
      <button class="btn btn-primary btn-sm" onclick="window.print()">Cetak</button>
    </div>
  </div>
</body>
</html>
