@extends('layouts.app')

@section('content')
<section id="choose-layout-page" class="page">
    <h2 class="section-title">Choose your layout</h2>
    <p class="section-subtitle">Select from our collection of twibbon layout</p>

    <div class="carousel-container">
        <button class="carousel-arrow left-arrow" id="left-arrow">&lt;</button>
        <div class="layout-list" id="layout-list">
            @foreach($frames as $frame)
                <div class="layout-item">
                    <a href="{{ route('twibbon.editor', $frame->id) }}">
                        <img src="{{ asset('storage/' . $frame->image_path) }}" alt="{{ $frame->name }}">
                    </a>
                </div>
            @endforeach
        </div>
        <button class="carousel-arrow right-arrow" id="right-arrow">&gt;</button>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Tambahkan logika scroll panah dari main.js Anda
    const layoutList = document.getElementById('layout-list');
    const scrollAmount = 250;
    document.getElementById('right-arrow').onclick = () => layoutList.scrollBy({ left: scrollAmount, behavior: 'smooth' });
    document.getElementById('left-arrow').onclick = () => layoutList.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
</script>
@endpush

@foreach($frames as $frame)
    <div class="layout-item">
        <a href="{{ route('twibbon.editor', $frame->id) }}">
            <img src="{{ asset('storage/' . $frame->image_path) }}" alt="{{ $frame->name }}">
        </a>
    </div>
@endforeach