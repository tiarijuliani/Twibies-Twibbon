<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TwibbonController extends Controller
{
    
    public function index()
    {
        // Mengambil bingkai dari database
        $frames = Campaign::where('status', 1)->get();
        return view('twibbon.choose-layout', compact('frames'));
    }

    public function showEditor($id)
    {
        $campaign = Campaign::findOrFail($id);
        return view('twibbon.editor', compact('campaign'));
    }

    public function save(Request $request)
    {
        $imgData = $request->image; 
        $imgData = str_replace('data:image/png;base64,', '', $imgData);
        $imgData = str_replace(' ', '+', $imgData);
        $fileName = 'twibbon_' . time() . '.png';
        Storage::disk('public')->put('results/' . $fileName, base64_decode($imgData));

        return response()->json([
            'success' => true,
            'file_name' => $fileName
        ]);
    }

    public function showResult($filename)
    {
        $fileUrl = asset('storage/results/' . $filename);
        return view('twibbon.result', compact('fileUrl', 'filename'));
    }
}