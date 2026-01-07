<!DOCTYPE html>
<html>
<head>
    <title>Laravel 12 Webcam Capture Image and Save from Webcam & Display with MySQL Database - Chirags.in</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css" />
</head>
<body>

<div class="container">
    <h1 class="text-center">Laravel 12 Webcam Capture Image and Save from Webcam & Display with MySQL Database - Chirags.in</h1>

    @if ($user)
        <h2 class="mt-4">Foto untuk User ID: {{ $user->id }} ({{ $user->name }})</h2>
        <div class="text-center mt-3">
            @if ($user->photo_name)
                <picture>
                    <img 
                        src="{{ asset('storage/' . $user->photo_name) }}" 
                        alt="User's image" 
                        class="img-fluid img-thumbnail"
                    />
                </picture>
                <h4 class="mt-3">Nama File: {{ $user->photo_name }}</h4>
            @else
                <p class="alert alert-warning">Photo not found for this user.</p>
            @endif
        </div>
    @else
        <p class="alert alert-danger">User not found.</p>
    @endif

</div>

</body>
</html>