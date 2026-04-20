<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Str;

class AuthWebController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            $user = Auth::user();
            $isAdmin = $user && $user->isAdmin();

            return $isAdmin
                ? redirect()->route('performance.index')
                : redirect()->route('employees.index');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'identity' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $identity = $credentials['identity'];
        $password = $credentials['password'];

        $user = null;

        if (Str::contains($identity, '@')) {
            $user = User::where('email', $identity)->first();
        } else {
            $employee = Employee::where('nip', $identity)
                ->orWhere('nik', $identity)
                ->first();

            if ($employee) {
                $user = User::where('email', $employee->email)
                    ->orWhere('email', $employee->nip . '@wfh.local')
                    ->orWhere('email', $employee->nik . '@wfh.local')
                    ->first();
            }

            if (! $user) {
                $user = User::where('email', $identity)->first();
            }
        }

        if (! $user) {
            return back()
                ->withErrors([
                    'identity' => 'Username tidak ditemukan.',
                ])
                ->onlyInput('identity');
        }

        if (! Auth::attempt(['email' => $user->email, 'password' => $password], $request->boolean('remember'))) {
            return back()
                ->withErrors([
                    'identity' => 'Password tidak sesuai.',
                ])
                ->onlyInput('identity');
        }

        $request->session()->regenerate();

        $user = Auth::user();
        $isAdmin = $user && $user->isAdmin();

        $defaultRoute = $isAdmin ? route('performance.index') : route('employees.index');

        return redirect()->intended($defaultRoute);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
