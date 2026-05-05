@extends('layouts.user')
@section('content')
<div class="card border-0 shadow-sm col-md-6 mx-auto">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-3">Bagaimana pengalaman Anda?</h5>
        <form action="{{ route('user.testimoni.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label small fw-bold">Rating Bintang</label>
                <select name="rating" class="form-select">
                    <option value="5">⭐⭐⭐⭐⭐ (Sangat Puas)</option>
                    <option value="4">⭐⭐⭐⭐ (Puas)</option>
                    <option value="3">⭐⭐⭐ (Cukup)</option>
                    <option value="2">⭐⭐ (Kurang)</option>
                    <option value="1">⭐ (Buruk)</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold">Review Anda</label>
                <textarea name="review" class="form-control" rows="4" placeholder="Tuliskan kesan pesan Anda..."></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100">Kirim Testimoni</button>
        </form>
    </div>
</div>
@endsection
