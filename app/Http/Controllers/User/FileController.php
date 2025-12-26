<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\File;

class FileController extends Controller
{
   public function index()
{
    $files = File::where('user_id', auth()->id())->get();

    return view('user.files', compact('files'));
}

    public function store(Request $request)
    {
        $request->validate([
            'sertifikat' => 'required|file|mimes:pdf,jpg,png,docx|max:2048',
            'cv' => 'required|file|mimes:pdf,jpg,png,docx|max:2048',
            'surat_magang' => 'required|file|mimes:pdf,jpg,png,docx|max:2048',
        ]);

        // Simpan file ke folder storage/app/public/uploads
        $sertifikatPath = $request->file('sertifikat')->store('uploads', 'public');
        $cvPath = $request->file('cv')->store('uploads', 'public');
        $suratPath = $request->file('surat_magang')->store('uploads', 'public');

        // Simpan ke database
        File::create([
            'user_id' => Auth::id(),
            'sertifikat' => $sertifikatPath,
            'cv' => $cvPath,
            'surat_magang' => $suratPath,
            'status' => 'Menunggu',
        ]);

        return back()->with('success', '✅ Berkas berhasil diunggah!');
    }
}
