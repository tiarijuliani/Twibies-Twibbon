<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Twibies Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: #f4f6f8;
        }

        /* ================= ADMIN LAYOUT ================= */
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* ================= SIDEBAR ================= */
        .sidebar {
            width: 240px;
            background: #ff88a8;
            color: white;
            padding: 30px 20px;
        }

        .sidebar h2 {
            margin: 0 0 35px;
            font-size: 22px;
            font-weight: 700;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px 12px;
            font-weight: 600;
            border-radius: 8px;
            margin-bottom: 5px;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,0.15);
        }

        /* ===== TAMBAHAN: ACTIVE MENU ===== */
        .sidebar a.active {
            background: rgba(255,255,255,0.25);
        }

        .sidebar form {
            margin-top: 30px;
        }

        .sidebar button {
            background: none;
            border: none;
            color: white;
            font-weight: 600;
            cursor: pointer;
            padding: 0;
        }

        /* ================= CONTENT ================= */
        .content {
            flex: 1;
            padding: 30px;
        }

        /* ================= CARD ================= */
        .card {
            width: 100%;
            background: white;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.06);
        }

        .card h2 {
            margin-top: 0;
            margin-bottom: 20px;
        }

        /* ================= TABLE (CLEAN – NO LINE) ================= */
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-top: 15px;
            border: none;
        }

        table thead {
            background: #fafafa;
        }

        table th {
            text-align: left;
            font-weight: 600;
            padding: 14px;
            border: none;
        }

        table td {
            padding: 14px;
            border: none;
        }

        table,
        table * {
            outline: none;
            box-shadow: none;
        }

        img.preview {
            width: 70px;
            border-radius: 8px;
        }

        /* ================= BUTTON ================= */
        .btn {
            padding: 8px 14px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            cursor: pointer;
            border: none;
        }

        .btn-primary {
            background: #ff88a8;
            color: white;
        }

        .btn-secondary {
            background: #eee;
            color: #333;
        }

        .btn-danger {
            background: #ff4d4d;
            color: white;
        }

        /* ================= STATUS BADGE ================= */
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8em;
            font-weight: 600;
            color: white;
        }

        .badge-active {
            background: #2ecc71;
        }

        .badge-inactive {
            background: #e74c3c;
        }
    </style>
</head>

<body>

<div class="admin-wrapper">

    {{-- ================= SIDEBAR ================= --}}
    <aside class="sidebar">
        <h2>Twibies Admin</h2>

        <a href="{{ route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        <a href="{{ route('admin.frames.index') }}"
           class="{{ request()->routeIs('admin.frames.*') ? 'active' : '' }}">
            Frames
        </a>

        {{-- ===== TAMBAHAN: ADMIN PROFILE ===== --}}
        <a href="{{ route('admin.profile') }}"
           class="{{ request()->routeIs('admin.profile*') ? 'active' : '' }}">
            Profile
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button>Logout</button>
        </form>
    </aside>

    {{-- ================= CONTENT ================= --}}
    <main class="content">
        <div class="card">
            @yield('content')
        </div>
    </main>

</div>

</body>
</html>
