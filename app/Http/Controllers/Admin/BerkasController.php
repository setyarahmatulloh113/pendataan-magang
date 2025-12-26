<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\File;
use Illuminate\Http\Request;

class BerkasController extends Controller
{
    public function index()
    {
        $files = File::with('user')->latest()->get();

        return view('admin.berkas.index', compact('files'));
    }

    public function updateStatus(Request $request, File $file)
    {
        $file->update([
            'status' => $request->status,
            'komentar' => $request->komentar
        ]);

        return back()->with('success', 'Status berhasil diperbarui');
    }
}
