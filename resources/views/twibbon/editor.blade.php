@extends('layouts.app')

@section('content')
<div class="container text-center py-5">
    <h2 class="mb-4">Ambil Foto Twibbon</h2>

    <div id="editor-container" style="position: relative; width: 500px; height: 500px; margin: 0 auto; border-radius: 15px; overflow: hidden; background: #eee;">
        <div id="my_camera" style="width: 100%; height: 100%;"></div>
        
        <img src="{{ asset('storage/' . $campaign->image_path) }}" 
             id="frame-overlay"
             style="position: absolute; top: 0; left: 0; width: 100%; z-index: 10; pointer-events: none;">
    </div>

    <div class="mt-4">
        <button class="btn btn-pastel-pink px-5" onclick="takeSnapshot()">Ambil Foto</button>
        <div id="after-capture" class="d-none mt-3">
            <button class="btn btn-secondary me-2" onclick="retakePhoto()">Foto Ulang</button>
            <button class="btn btn-success" onclick="processFinal()">Selesai & Simpan</button>
        </div>
    </div>

    <canvas id="finalCanvas" width="500" height="500" class="d-none"></canvas>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.26/webcam.min.js"></script>
<script>
    // Inisialisasi Kamera
    Webcam.set({
        width: 500,
        height: 500,
        image_format: 'jpeg',
        jpeg_quality: 90
    });
    Webcam.attach('#my_camera');

    let capturedData = null;

    function takeSnapshot() {
        Webcam.snap(function(data_uri) {
            capturedData = data_uri;
            document.getElementById('after-capture').classList.remove('d-none');
            alert("Foto berhasil dijepret!");
        });
    }

    function retakePhoto() {
        document.getElementById('after-capture').classList.add('d-none');
        capturedData = null;
    }

    function processFinal() {
        const canvas = document.getElementById('finalCanvas');
        const ctx = canvas.getContext('2d');
        const userImg = new Image();
        const frameImg = document.getElementById('frame-overlay');

        userImg.onload = function() {
            // Gambar Layer 1: Foto User
            ctx.drawImage(userImg, 0, 0, 500, 500);
            // Gambar Layer 2: Frame
            ctx.drawImage(frameImg, 0, 0, 500, 500);
            
            const finalImage = canvas.toDataURL('image/png');

            // Kirim ke Controller untuk disimpan
            fetch("{{ route('twibbon.save') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ image: finalImage })
            })
            .then(res => res.json())
            .then(data => {
                alert("Twibbon Berhasil Disimpan!");
                // Arahkan ke halaman hasil (Anda perlu membuat rute/view ini nanti)
                window.location.href = data.file_url;
            });
        };
        userImg.src = capturedData;
    }
</script>
@endpush