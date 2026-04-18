<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lokasi;

class LokasiController extends Controller
{
    public function index()
    {
        return view('admin.lokasi.index');
    }

    public function api()
    {
        return Lokasi::all();
    }

    public function store(Request $r)
    {
        return Lokasi::create($r->all());
    }

    public function destroy($id)
    {
        Lokasi::findOrFail($id)->delete();
        return response()->json(['success'=>true]);
    }
}