@extends('admin.layouts.app')

@section('title', 'Kasir - QRIS Pembayaran (Demo)')

@section('content')
<h1 class="h3 mb-3">QRIS Pembayaran (Demo) - {{ $order->order_number }}</h1>

<div class="card mb-3">
  <div class="card-body">
    <div class="row">
      <div class="col-md-4"><strong>Pelanggan:</strong> {{ $order->customer_name ?? '-' }}</div>
      <div class="col-md-4"><strong>Meja:</strong> {{ $order->table_number ?? '-' }}</div>
      <div class="col-md-4"><strong>Status:</strong> <span class="badge text-bg-{{ $order->status==='paid'?'dark':($order->status==='done'?'success':'primary') }}">{{ ucfirst($order->status) }}</span></div>
    </div>
    <div class="row mt-2">
      <div class="col-md-4"><strong>Total:</strong> Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
      <div class="col-md-4"><strong>Sudah Dibayar:</strong> Rp {{ number_format($order->paid_amount, 0, ',', '.') }}</div>
      <div class="col-md-4"><strong>Sisa:</strong> Rp {{ number_format(max($order->total_amount - $order->paid_amount, 0), 0, ',', '.') }}</div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-6">
    <div class="card">
      <div class="card-body text-center">
        <h5 class="card-title mb-3">Silakan Scan QR Ini</h5>
        <div id="qris-box" class="d-flex justify-content-center">
          @if(!empty($qr_url))
            <img id="qrimg" src="{{ $qr_url }}" alt="QRIS" style="width: 180px; height: 180px; object-fit: contain;"/>
            <div id="qrcode" class="d-none"></div>
          @else
            <div id="qrcode"></div>
          @endif
        </div>
        <div class="small text-muted mt-2">Nominal: <strong>Rp {{ number_format($amount, 0, ',', '.') }}</strong></div>
        <div class="small text-muted">Order: <strong>{{ $order->order_number }}</strong></div>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Tindakan</h5>
        <p class="text-muted small mb-3">
          @if(!empty(config('services.midtrans.server_key')))
            QR ini dibuat melalui Midtrans (sandbox/production sesuai konfigurasi). Halaman ini akan otomatis selesai saat pembayaran berhasil (polling status).
          @else
            Ini adalah demo alur QRIS tanpa provider. Tekan "Tandai Lunas" setelah pelanggan membayar untuk mensimulasikan konfirmasi.
          @endif
        </p>
        <div class="text-muted small">Jika QR tidak muncul, pastikan koneksi internet tidak memblokir CDN atau gambar provider. Sistem akan mencoba fallback ke generator lokal.</div>
        <form method="POST" action="{{ route('kasir.payments.qris_confirm', $order) }}" class="d-flex gap-2">
          @csrf
          <input type="hidden" name="amount" value="{{ $amount }}">
          <a href="{{ route('kasir.payments.create', $order) }}" class="btn btn-outline-secondary">Batal</a>
          <button class="btn btn-success">Tandai Lunas</button>
        </form>
      </div>
    </div>
  </div>
</div>

{{-- QRCode.js via CDN (hanya untuk demo) --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
  (function(){
    // Render QR jika tidak ada qr_url (provider image), gunakan qr_string jika ada, jika tidak fallback ke qr_payload demo
    var qrString = @json($qr_string ?? null);
    var payload = @json($qr_payload ?? null);
    var el = document.getElementById('qrcode');
    if (el && !@json(!empty($qr_url))) {
      var text = qrString || payload || 'NO_QR_DATA';
      if (typeof QRCode === 'undefined') {
        el.innerHTML = '<div class="text-danger small">Gagal memuat library QRCode. Periksa koneksi internet.</div>';
      } else {
        new QRCode(el, {
          text: text,
          width: 180,
          height: 180,
          correctLevel: QRCode.CorrectLevel.M
        });
      }
    }

    // Jika menggunakan qr_url dan gambar gagal load, fallback ke generator lokal
    var qrImg = document.getElementById('qrimg');
    if (qrImg) {
      qrImg.onerror = function(){
        // sembunyikan img, tampilkan generator
        qrImg.classList.add('d-none');
        if (el) {
          el.classList.remove('d-none');
          var text = qrString || payload || 'NO_QR_DATA';
          if (typeof QRCode === 'undefined') {
            el.innerHTML = '<div class="text-danger small">Gagal memuat QR dari provider dan library QRCode tidak tersedia. Periksa koneksi.</div>';
          } else {
            new QRCode(el, {
              text: text,
              width: 180,
              height: 180,
              correctLevel: QRCode.CorrectLevel.M
            });
          }
        }
      };
    }

    // Polling status jika Midtrans dikonfigurasi (atau saat ada status gateway)
    var pollUrl = @json(route('kasir.payments.qris_status', $order));
    var receiptUrl = @json(route('kasir.payments.receipt', $order));

    var shouldPoll = @json(!empty(config('services.midtrans.server_key')));
    if (shouldPoll) {
      var iv = setInterval(function(){
        fetch(pollUrl, {headers: { 'Accept': 'application/json' }})
          .then(function(r){ return r.json(); })
          .then(function(j){
            if (j && (j.status === 'success' || j.order_status === 'paid')) {
              clearInterval(iv);
              window.location.href = receiptUrl;
            }
          })
          .catch(function(){ /* ignore */ });
      }, 4000);
    }
  })();
</script>
@endsection
