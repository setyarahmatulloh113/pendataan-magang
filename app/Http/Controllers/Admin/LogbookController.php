<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Logbook;
use Illuminate\Http\Request;

class LogbookController extends Controller
{
    public function index()
    {
        $logbooks = Logbook::with('user')
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('admin.logbook.index', compact('logbooks'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected'
        ]);

        $logbook = Logbook::findOrFail($id);
        $logbook->status = $request->status;
        $logbook->catatan_admin = $request->catatan_admin;
        $logbook->save();

        return back()->with('success', 'Status logbook diperbarui');
    }
}
