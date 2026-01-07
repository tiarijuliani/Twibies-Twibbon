@extends('layouts.app')

@section('content')
<h2>Tambah Frame</h2>

<form action="{{ route('admin.frames.store') }}" method="POST" enctype="multipart/form-data" class="form-frame">
    @csrf

    <div class="form-group">
        <label>Judul Frame</label>
        <input type="text" name="title" placeholder="Masukkan judul frame" required>
    </div>

    <div class="form-group">
        <label>Gambar Frame</label>
        <input type="file" name="image" accept="image/*" onchange="previewImage(event)" required>
        <img id="preview" class="preview-img">
    </div>

    <div class="form-group">
        <label>Status</label>
        <select name="status">
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </select>
    </div>

    <div class="form-action">
        <a href="{{ route('admin.frames.index') }}" class="btn btn-secondary">Kembali</a>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </div>
</form>

<script>
function previewImage(event) {
    const img = document.getElementById('preview');
    img.src = URL.createObjectURL(event.target.files[0]);
    img.style.display = 'block';
}
</script>

<style>
.form-frame {
    max-width: 520px;
}

.form-group {
    margin-bottom: 18px;
}

label {
    font-weight: 600;
    display: block;
    margin-bottom: 6px;
}

input, select {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border: none;
    background: #f3f4f6;
    outline: none;
    font-family: inherit;
}

input:focus, select:focus {
    background: #eef2ff;
}

.preview-img {
    margin-top: 12px;
    width: 120px;
    border-radius: 10px;
    display: none;
}

.form-action {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}
</style>
@endsection
