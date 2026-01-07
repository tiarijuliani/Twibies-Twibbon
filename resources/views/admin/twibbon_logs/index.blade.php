@extends('layouts.app')

@section('content')
<h2>Twibbon Usage Logs</h2>

<div style="overflow-x:auto">
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Frame</th>
            <th>Hasil Foto</th>
            <th>IP Address</th>
            <th>Device</th>
            <th>Waktu</th>
        </tr>
    </thead>

    <tbody>
        @forelse($logs as $log)
        <tr>
            <td>{{ $loop->iteration }}</td>

            <td style="max-width:180px;word-break:break-all">
                {{ $log->frame_url ?? '-' }}
            </td>

            <td>
                @if($log->image_path)
                    <img src="/img/result/{{ $log->image_path }}"
                         style="width:80px;border-radius:8px">
                @else
                    -
                @endif
            </td>

            <td>{{ $log->ip_address }}</td>

            <td style="max-width:220px;font-size:12px">
                {{ $log->user_agent }}
            </td>

            <td>{{ $log->created_at->format('d M Y H:i') }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="6" style="text-align:center;padding:20px">
                Belum ada yang menggunakan twibbon
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>
@endsection
