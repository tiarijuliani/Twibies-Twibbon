@extends('layouts.app')

@section('content')
<h2>Edit Frame</h2>

<form action="{{ route('admin.frames.update', $frame) }}" method="POST" enctype="multipart/form-data" class="form-frame">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label>Judul Frame</label>
        <input type="text" name="title" value="{{ $frame->title }}" required>
    </div>

    <div class="form-group">
        <label>Gambar Frame</label>
        <input type="file" name="image" accept="image/*" onchange="previewImage(event)">
        <img id="preview" class="preview-img"
             src="{{ asset('img/frames/'.$frame->image) }}"
             style="display:block">
    </div>

    <div class="form-group">
        <label>Status</label>
        <select name="status">
            <option value="active" {{ $frame->status=='active'?'selected':'' }}>Active</option>
            <option value="inactive" {{ $frame->status=='inactive'?'selected':'' }}>Inactive</option>
        </select>
    </div>

    <div class="form-action">
        <a href="{{ route('admin.frames.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Update</button>
    </div>
</form>

<script>
function previewImage(event) {
    const img = document.getElementById('preview');
    img.src = URL.createObjectURL(event.target.files[0]);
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
}

.preview-img {
    margin-top: 12px;
    width: 120px;
    border-radius: 10px;
}

.form-action {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}
</style>
@endsection
