@extends('layouts.app')
@section('title', 'Tambah Barang - Inventory')

@section('content')
<div class="page-header">
    <h4><i class="bi bi-box me-2"></i>Tambah Barang Baru</h4>
    <div class="breadcrumb-nav text-muted">
        <a href="{{ route('items.index') }}" class="text-decoration-none">Data Barang</a> / Tambah
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card table-card">
            <div class="card-header"><i class="bi bi-plus-circle me-1"></i> Form Barang Baru</div>
            <div class="card-body">
                <form action="{{ route('items.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tipe Barang <span class="text-danger">*</span></label>
                            <select name="type" class="form-select @error('type') is-invalid @enderror" id="typeSelect" required>
                                <option value="">Pilih Tipe</option>
                                <option value="perishable" {{ old('type') === 'perishable' ? 'selected' : '' }}>Perishable (Mudah Rusak)</option>
                                <option value="durable" {{ old('type') === 'durable' ? 'selected' : '' }}>Durable (Tahan Lama)</option>
                            </select>
                            @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Jumlah Awal <span class="text-danger">*</span></label>
                            <input type="number" name="quantity" class="form-control @error('quantity') is-invalid @enderror" value="{{ old('quantity', 0) }}" min="0" required>
                            @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Batas Minimum Stok <span class="text-danger">*</span></label>
                            <input type="number" name="min_stock_threshold" class="form-control @error('min_stock_threshold') is-invalid @enderror" value="{{ old('min_stock_threshold', 10) }}" min="0" required>
                            @error('min_stock_threshold')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Satuan <span class="text-danger">*</span></label>
                            <input type="text" name="unit" class="form-control @error('unit') is-invalid @enderror" value="{{ old('unit', 'pcs') }}" required>
                            @error('unit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Harga Satuan (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="unit_price" class="form-control @error('unit_price') is-invalid @enderror" value="{{ old('unit_price', 0) }}" min="0" step="0.01" required>
                            @error('unit_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Supplier</label>
                            <select name="supplier_id" class="form-select @error('supplier_id') is-invalid @enderror">
                                <option value="">-- Pilih Supplier --</option>
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>{{ $supplier->name }}</option>
                                @endforeach
                            </select>
                            @error('supplier_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6" id="expiryGroup">
                            <label class="form-label">Tanggal Kedaluwarsa</label>
                            <input type="date" name="expiry_date" class="form-control @error('expiry_date') is-invalid @enderror" value="{{ old('expiry_date') }}">
                            <small class="text-muted">Hanya untuk barang Perishable</small>
                            @error('expiry_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="2">{{ old('description') }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Simpan Barang
                            </button>
                            <a href="{{ route('items.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('typeSelect').addEventListener('change', function() {
        const expiryGroup = document.getElementById('expiryGroup');
        if (this.value === 'durable') {
            expiryGroup.style.display = 'none';
            expiryGroup.querySelector('input').value = '';
        } else {
            expiryGroup.style.display = '';
        }
    });
    // Trigger on load
    document.getElementById('typeSelect').dispatchEvent(new Event('change'));
</script>
@endpush
