@extends('layouts.app')
@section('title', 'Detail Supplier: ' . $supplier->name)

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h4><i class="bi bi-people me-2"></i>Detail Supplier</h4>
        <div class="breadcrumb-nav text-muted">
            <a href="{{ route('suppliers.index') }}" class="text-decoration-none">Supplier</a> / {{ $supplier->name }}
        </div>
    </div>
    <div>
        <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card table-card">
            <div class="card-header"><i class="bi bi-building me-1"></i> Informasi Supplier</div>
            <div class="card-body">
                <table class="table table-sm mb-0">
                    <tr><td width="130" class="text-muted">Nama</td><td><strong>{{ $supplier->name }}</strong></td></tr>
                    <tr><td class="text-muted">Kontak Person</td><td>{{ $supplier->contact_person ?: '-' }}</td></tr>
                    <tr><td class="text-muted">Email</td><td>{{ $supplier->email ?: '-' }}</td></tr>
                    <tr><td class="text-muted">Telepon</td><td>{{ $supplier->phone ?: '-' }}</td></tr>
                    <tr><td class="text-muted">Alamat</td><td>{{ $supplier->address ?: '-' }}</td></tr>
                    <tr><td class="text-muted">Jumlah Barang</td><td><span class="badge bg-primary">{{ $supplier->items->count() }}</span></td></tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card table-card">
            <div class="card-header"><i class="bi bi-box me-1"></i> Daftar Barang dari Supplier</div>
            @if($supplier->items->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>SKU</th>
                            <th>Nama</th>
                            <th>Tipe</th>
                            <th>Stok</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($supplier->items as $item)
                        <tr>
                            <td><code>{{ $item->sku }}</code></td>
                            <td><a href="{{ route('items.show', $item) }}" class="text-decoration-none">{{ $item->name }}</a></td>
                            <td><span class="badge bg-{{ $item->type === 'perishable' ? 'info' : 'secondary' }}">{{ $item->type === 'perishable' ? 'Perishable' : 'Durable' }}</span></td>
                            <td>{{ $item->quantity }}</td>
                            <td><span class="badge badge-status bg-{{ $item->getStockStatus() }}">{{ $item->getStockStatusLabel() }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="card-body text-center text-muted">Supplier ini belum memiliki barang.</div>
            @endif
        </div>
    </div>
</div>
@endsection
