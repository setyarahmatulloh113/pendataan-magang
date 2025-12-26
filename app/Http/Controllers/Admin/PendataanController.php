<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendataan;
use Illuminate\Http\Request;

class PendataanController extends Controller
{
    public function index()
    {
        $data = Pendataan::all();
        return view('admin.pendataan.index', compact('data'));
    }

    public function show($id)
    {
        return response()->json(Pendataan::findOrFail($id));
    }

    public function store(Request $request)
    {
        $data = Pendataan::create($request->all());
        return response()->json($data);
    }

  public function update(Request $request, $id)
{
    $data = Pendataan::findOrFail($id);
    $data->update($request->all());
    return response()->json($data);
}

  public function destroy($id)
{
    $data = Pendataan::findOrFail($id);
    $data->delete();
    return response()->json(['success' => true]);
}

}
