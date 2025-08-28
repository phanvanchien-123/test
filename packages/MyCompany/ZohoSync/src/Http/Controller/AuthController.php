<?php

namespace MyCompany\ZohoSync\Http\Controller;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('zoho-sync::auth.login');
    }

    public function login(Request $request)
    {
        $username = $request->username;
        $password = $request->password;
        if ($username === config('zoho-sync.synctool.auth.username') && $password === config('zoho-sync.synctool.auth.password')) {
            session(['logged_in' => true]);
            return redirect()->route('zoho.view.form');
        }

        return redirect()->route('login.form')->with('error', 'Sai thông tin đăng nhập');
    }

    public function logout()
    {
        session()->flush();
        return redirect()->route('login.form');
    }
}
