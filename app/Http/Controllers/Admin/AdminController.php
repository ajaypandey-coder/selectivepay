<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\User;
use App\Models\User as ModelsUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;


class AdminController extends Controller
{

    /**
     * Column Statsus
     *
     * @var array
     */
    protected $userId;

    public function __construct()
    {
        $this->userId = 0;

        $this->middleware(function ($request, $next) {
            if (auth()->check()) {
                $user = auth()->user();
                $this->userId = $user->id;
            }

            return $next($request);
        });
    }

    /**
     * Admin login form
     *
     * @return void
     */
    public function loginForm()
    {
        return view('admin.login');
    }

    /**
     * Admin login
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function login(Request $request)
    {
        // Validate login fields
        $attributes = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $remember = $request->boolean('remember');

        // Find admin user
        $user = User::where('email', $attributes['email'])
            ->where('type', '1')
            ->first();

        // Check if admin exists
        if (!$user) {
            return back()
                ->withErrors(['email' => 'Email or password is invalid.'])
                ->onlyInput('email');
        }

        // Check if admin account is inactive
        if ($user->status == '0') {
            return back()
                ->withErrors(['email' => 'Your account is not active.'])
                ->onlyInput('email');
        }

        // Authentication credentials
        $credentials = [
            'email' => $attributes['email'],
            'password' => $attributes['password'],
            'type' => '1',
            'status' => '1',
        ];

        // Attempt login
        if (Auth::attempt($credentials, $remember)) {

            // Regenerate session
            $request->session()->regenerate();

            // Redirect to admin dashboard
            return redirect()->route('dashboard');
        }

        // Invalid password
        return back()
            ->withErrors(['email' => 'Email or password is invalid.'])
            ->onlyInput('email');
    }

    /**
     * Admin logout
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->intended('admin')->with(['success' => __('You\'ve been logged out.')]);
    }
}
