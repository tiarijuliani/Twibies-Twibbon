@extends('layouts.app')

@section('content')

<style>
/* ================= GRID FRAME ================= */
.frame-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 20px;
}

/* ================= CARD ================= */
.frame-card {
    background: #fff;
    border-radius: 14px;
    padding: 15px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    display: flex;
    flex-direction: column;
    align-items: center;
    transition: transform .2s ease;
}

.frame-card:hover {
    transform: translateY(-4px);
}

.frame-card img {
    width: 100%;
    height: 180px;
    object-fit: contain;
    border-radius: 10px;
    background: #fafafa;
}

/* ================= TITLE ================= */
.frame-title {
    margin-top: 12px;
    font-weight: 600;
    font-size: 0.95rem;
    text-align: center;
}

/* ================= STATUS ================= */
.frame-status {
    margin: 8px 0;
    font-size: 0.8rem;
    padding: 5px 12px;
    border-radius: 20px;
    font-weight: 600;
    color: #fff;
}

.status-active {
    background: #2ecc71;
}

.status-inactive {
    background: #e74c3c;
}

/* ================= ACTION BUTTON ================= */
.frame-actions {
    display: flex;
    gap: 10px;
    margin-top: auto;
}

.frame-actions .btn {
    min-width: 90px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.85rem;
    border-radius: 8px;
    border: none !important;
    box-shadow: none !important;
    cursor: pointer;
}

.btn-edit {
    background: #ff88a8;
    color: #fff;
}

.btn-delete {
    background: #ff4d4d;
    color: #fff;
}

.frame-actions form {
    margin: 0;
}

/* ================= HEADER ================= */
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.add-btn {
    background: #ff88a8;
    color: white;
    padding: 10px 18px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
}
</style>

<div class="page-header">
    <h2>Frame Twibbon</h2>
    <a href="{{ route('admin.frames.create') }}" class="add-btn">+ Tambah Frame</a>
</div>

<div class="frame-grid">
@foreach($frames as $frame)
    <div class="frame-card">
        <img src="{{ asset('img/frames/'.$frame->image) }}" alt="Frame">

        <div class="frame-title">
            {{ $frame->title }}
        </div>

        <span class="frame-status {{ $frame->status === 'active' ? 'status-active' : 'status-inactive' }}">
            {{ ucfirst($frame->status) }}
        </span>

        <div class="frame-actions">
            <a href="{{ route('admin.frames.edit', $frame) }}"
               class="btn btn-edit">
                Edit
            </a>

            <form method="POST"
                  action="{{ route('admin.frames.destroy', $frame) }}"
                  onsubmit="return confirm('Hapus frame ini?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-delete">
                    Hapus
                </button>
            </form>
        </div>
    </div>
@endforeach
</div>

@endsection
