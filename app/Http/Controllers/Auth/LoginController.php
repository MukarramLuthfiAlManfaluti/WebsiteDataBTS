<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/dashboard';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * Handle a login request to the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function login(Request $request)
    {
        $this->validateLogin($request);

        // If the class is using the ThrottlesLogins trait, we can automatically throttle
        // the login attempts for this application. If the user has too many attempts,
        // they'll be locked out for a specific amount of time.
        if (method_exists($this, 'hasTooManyLoginAttempts') &&
            $this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        // Custom authentication logic with specific error messages
        $email = $request->input('email');
        $password = $request->input('password');

        // Check if user exists
        $user = User::where('email', $email)->first();

        if (!$user) {
            // User doesn't exist
            $this->incrementLoginAttempts($request);
            
            throw ValidationException::withMessages([
                'email' => ['Email tidak terdaftar dalam sistem. Periksa email Anda atau daftar akun baru.'],
            ]);
        }

        // User exists, check password
        if (!Hash::check($password, $user->password)) {
            // Password is wrong
            $this->incrementLoginAttempts($request);
            
            throw ValidationException::withMessages([
                'password' => ['Kata sandi salah. Periksa kembali kata sandi Anda.'],
            ]);
        }

        // Check if user is active (optional)
        if (method_exists($user, 'isActive') && !$user->isActive()) {
            throw ValidationException::withMessages([
                'email' => ['Akun Anda tidak aktif. Hubungi administrator.'],
            ]);
        }

        // Login successful
        Auth::login($user, $request->filled('remember'));

        return $this->sendLoginResponse($request);
    }

    /**
     * Get the login username to be used by the controller.
     *
     * @return string
     */
    public function username()
    {
        return 'email';
    }
}
