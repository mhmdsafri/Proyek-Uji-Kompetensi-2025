@extends('admin.layouts.app')

@section('title', 'Kasir - Pesanan')
@section('page_title', 'Pesanan (Kasir)')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3">Pesanan</h1>
  <div class="d-flex gap-2">
    <a href="{{ route('kasir.orders.index') }}" class="btn btn-outline-secondary">Semua</a>
    <a href="{{ route('kasir.orders.index', ['status' => 'ordered']) }}" class="btn btn-outline-primary @if($status==='ordered') active @endif">Ordered</a>
    <a href="{{ route('kasir.orders.index', ['status' => 'done']) }}" class="btn btn-outline-success @if($status==='done') active @endif">Done</a>
    <a href="{{ route('kasir.orders.index', ['status' => 'paid']) }}" class="btn btn-outline-dark @if($status==='paid') active @endif">Paid</a>
  </div>
</div>

<div class="table-wrap p-0">
<table class="table table-bordered align-middle mb-0">
  <thead>
    <tr>
      <th>#</th>
      <th>No Order</th>
      <th>Pelanggan</th>
      <th>Meja</th>
      <th>Status</th>
      <th>Total</th>
      <th>Dibayar</th>
      <th>Waktu</th>
      <th class="text-end">Aksi</th>
    </tr>
  </thead>
  <tbody>
    @forelse($orders as $order)
    <tr>
      <td>{{ $loop->iteration + ($orders->currentPage() - 1) * $orders->perPage() }}</td>
      <td>{{ $order->order_number }}</td>
      <td>{{ $order->customer_name ?? '-' }}</td>
      <td>{{ $order->table_number ?? '-' }}</td>
      <td>
        @if($order->status==='ordered')
          <span class="badge text-bg-primary">Ordered</span>
        @elseif($order->status==='done')
          <span class="badge text-bg-success">Done</span>
        @else
          <span class="badge text-bg-dark">Paid</span>
        @endif
      </td>
      <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
      <td>Rp {{ number_format($order->paid_amount, 0, ',', '.') }}</td>
      <td>{{ $order->created_at->format('d M Y H:i') }}</td>
      <td class="text-end">
        @if($order->status==='ordered')
          <form action="{{ route('kasir.orders.done', $order) }}" method="POST" class="d-inline">
            @csrf
            <button class="btn btn-sm btn-success">Tandai Done</button>
          </form>
          <a href="{{ route('kasir.payments.create', $order) }}" class="btn btn-sm btn-primary">Bayar</a>
        @elseif($order->status==='done')
          <a href="{{ route('kasir.payments.create', $order) }}" class="btn btn-sm btn-primary">Bayar</a>
        @else
          <a href="{{ route('kasir.payments.receipt', $order) }}" class="btn btn-sm btn-secondary" target="_blank">Struk</a>
        @endif
      </td>
    </tr>
    @empty
    <tr><td colspan="9" class="text-center">Belum ada pesanan.</td></tr>
    @endforelse
  </tbody>
</table>
</div>

<div class="d-flex justify-content-center mt-3">
  {{ $orders->links('public.partials.pagination') }}
  </div>
@endsection
