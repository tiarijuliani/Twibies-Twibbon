<!DOCTYPE html>
<html>
<head>
    <title>Laravel 12 Webcam Capture Image and Save from Webcam & Display with MySQL Database - Chirags.in</title>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.25/webcam.min.js"></script> 
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css" />

    <style type="text/css">
        .container {
            margin-top: 50px;
        }
        #my_camera{
            width: 250px; 
            height: 190px; 
            border: 1px solid #ccc;
            background-color: black;
            padding: 1px;
        }
        #results {
            padding: 20px; 
            border: 1px solid #ccc; 
            min-height: 250px; 
            width: 290px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1 class="text-center">Laravel 12 Webcam Capture Image and Save from Webcam & Display with MySQL Database - Chirags.in</h1>

    <form method="POST" action="{{ route('webcam.capture') }}">
        @csrf
        <div class="row">
            <div class="col-md-6">
                <input type="text" name="name" class="form-control" placeholder="Name" required/> <br/>
                <input type="text" name="email" class="form-control" placeholder="Email" required/> <br/>
                <input type="password" name="password" class="form-control" placeholder="Password" required/> <br/>

                <input type="button" class="btn btn-sm btn-primary" id="open_camera" value="Open Camera"/> <br/>
                <br>
                <div id="my_camera" class="d-none"></div> <br>
                <input type="button" value="Take Snapshot" onClick="take_snapshot()" id="take_snap" class="d-none btn btn-sm btn-info" /> 
                
                <input type="hidden" name="image" class="image-tag" required>
                <br>
                <button class="btn btn-success" type="submit">Submit</button>

            </div>
            <div class="col-md-6">
                <div id="results">Your captured image will appear here...</div>
            </div>
        </div>
    </form>
</div>

<script language="JavaScript">
    // Menghandle klik "Open Camera"
    $("#open_camera").click(function() {
        // Hapus class d-none untuk menampilkan kamera dan tombol snapshot
        $("#my_camera").removeClass('d-none');
        $("#take_snap").removeClass('d-none');

        // Konfigurasi Webcam.js
        Webcam.set({
            width: 250,
            height: 190,
            image_format: 'jpeg',
            jpeg_quality: 90
        });

        // Menghubungkan kamera ke div #my_camera
        Webcam.attach( '#my_camera' );
    });

    // Fungsi untuk menangkap snapshot
    function take_snapshot() {
        Webcam.snap( function(data_uri) {
            // Masukkan data URI ke input hidden
            $(".image-tag").val(data_uri);
            
            // Tampilkan pratinjau hasil di div #results
            document.getElementById('results').innerHTML = 
                '<img src="'+data_uri+'"/>';
        } );
    }
</script>

</body>
</html>