<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\User; 
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Hash;
use Illuminate\Routing\Controller; // Menggunakan base Controller

class WebcamController extends Controller
{
    /**
     * Menampilkan tampilan untuk webcam capture.
     */
    public function index()
    {
        return view('webcam');
    }

    /**
     * Menyimpan gambar yang ditangkap dan data user ke database.
     */
    public function store(Request $request)
    {
        // 1. Capture dan upload image code
        $img = $request->image;
        $folderPath = "public/"; 

        // Memecah string base64 untuk mendapatkan tipe dan data gambar
        $image_parts = explode(";base64,", $img);
        $image_type_aux = explode("image/", $image_parts[0]);
        $image_type = $image_type_aux[1];
        $image_base64 = base64_decode($image_parts[1]);

        // Membuat nama file acak (timestamp + string random + .png)
        $rand_code = Str::random(6);
        $fileName = time() . '.' . $rand_code . '.png';
        $file = $folderPath . $fileName;

        // Menyimpan file di public disk
        Storage::disk('public')->put($fileName, $image_base64);

        // 2. Simpan data ke database
        $user = new User();
        
        // Asumsi data lain diambil dari form
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->photo_name = $fileName;
        $user->save();

        // Anda dapat mengarahkan ke halaman tampilan foto atau halaman lain
        return redirect('photo/' . $user->id)->with('success', 'Gambar berhasil diunggah!');
    }

    /**
     * Menampilkan foto user berdasarkan ID.
     */
    public function photo($id)
    {
        // Cari user berdasarkan ID
        $user = User::where('id', $id)->first();
        
        // Tampilkan view 'photo.blade.php' dan kirim data $user
        return view('photo', compact('user'));
    }
}