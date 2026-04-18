<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        if(
            $request->email === 'admin@gmail.com' &&
            $request->password === '123456'
        ){
            session(['admin' => true]);

            return response()->json([
                'success' => true
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Email atau password salah'
        ]);
    }

    public function logout()
    {
        session()->forget('admin');
        return redirect('/admin/login');
    }
}