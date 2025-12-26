<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Logbook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf; // ✅ TAMBAHAN

class LogbookController extends Controller
{
    public function index()
    {
        $logbooks = Logbook::where('user_id', Auth::id())
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('user.logbook.index', compact('logbooks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal'  => 'required|date',
            'kegiatan' => 'required',
            'kendala'  => 'nullable',
        ]);

        // Cegah double input per hari
        $exists = Logbook::where('user_id', Auth::id())
            ->where('tanggal', $request->tanggal)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Logbook tanggal ini sudah diisi');
        }

        Logbook::create([
            'user_id'  => Auth::id(),
            'tanggal'  => $request->tanggal,
            'kegiatan' => $request->kegiatan,
            'kendala'  => $request->kendala,
            'status'   => 'pending',
        ]);

        return redirect()->back()->with('success', 'Logbook berhasil dikirim');
    }

    // ================= DOWNLOAD LOGBOOK PDF =================
    public function download()
    {
        $logbooks = Logbook::where('user_id', Auth::id())
            ->orderBy('tanggal', 'asc')
            ->get();

        if ($logbooks->isEmpty()) {
            return back()->with('error', 'Logbook masih kosong.');
        }

        $pdf = Pdf::loadView('user.logbook.pdf', [
            'logbooks' => $logbooks,
            'user'     => Auth::user(),
        ])->setPaper('A4', 'portrait');

        return $pdf->download('Logbook_' . Auth::user()->name . '.pdf');
    }
}
