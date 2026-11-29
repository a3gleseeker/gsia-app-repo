<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class Login extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $creds = $request->validate([
            'name'     => 'required|string',
            'password' => 'required',
        ]);

        if (Auth::attempt($creds, $request->boolean('remember'))) {

            if (Auth::user()->status !== 'active') {
                ActivityLog::record('login_blocked', Auth::user()); // log before the logout, while the user is known

                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect('/login')->withErrors([
                    'name' => 'Your account has been deactivated.',
                ]);
            }

            $request->session()->regenerate();

            ActivityLog::record('login', Auth::user());

            return redirect()->intended('/admin');
        }

        // wrong username or password: log the username that was typed, never the password
        ActivityLog::create([
            'user_id'      => null,
            'action'       => 'login_failed',
            'subject_type' => 'User',
            'subject_id'   => null,
            'description'  => 'Failed login for "' . Str::limit((string) $request->input('name'), 64) . '"',
            'changes'      => null,
            'ip_address'   => $request->ip(),
            'user_agent'   => substr((string) $request->userAgent(), 0, 255),
        ]);

        return back()
            ->withErrors(['name' => 'Either Username or Password is Wrong or both, kindly try again.'])
            ->onlyInput('name');
    }
}