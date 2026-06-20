@extends('layouts.app')
@section('title', 'Supplier - Inventory')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h4><i class="bi bi-people me-2"></i>Data Supplier</h4>
        <div class="breadcrumb-nav text-muted">Kelola informasi pemasok barang</div>
    </div>
    <a href="{{ route('suppliers.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Supplier
    </a>
</div>

<div class="card table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nama Supplier</th>
                    <th>Kontak</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Jml Barang</th>
                    <th>Alamat</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($suppliers as $supplier)
                <tr>
                    <td>{{ $loop->iteration + ($suppliers->currentPage() - 1) * $suppliers->perPage() }}</td>
                    <td>
                        <strong>
                            <a href="{{ route('suppliers.show', $supplier) }}" class="text-decoration-none">{{ $supplier->name }}</a>
                        </strong>
                    </td>
                    <td>{{ $supplier->contact_person ?: '-' }}</td>
                    <td>{{ $supplier->email ?: '-' }}</td>
                    <td>{{ $supplier->phone ?: '-' }}</td>
                    <td>
                        <span class="badge bg-primary">{{ $supplier->items_count }}</span>
                    </td>
                    <td><small>{{ Str::limit($supplier->address, 35) ?: '-' }}</small></td>
                    <td class="text-end">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('suppliers.show', $supplier) }}" class="btn btn-outline-secondary" title="Detail"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                            <button type="button" class="btn btn-outline-danger" title="Hapus"
                                    onclick="if(confirm('Hapus supplier ini?')){document.getElementById('dels-{{ $supplier->id }}').submit();}">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                        <form id="dels-{{ $supplier->id }}" action="{{ route('suppliers.destroy', $supplier) }}" method="POST" class="d-none">
                            @csrf @method('DELETE')
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-4 text-muted">
                        <i class="bi bi-people fs-3"></i>
                        <p class="mt-2">Belum ada supplier. <a href="{{ route('suppliers.create') }}">Tambah supplier pertama</a></p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($suppliers->hasPages())
    <div class="card-footer">{{ $suppliers->links() }}</div>
    @endif
</div>
@endsection
