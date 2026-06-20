@extends('layouts.app')
@section('title', ($mode === 'in' ? 'Stock In' : 'Stock Out') . ' - ' . $item->name)

@section('content')
@php $isIn = $mode === 'in'; @endphp

<div class="page-header">
    <h4>
        <i class="bi bi-{{ $isIn ? 'plus-circle' : 'dash-circle' }} text-{{ $isIn ? 'success' : 'danger' }} me-2"></i>
        {{ $isIn ? 'Stock In (Barang Masuk)' : 'Stock Out (Barang Keluar)' }}
    </h4>
    <div class="breadcrumb-nav text-muted">
        <a href="{{ route('items.index') }}" class="text-decoration-none">Data Barang</a> /
        <a href="{{ route('items.show', $item) }}" class="text-decoration-none">{{ $item->sku }}</a> /
        {{ $isIn ? 'Stock In' : 'Stock Out' }}
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card table-card">
            <div class="card-header"><i class="bi bi-box me-1"></i> {{ $item->name }} <code class="ms-2">{{ $item->sku }}</code></div>
            <div class="card-body">
                {{-- Current stock info --}}
                <div class="d-flex justify-content-between align-items-center mb-3 p-3 bg-light rounded-3">
                    <span>Stok Saat Ini</span>
                    <h4 class="mb-0 text-{{ $item->quantity <= 0 ? 'danger' : 'success' }}">{{ $item->quantity }} {{ $item->unit }}</h4>
                </div>

                @if(!$isIn && $item->type === 'perishable')
                <div class="alert alert-{{ $item->getConditionStatus() === 'danger' ? 'danger' : 'info' }} mb-3">
                    <i class="bi bi-info-circle me-1"></i> {{ $item->getConditionLabel() }}
                </div>
                @endif

                <form action="{{ route($isIn ? 'items.stock-in' : 'items.stock-out', $item) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Jumlah ({{ $item->unit }}) <span class="text-danger">*</span></label>
                        <input type="number" name="quantity" class="form-control form-control-lg @error('quantity') is-invalid @enderror"
                               value="{{ old('quantity') }}" min="1"
                               @if(!$isIn) max="{{ $item->quantity }}" @endif
                               placeholder="Masukkan jumlah..." required autofocus>
                        @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        @if(!$isIn)
                        <small class="text-muted">Maksimal: {{ $item->quantity }} {{ $item->unit }}</small>
                        @endif
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Opsional...">{{ old('notes') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-{{ $isIn ? 'success' : 'warning' }} btn-lg w-100">
                        <i class="bi bi-{{ $isIn ? 'plus-circle' : 'dash-circle' }} me-1"></i>
                        {{ $isIn ? 'Konfirmasi Stock In' : 'Konfirmasi Stock Out' }}
                    </button>
                    <a href="{{ route('items.show', $item) }}" class="btn btn-outline-secondary w-100 mt-2">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
