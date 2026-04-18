<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tema;

class TemaController extends Controller
{
    public function index()
    {
        return view('admin.tema.index');
    }

    public function api()
    {
        return Tema::all();
    }

    public function store(Request $r)
    {
        return Tema::create($r->all());
    }

    public function destroy($id)
    {
        Tema::findOrFail($id)->delete();
        return response()->json(['success'=>true]);
    }
}