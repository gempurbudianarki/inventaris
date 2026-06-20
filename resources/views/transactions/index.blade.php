@extends('layouts.app')
@section('title', 'Riwayat Transaksi - Inventory')

@section('content')
<div class="page-header">
    <h4><i class="bi bi-arrow-left-right me-2"></i>Riwayat Transaksi Stok</h4>
    <div class="breadcrumb-nav text-muted">Catatan semua transaksi masuk & keluar</div>
</div>

{{-- STATS --}}
<div class="row g-3 mb-3">
    <div class="col-md-3 col-6">
        <div class="card stat-card h-100">
            <div class="card-body text-center">
                <small class="text-muted">Total Transaksi Masuk</small>
                <h4 class="mb-0 text-success">{{ number_format($stats['count_in']) }}</h4>
                <small class="text-success">Qty: {{ number_format($stats['total_in']) }}</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card stat-card h-100">
            <div class="card-body text-center">
                <small class="text-muted">Total Transaksi Keluar</small>
                <h4 class="mb-0 text-danger">{{ number_format($stats['count_out']) }}</h4>
                <small class="text-danger">Qty: {{ number_format($stats['total_out']) }}</small>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center h-100">
                    <div class="w-100">
                        <small class="text-muted">Perbandingan Stok</small>
                        @php
                            $totalFlow = $stats['total_in'] + $stats['total_out'];
                            $inPct = $totalFlow > 0 ? round(($stats['total_in'] / $totalFlow) * 100) : 0;
                        @endphp
                        <div class="progress mt-2" style="height:20px;border-radius:10px;">
                            <div class="progress-bar bg-success" style="width:{{ $inPct }}%">{{ $inPct }}% Masuk</div>
                            <div class="progress-bar bg-danger" style="width:{{ 100 - $inPct }}%">{{ 100 - $inPct }}% Keluar</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- FILTERS --}}
<div class="card table-card mb-3">
    <div class="card-body pb-0">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-2">
                <select name="type" class="form-select">
                    <option value="">Semua Tipe</option>
                    <option value="in" {{ request('type') === 'in' ? 'selected' : '' }}>Stock In</option>
                    <option value="out" {{ request('type') === 'out' ? 'selected' : '' }}>Stock Out</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}" placeholder="Dari">
            </div>
            <div class="col-md-2">
                <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}" placeholder="Sampai">
            </div>
            <div class="col-md-4">
                <input type="text" name="item_id" class="form-control" placeholder="Filter by Item ID..." value="{{ request('item_id') }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-secondary w-100"><i class="bi bi-search"></i> Filter</button>
            </div>
        </form>
    </div>
</div>

{{-- TABLE --}}
<div class="card table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Ref Number</th>
                    <th>Barang</th>
                    <th>Tipe</th>
                    <th>Qty</th>
                    <th>Catatan</th>
                    <th>User</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $trx)
                <tr>
                    <td><code>{{ $trx->reference_number }}</code></td>
                    <td>
                        @if($trx->item)
                            <a href="{{ route('items.show', $trx->item) }}" class="text-decoration-none">{{ $trx->item->name }}</a>
                            <br><small class="text-muted">{{ $trx->item->sku }}</small>
                        @else
                            <span class="text-muted">Item dihapus</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-{{ $trx->type === 'in' ? 'success' : 'danger' }}">
                            {{ $trx->type === 'in' ? 'STOCK IN' : 'STOCK OUT' }}
                        </span>
                    </td>
                    <td><strong>{{ $trx->quantity }}</strong></td>
                    <td><small>{{ $trx->notes ?: '-' }}</small></td>
                    <td>{{ $trx->user?->name ?? '-' }}</td>
                    <td><small>{{ $trx->created_at->format('d M Y H:i') }}</small></td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">
                        <i class="bi bi-inbox fs-3"></i>
                        <p class="mt-2">Belum ada transaksi.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($transactions->hasPages())
    <div class="card-footer">{{ $transactions->links() }}</div>
    @endif
</div>
@endsection
