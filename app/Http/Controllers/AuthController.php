<?php


namespace App\Http\Controllers;


use Illuminate\Http\Request;


class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }


    public function login(Request $request)
    {
        $request->validate([
            'identity' => 'required|string',
            'password' => 'required|string',
            'role'     => 'required|in:mahasiswa,dosen',
        ]);


        session([
            'user_identity' => $request->identity,
            'user_role'     => ucfirst($request->role),
        ]);


        return redirect()->route('dashboard');
    }


    public function logout()
    {
        session()->flush();
        return redirect()->route('login');
    }
}