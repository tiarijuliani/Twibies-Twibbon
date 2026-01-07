@extends('layouts.app')

@section('content')
<div style="max-width:700px;margin:auto">

    <h2 style="margin-bottom:25px">Edit Profile</h2>

    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PATCH')

        <div style="margin-bottom:15px">
            <label>Nama</label>
            <input type="text"
                   name="name"
                   value="{{ old('name', auth()->user()->name) }}"
                   required
                   style="width:100%;padding:10px;border-radius:6px;border:1px solid #ccc">
        </div>

        <div style="margin-bottom:15px">
            <label>Email</label>
            <input type="email"
                   name="email"
                   value="{{ old('email', auth()->user()->email) }}"
                   required
                   style="width:100%;padding:10px;border-radius:6px;border:1px solid #ccc">
        </div>

        <button class="btn btn-primary">Simpan</button>
    </form>

    <hr style="margin:40px 0">

    <form method="POST" action="{{ route('profile.destroy') }}">
        @csrf
        @method('DELETE')

        <button class="btn btn-danger"
                onclick="return confirm('Yakin hapus akun?')">
            Hapus Akun
        </button>
    </form>

</div>
@endsection
