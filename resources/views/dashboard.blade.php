@extends('layouts.app')
@section('title', 'Dashboard - Inventory & Warehouse Manager')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h4>Dashboard</h4>
        <div class="breadcrumb-nav text-muted">Ringkasan Inventaris & Gudang</div>
    </div>
    <a href="{{ route('items.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Barang
    </a>
</div>

{{-- LOW STOCK ALERTS --}}
@if($lowStockItems->isNotEmpty())
<div class="alert alert-warning alert-banner alert-dismissible fade show" role="alert">
    <div class="d-flex align-items-center">
        <i class="bi bi-exclamation-triangle-fill fs-5 me-3"></i>
        <div>
            <strong class="me-2">Peringatan Stok Rendah!</strong>
            <span>{{ $lowStockItems->count() }} barang berada di bawah ambang batas minimum.</span>
            @if($outOfStock->isNotEmpty())
                <span class="text-danger">({{ $outOfStock->count() }} barang habis)</span>
            @endif
        </div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if($expiringSoon->isNotEmpty())
<div class="alert alert-danger alert-banner alert-dismissible fade show" role="alert">
    <div class="d-flex align-items-center">
        <i class="bi bi-clock-fill fs-5 me-3"></i>
        <div>
            <strong class="me-2">Barang Kedaluwarsa / Hampir Kedaluwarsa!</strong>
            <span>{{ $expiringSoon->count() }} barang perishable memerlukan perhatian segera.</span>
        </div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- STATS ROW --}}
<div class="row g-3 mb-4">
    <div class="col-xl-2 col-md-4 col-6">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-muted">Total Barang</small>
                        <h3 class="mt-1 mb-0">{{ $totalItems }}</h3>
                    </div>
                    <span class="stat-icon bg-soft-primary"><i class="bi bi-box-seam"></i></span>
                </div>
                <small class="text-muted">SKU terdaftar</small>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-muted">Total Qty</small>
                        <h3 class="mt-1 mb-0">{{ number_format($totalQuantity) }}</h3>
                    </div>
                    <span class="stat-icon bg-soft-success"><i class="bi bi-layers"></i></span>
                </div>
                <small class="text-muted">Semua item</small>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-muted">Nilai Inventaris</small>
                        <h3 class="mt-1 mb-0">Rp{{ number_format($totalValue, 0, ',', '.') }}</h3>
                    </div>
                    <span class="stat-icon bg-soft-info"><i class="bi bi-cash-stack"></i></span>
                </div>
                <small class="text-muted">Qty x Harga</small>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-muted">Supplier</small>
                        <h3 class="mt-1 mb-0">{{ $totalSuppliers }}</h3>
                    </div>
                    <span class="stat-icon bg-soft-purple"><i class="bi bi-people"></i></span>
                </div>
                <small class="text-muted">Terdaftar</small>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-muted">Stok Masuk</small>
                        <h3 class="mt-1 mb-0">{{ number_format($thisMonthIn) }}</h3>
                    </div>
                    <span class="stat-icon bg-soft-success"><i class="bi bi-arrow-down-circle"></i></span>
                </div>
                <small class="text-muted">Bulan ini</small>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-muted">Stok Keluar</small>
                        <h3 class="mt-1 mb-0">{{ number_format($thisMonthOut) }}</h3>
                    </div>
                    <span class="stat-icon bg-soft-danger"><i class="bi bi-arrow-up-circle"></i></span>
                </div>
                <small class="text-muted">Bulan ini</small>
            </div>
        </div>
    </div>
</div>

{{-- TYPE DISTRIBUTION & LOW STOCK TABLE --}}
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card table-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-exclamation-diamond me-1"></i> Barang Stok Rendah</span>
                <a href="{{ route('items.index', ['status' => 'low']) }}" class="btn btn-sm btn-outline-warning">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                @if($lowStockItems->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>SKU</th>
                                <th>Nama Barang</th>
                                <th>Tipe</th>
                                <th>Stok</th>
                                <th>Min</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($lowStockItems->take(10) as $item)
                            <tr>
                                <td><code>{{ $item->sku }}</code></td>
                                <td>{{ $item->name }}</td>
                                <td>
                                    <span class="badge bg-{{ $item->type === 'perishable' ? 'info' : 'secondary' }}">
                                        {{ $item->type === 'perishable' ? 'Perishable' : 'Durable' }}
                                    </span>
                                </td>
                                <td><strong class="text-{{ $item->quantity <= 0 ? 'danger' : 'warning' }}">{{ $item->quantity }}</strong></td>
                                <td>{{ $item->min_stock_threshold }}</td>
                                <td>
                                    <span class="badge badge-status bg-{{ $item->getStockStatus() }}">
                                        {{ $item->getStockStatusLabel() }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('items.stock-in-form', $item) }}" class="btn btn-sm btn-success" title="Stock In">
                                        <i class="bi bi-plus-circle"></i>
                                    </a>
                                    <a href="{{ route('items.show', $item) }}" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-check-circle fs-3 text-success"></i>
                    <p class="mt-2">Semua stok aman di atas ambang minimum.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card table-card">
            <div class="card-header"><i class="bi bi-pie-chart me-1"></i> Distribusi Tipe Barang</div>
            <div class="card-body text-center">
                <div class="mb-3">
                    <div style="width:120px;height:120px;border-radius:50%;background:conic-gradient(#6366f1 0% {{ $perishableCount ? round(($perishableCount / max(1, $totalItems)) * 100) : 0 }}%, #8b5cf6 {{ $perishableCount ? round(($perishableCount / max(1, $totalItems)) * 100) : 0 }}% 100%);margin:0 auto;"></div>
                </div>
                <div class="d-flex justify-content-center gap-4">
                    <div>
                        <div class="d-flex align-items-center gap-1">
                            <span style="width:12px;height:12px;background:#6366f1;border-radius:3px;display:inline-block;"></span>
                            <small>Perishable</small>
                        </div>
                        <strong>{{ $perishableCount }}</strong>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-1">
                            <span style="width:12px;height:12px;background:#8b5cf6;border-radius:3px;display:inline-block;"></span>
                            <small>Durable</small>
                        </div>
                        <strong>{{ $durableCount }}</strong>
                    </div>
                </div>
            </div>
        </div>
        <div class="card table-card mt-3">
            <div class="card-header"><i class="bi bi-arrow-left-right me-1"></i> Transaksi Terbaru</div>
            <div class="card-body p-0">
                @if($recentTransactions->isNotEmpty())
                <div class="list-group list-group-flush">
                    @foreach($recentTransactions->take(8) as $trx)
                    <div class="list-group-item px-3 py-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="badge bg-{{ $trx->type === 'in' ? 'success' : 'danger' }} me-1">{{ $trx->type === 'in' ? 'IN' : 'OUT' }}</span>
                                <small>{{ Str::limit($trx->item->name ?? '-', 20) }}</small>
                            </div>
                            <small class="text-muted">{{ $trx->created_at->diffForHumans() }}</small>
                        </div>
                        <small class="text-muted">Qty: {{ $trx->quantity }} | {{ $trx->reference_number }}</small>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-3 text-muted">Belum ada transaksi.</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
