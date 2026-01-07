<?php

namespace App\Http\Controllers;

use App\Models\Frame;
use Illuminate\Http\Request;

class FrameController extends Controller
{
    /* ================= LIST FRAME ================= */
    public function index()
    {
        $frames = Frame::latest()->get();
        return view('admin.frames.index', compact('frames'));
    }

    /* ================= FORM TAMBAH ================= */
    public function create()
    {
        return view('admin.frames.create');
    }

    /* ================= SIMPAN FRAME ================= */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:png|max:2048',
        ]);

        $filename = time() . '.' . $request->image->extension();
        $request->image->move(public_path('img/frames'), $filename);

        Frame::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $filename,
            'status' => 'active',
        ]);

        return redirect()
            ->route('admin.frames.index')
            ->with('success', 'Frame berhasil ditambahkan');
    }

    /* ================= FORM EDIT ================= */
    public function edit(Frame $frame)
    {
        return view('admin.frames.edit', compact('frame'));
    }

    /* ================= UPDATE ================= */
    public function update(Request $request, Frame $frame)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:png|max:2048',
            'status' => 'required|in:active,inactive',
        ]);

        $data = $request->only('title', 'description', 'status');

        if ($request->hasFile('image')) {
            if (file_exists(public_path('img/frames/' . $frame->image))) {
                unlink(public_path('img/frames/' . $frame->image));
            }

            $filename = time() . '.' . $request->image->extension();
            $request->image->move(public_path('img/frames'), $filename);
            $data['image'] = $filename;
        }

        $frame->update($data);

        return redirect()
            ->route('admin.frames.index')
            ->with('success', 'Frame berhasil diperbarui');
    }

    /* ================= DELETE ================= */
    public function destroy(Frame $frame)
    {
        if (file_exists(public_path('img/frames/' . $frame->image))) {
            unlink(public_path('img/frames/' . $frame->image));
        }

        $frame->delete();

        return redirect()
            ->route('admin.frames.index')
            ->with('success', 'Frame berhasil dihapus');
    }
}
