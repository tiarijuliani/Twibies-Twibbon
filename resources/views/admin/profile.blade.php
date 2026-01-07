@extends('layouts.app')

@section('content')
<h2>Profile Admin</h2>

<div style="max-width:500px">

    <div style="margin-bottom:20px">
        <strong>Nama</strong>
        <div style="margin-top:6px">
            {{ auth()->user()->name }}
        </div>
    </div>

    <div style="margin-bottom:20px">
        <strong>Email</strong>
        <div style="margin-top:6px">
            {{ auth()->user()->email }}
        </div>
    </div>

    <div style="margin-bottom:20px">
        <strong>Role</strong>
        <div style="margin-top:6px">
            <span class="badge badge-active">
                {{ auth()->user()->role }}
            </span>
        </div>
    </div>

    <hr style="border:none;border-top:1px solid #eee;margin:30px 0">

    <a href="{{ route('profile.edit') }}" class="btn btn-secondary">
        Edit Profile
    </a>

</div>
@endsection
