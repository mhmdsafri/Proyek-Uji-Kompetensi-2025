@extends('admin.layouts.app')

@section('title', 'Kasir - Buat Pesanan')

@section('content')
<h1 class="h3 mb-3">Buat Pesanan</h1>

<form method="POST" action="{{ route('kasir.orders.store') }}" id="order-form">
  @csrf
  <div class="row g-3 mb-3">
    <div class="col-md-6">
      <label class="form-label">Nama Pelanggan (opsional)</label>
      <input type="text" name="customer_name" value="{{ old('customer_name') }}" class="form-control">
    </div>
    <div class="col-md-6">
      <label class="form-label">Nomor Meja (opsional)</label>
      <input type="text" name="table_number" value="{{ old('table_number') }}" class="form-control">
    </div>
  </div>

  <div class="mb-2 d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Item Pesanan</h5>
    <button type="button" class="btn btn-sm btn-outline-primary" id="add-row">Tambah Item</button>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered align-middle" id="items-table">
      <thead>
        <tr>
          <th style="width:45%">Menu</th>
          <th style="width:15%">Qty</th>
          <th>Catatan</th>
          <th style="width:10%"></th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>
            <select name="items[0][menu_id]" class="form-select" required>
              <option value="">Pilih menu</option>
              @foreach($menus as $m)
                <option value="{{ $m->id }}">{{ $m->name }} - Rp {{ number_format($m->price, 0, ',', '.') }}</option>
              @endforeach
            </select>
          </td>
          <td>
            <input type="number" name="items[0][quantity]" class="form-control" min="1" value="1" required>
          </td>
          <td>
            <input type="text" name="items[0][notes]" class="form-control" placeholder="Opsional">
          </td>
          <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger remove-row">Hapus</button></td>
        </tr>
      </tbody>
    </table>
  </div>

  <div class="d-flex gap-2 mt-3">
    <a href="{{ route('kasir.orders.index') }}" class="btn btn-outline-secondary">Batal</a>
    <button class="btn btn-primary">Simpan Pesanan</button>
  </div>
</form>

<script>
  (function(){
    const menus = @json($menus->map->only(['id','name','price'])->values());
    const tbody = document.querySelector('#items-table tbody');
    const addBtn = document.getElementById('add-row');
    let idx = 1;

    function buildRow(i){
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>
          <select name="items[${i}][menu_id]" class="form-select" required>
            <option value="">Pilih menu</option>
            ${menus.map(m=>`<option value="${m.id}">${m.name} - Rp ${new Intl.NumberFormat('id-ID').format(m.price)}</option>`).join('')}
          </select>
        </td>
        <td><input type="number" name="items[${i}][quantity]" class="form-control" min="1" value="1" required></td>
        <td><input type="text" name="items[${i}][notes]" class="form-control" placeholder="Opsional"></td>
        <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger remove-row">Hapus</button></td>
      `;
      return tr;
    }

    addBtn.addEventListener('click', ()=>{
      tbody.appendChild(buildRow(idx++));
    });

    tbody.addEventListener('click', (e)=>{
      if(e.target.classList.contains('remove-row')){
        const rows = tbody.querySelectorAll('tr');
        if(rows.length>1){ e.target.closest('tr').remove(); }
      }
    });

  })();
</script>
@endsection
