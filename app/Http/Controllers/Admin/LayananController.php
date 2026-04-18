<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Layanan;

class LayananController extends Controller
{
    public function index()
    {
        return view('admin.layanan.index');
    }

    public function api()
    {
        return Layanan::all();
    }

    public function store(Request $r)
    {
        return Layanan::create($r->all());
    }

    public function destroy($id)
    {
        Layanan::findOrFail($id)->delete();
        return response()->json(['success'=>true]);
    }
}