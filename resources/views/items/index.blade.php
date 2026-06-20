@extends('layouts.app')
@section('title', 'Data Barang - Inventory')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h4><i class="bi bi-box me-2"></i>Data Barang</h4>
        <div class="breadcrumb-nav text-muted">Kelola inventaris barang</div>
    </div>
    <a href="{{ route('items.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Barang
    </a>
</div>

<div class="card table-card">
    <div class="card-body pb-0">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Cari nama / SKU..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="type" class="form-select">
                    <option value="">Semua Tipe</option>
                    <option value="perishable" {{ request('type') === 'perishable' ? 'selected' : '' }}>Perishable</option>
                    <option value="durable" {{ request('type') === 'durable' ? 'selected' : '' }}>Durable</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="low" {{ request('status') === 'low' ? 'selected' : '' }}>Stok Rendah</option>
                    <option value="out" {{ request('status') === 'out' ? 'selected' : '' }}>Habis</option>
                    <option value="ok" {{ request('status') === 'ok' ? 'selected' : '' }}>Tersedia</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-search"></i> Filter
                </button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('items.index') }}" class="btn btn-outline-danger w-100">Reset</a>
            </div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>SKU</th>
                    <th>Nama Barang</th>
                    <th>Tipe</th>
                    <th>Supplier</th>
                    <th>Stok</th>
                    <th>Min</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                <tr>
                    <td><code>{{ $item->sku }}</code></td>
                    <td>
                        <a href="{{ route('items.show', $item) }}" class="text-decoration-none fw-semibold">{{ $item->name }}</a>
                    </td>
                    <td>
                        <span class="badge bg-{{ $item->type === 'perishable' ? 'info' : 'secondary' }}">
                            {{ $item->type === 'perishable' ? 'Perishable' : 'Durable' }}
                        </span>
                    </td>
                    <td>{{ $item->supplier?->name ?? '-' }}</td>
                    <td>
                        <strong class="text-{{ $item->quantity <= 0 ? 'danger' : ($item->isLowStock() ? 'warning' : 'success') }}">
                            {{ $item->quantity }}
                        </strong>
                    </td>
                    <td>{{ $item->min_stock_threshold }}</td>
                    <td>Rp{{ number_format($item->unit_price, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge badge-status bg-{{ $item->getStockStatus() }}">
                            {{ $item->getStockStatusLabel() }}
                        </span>
                    </td>
                    <td class="text-end">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('items.stock-in-form', $item) }}" class="btn btn-success" title="Stock In">
                                <i class="bi bi-plus-circle"></i>
                            </a>
                            <a href="{{ route('items.stock-out-form', $item) }}" class="btn btn-warning" title="Stock Out" {{ $item->quantity <= 0 ? 'disabled' : '' }}>
                                <i class="bi bi-dash-circle"></i>
                            </a>
                            <a href="{{ route('items.show', $item) }}" class="btn btn-outline-secondary" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('items.edit', $item) }}" class="btn btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button type="button" class="btn btn-outline-danger" title="Hapus"
                                    onclick="if(confirm('Hapus barang ini?')){document.getElementById('del-{{ $item->id }}').submit();}">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                        <form id="del-{{ $item->id }}" action="{{ route('items.destroy', $item) }}" method="POST" class="d-none">
                            @csrf @method('DELETE')
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-4 text-muted">
                        <i class="bi bi-inbox fs-3"></i>
                        <p class="mt-2">Belum ada barang. <a href="{{ route('items.create') }}">Tambah barang pertama</a></p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($items->hasPages())
    <div class="card-footer">
        {{ $items->links() }}
    </div>
    @endif
</div>
@endsection
