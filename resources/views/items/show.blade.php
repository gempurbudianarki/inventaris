@extends('layouts.app')
@section('title', 'Detail: ' . $item->name)

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h4><i class="bi bi-box me-2"></i>Detail Barang</h4>
        <div class="breadcrumb-nav text-muted">
            <a href="{{ route('items.index') }}" class="text-decoration-none">Data Barang</a> / {{ $item->sku }}
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('items.stock-in-form', $item) }}" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Stock In
        </a>
        <a href="{{ route('items.stock-out-form', $item) }}" class="btn btn-warning" {{ $item->quantity <= 0 ? 'disabled' : '' }}>
            <i class="bi bi-dash-circle"></i> Stock Out
        </a>
        <a href="{{ route('items.edit', $item) }}" class="btn btn-outline-primary">
            <i class="bi bi-pencil"></i> Edit
        </a>
    </div>
</div>

<div class="row g-3">
    {{-- ITEM INFO --}}
    <div class="col-lg-5">
        <div class="card table-card">
            <div class="card-header"><i class="bi bi-info-circle me-1"></i> Informasi Barang</div>
            <div class="card-body">
                <table class="table table-sm mb-0">
                    <tr><td width="150" class="text-muted">SKU</td><td><code class="fs-6">{{ $item->sku }}</code></td></tr>
                    <tr><td class="text-muted">Nama</td><td><strong>{{ $item->name }}</strong></td></tr>
                    <tr><td class="text-muted">Tipe</td><td><span class="badge bg-{{ $item->type === 'perishable' ? 'info' : 'secondary' }}">{{ $item->type === 'perishable' ? 'Perishable' : 'Durable' }}</span></td></tr>
                    <tr>
                        <td class="text-muted">Stok</td>
                        <td><strong class="fs-5 text-{{ $item->quantity <= 0 ? 'danger' : ($item->isLowStock() ? 'warning' : 'success') }}">{{ $item->quantity }}</strong> {{ $item->unit }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Status</td>
                        <td><span class="badge badge-status bg-{{ $item->getStockStatus() }}">{{ $item->getStockStatusLabel() }}</span></td>
                    </tr>
                    <tr><td class="text-muted">Batas Minimum</td><td>{{ $item->min_stock_threshold }} {{ $item->unit }}</td></tr>
                    <tr><td class="text-muted">Harga Satuan</td><td>Rp{{ number_format($item->unit_price, 0, ',', '.') }}</td></tr>
                    <tr><td class="text-muted">Nilai Total</td><td><strong>Rp{{ number_format($item->quantity * $item->unit_price, 0, ',', '.') }}</strong></td></tr>
                    <tr><td class="text-muted">Supplier</td><td>{{ $item->supplier?->name ?? '-' }}</td></tr>
                    @if($item->type === 'perishable')
                    <tr>
                        <td class="text-muted">Kedaluwarsa</td>
                        <td>
                            @if($item->expiry_date)
                                {{ $item->expiry_date->format('d M Y') }}
                                <span class="badge badge-status bg-{{ $item->getConditionStatus() }} ms-2">
                                    {{ $item->getConditionLabel() }}
                                </span>
                            @else
                                <span class="text-muted">Tidak diatur</span>
                            @endif
                        </td>
                    </tr>
                    @endif
                    <tr>
                        <td class="text-muted">Kondisi</td>
                        <td>
                            <span class="badge badge-status bg-{{ $item->getConditionStatus() }}">
                                {{ $item->getConditionLabel() }}
                            </span>
                        </td>
                    </tr>
                    @if($item->description)
                    <tr><td class="text-muted">Deskripsi</td><td>{{ $item->description }}</td></tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
    {{-- STOCK HISTORY --}}
    <div class="col-lg-7">
        <div class="card table-card">
            <div class="card-header"><i class="bi bi-clock-history me-1"></i> Riwayat Transaksi Stok</div>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Ref</th>
                            <th>Tipe</th>
                            <th>Qty</th>
                            <th>Catatan</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($item->stockTransactions as $trx)
                        <tr>
                            <td><code>{{ $trx->reference_number }}</code></td>
                            <td>
                                <span class="badge bg-{{ $trx->type === 'in' ? 'success' : 'danger' }}">
                                    {{ $trx->type === 'in' ? 'IN' : 'OUT' }}
                                </span>
                            </td>
                            <td><strong>{{ $trx->quantity }}</strong></td>
                            <td>{{ $trx->notes ?: '-' }}</td>
                            <td><small>{{ $trx->created_at->format('d M Y H:i') }}</small></td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center py-3 text-muted">Belum ada transaksi stok.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
