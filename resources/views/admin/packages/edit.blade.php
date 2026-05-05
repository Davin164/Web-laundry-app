@extends('layouts.admin')
@section('title', 'Edit Paket')
@section('page-title', 'Edit Paket')

@section('content')
<div class="row justify-content-center">
<div class="col-md-7">
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        @if($errors->any())
            <div class="alert alert-danger py-2 small">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.packages.update', $package) }}">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold small">Nama Paket</label>
                <input type="text" name="name" class="form-control"
                       value="{{ old('name', $package->name) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Deskripsi</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description', $package->description) }}</textarea>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Tipe Paket</label>
                    <select name="type" class="form-select" required>
                        <option value="kiloan" {{ old('type',$package->type)=='kiloan'?'selected':'' }}>Per Kilogram</option>
                        <option value="satuan" {{ old('type',$package->type)=='satuan'?'selected':'' }}>Per Satuan (Pcs)</option>
                        <option value="express" {{ old('type',$package->type)=='express'?'selected':'' }}>Express</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Harga (Rp)</label>
                    <input type="number" name="price" class="form-control"
                           value="{{ old('price', $package->price) }}" min="0" required>
                </div>
            </div>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Estimasi Selesai (hari)</label>
                    <input type="number" name="estimated_days" class="form-control"
                           value="{{ old('estimated_days', $package->estimated_days) }}" min="1" required>
                </div>
                <div class="col-md-6 d-flex align-items-end pb-1">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active"
                               id="is_active" value="1"
                               {{ old('is_active', $package->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold small" for="is_active">
                            Aktifkan Paket
                        </label>
                    </div>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">Update</button>
                <a href="{{ route('admin.packages.index') }}"
                   class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection
