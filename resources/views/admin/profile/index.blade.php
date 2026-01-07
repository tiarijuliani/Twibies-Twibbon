@extends('layouts.app')

@section('content')
<h2>Profile Admin</h2>

@if(session('success'))
    <p style="color:green;font-weight:600">{{ session('success') }}</p>
@endif

<form method="POST" action="{{ route('admin.profile.update') }}">
    @csrf

    <div style="margin-bottom:15px">
        <label>Nama</label>
        <input type="text" name="name"
            value="{{ auth()->user()->name }}"
            required
            style="width:100%;padding:10px;border-radius:6px;border:1px solid #ddd">
    </div>

    <div style="margin-bottom:15px">
        <label>Email</label>
        <input type="email"
            value="{{ auth()->user()->email }}"
            disabled
            style="width:100%;padding:10px;border-radius:6px;border:1px solid #eee;background:#f9f9f9">
    </div>

    <div style="margin-bottom:15px">
        <label>Password Baru (opsional)</label>
        <input type="password" name="password"
            style="width:100%;padding:10px;border-radius:6px;border:1px solid #ddd">
    </div>

    <div style="margin-bottom:20px">
        <label>Konfirmasi Password</label>
        <input type="password" name="password_confirmation"
            style="width:100%;padding:10px;border-radius:6px;border:1px solid #ddd">
    </div>

    <button class="btn btn-primary">Simpan Perubahan</button>
</form>
@endsection
