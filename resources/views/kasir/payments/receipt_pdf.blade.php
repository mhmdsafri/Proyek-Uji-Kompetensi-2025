<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Struk - {{ $order->order_number }}</title>
  <style>
    @page { size: 80mm auto; margin: 6mm; }
    body { font-family: DejaVu Sans, DejaVu Sans Mono, Arial, sans-serif; font-size: 11px; color:#111; }
    .receipt { border:1px solid #000; padding:8px; border-radius:6px; }
    .text-right { text-align: right; }
    .text-center { text-align: center; }
    .muted { color:#555; }
    .brand { text-align:center; font-weight:700; }
    .brand small { display:block; font-weight:400; color:#555; }
    .sep { border-top:1px dashed #999; margin:6px 0; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border-bottom: 1px dashed #999; padding: 5px 2px; vertical-align: top; }
    thead th { border-bottom: 1px solid #000; }
    tfoot th { border-top: 1px solid #000; border-bottom: none; }
    h3 { margin: 0 0 6px 0; }
    p { margin: 0 0 6px 0; }
  </style>
</head>
<body>
  <div class="receipt">
  <div class="brand">
    <div>{{ config('app.name', 'Kopi Kenangan') }}</div>
    <small>Jl. ———— | 0812-xxxx-xxxx</small>
    <small>{{ \Illuminate\Support\Carbon::parse($generated_at)->format('d M Y H:i') }}</small>
  </div>
  <div class="sep"></div>
  <p>
    <strong>No Order:</strong> {{ $order->order_number }}<br>
    <strong>Pelanggan:</strong> {{ $order->customer_name ?? '-' }}<br>
    <strong>Meja:</strong> {{ $order->table_number ?? '-' }}<br>
    <strong>Status:</strong> {{ ucfirst($order->status) }}<br>
    <strong>Dibuat:</strong> {{ \Illuminate\Support\Carbon::parse($order->created_at)->format('d M Y H:i') }}<br>
    <strong>Dicetak:</strong> {{ \Illuminate\Support\Carbon::parse($generated_at)->format('d M Y H:i') }}
  </p>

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
              <div><small>{{ $it->notes }}</small></div>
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
        $due = max($total - $paid, 0);
        $change = max($paid - $total, 0);
      @endphp
      <tr>
        <th colspan="3" class="text-right">Total</th>
        <th class="text-right">Rp {{ number_format($total, 0, ',', '.') }}</th>
      </tr>
      <tr>
        <th colspan="3" class="text-right">Dibayar</th>
        <th class="text-right">Rp {{ number_format($paid, 0, ',', '.') }}</th>
      </tr>
      <tr>
        <th colspan="3" class="text-right">Kembalian</th>
        <th class="text-right">Rp {{ number_format($change, 0, ',', '.') }}</th>
      </tr>
    </tfoot>
  </table>

  <p>Metode Pembayaran: <strong>{{ strtoupper($order->payment_method ?? '-') }}</strong></p>
  <div class="sep"></div>
  <p class="text-center"><strong>TERIMA KASIH</strong><br>Telah berbelanja di {{ config('app.name', 'Kopi Kenangan') }}<br><span class="muted"><small>Simpan struk ini sebagai bukti pembayaran</small></span></p>
  </div>
</body>
</html>
