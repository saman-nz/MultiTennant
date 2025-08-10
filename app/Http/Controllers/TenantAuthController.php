<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TenantAuthController extends Controller
{
    public function showLogin()
    {
        return view('tenant.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // Authenticate against tenant DB
        $user = DB::connection('tenant')
            ->table('users')
            ->where('email', $request->email)
            ->first();

        if ($user && password_verify($request->password, $user->password)) {
            session(['tenant_user' => $user->id]);
            return redirect()->route('tenant.dashboard');
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function dashboard()
    {
        return "Welcome to your tenant dashboard!";
    }
}
