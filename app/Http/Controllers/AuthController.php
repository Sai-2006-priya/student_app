<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $user = Admin::where('username', $request->username)
                    ->where('password', $request->password)
                    ->first();

        if ($user) {

            session([
                'user_id' => $user->id,
                'username' => $user->username
            ]);

            return redirect('/student/view');
        }

        return back()->with('error', 'Invalid Username or Password');
    }

    public function logout()
    {
        session()->flush();

        return redirect('/login');
    }
}
