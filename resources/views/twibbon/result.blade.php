@extends('layouts.app')

@section('content')
<div class="container text-center py-5">
    <h2 class="section-title-custom mb-3" style="color: #ff69b4;">Yash! Your Twibbon is Ready!</h2>
    <p class="text-muted mb-4">Hasil fotomu sudah siap, silakan unduh dan bagikan.</p>

    <div class="result-display mb-4">
        <div class="card mx-auto shadow-lg border-0 rounded-4 overflow-hidden" style="max-width: 450px;">
            <img src="{{ $fileUrl }}" id="final-image" class="img-fluid">
        </div>
    </div>

    <div class="d-flex justify-content-center gap-3">
        <a href="{{ $fileUrl }}" download="Twibies_{{ $filename }}" class="btn btn-pastel-pink px-4 py-2">
            Download Foto
        </a>
        <a href="{{ route('twibbon.choose') }}" class="btn btn-outline-secondary px-4 py-2 rounded-pill">
            Buat Lagi
        </a>
    </div>
</div>
@endsection