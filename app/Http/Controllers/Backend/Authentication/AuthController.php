<?php

namespace App\Http\Controllers\Backend\Authentication;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\Backend\Authentication\ResetPasswordNotification;
use Illuminate\Auth\Passwords\PasswordBroker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;

class AuthController extends Controller
{
    protected $redirectRoute = 'backend/dashboard';

    /**
     * Show login form for
     */
    public function showLoginForm()
    {
        return view('backend.authentication.login');
    }

    /**
     * Handle user login request
     */
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        $credentials['backend'] = true;

        // Check if both email and password are present in the request
        if (empty($credentials['email']) || empty($credentials['password'])) {
            return back()->withErrors([
                'email' => 'Both email and password are required.',
            ]);
        }


        if (Auth::guard('backend')->attempt($credentials)) {
            return redirect()->intended($this->redirectRoute);
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    /**
     * Handle user logout
     */
    public function logout()
    {
        Auth::guard('backend')->logout();
        return redirect()->route('index');
    }

    /**
     * Show forgot password form
     */
    public function showForgotPasswordForm()
    {
        return view('backend.authentication.forgot');
    }

    protected function sendResetLinkResponse(Request $request, $response)
    {
        $request->user()->notify(new ResetPasswordNotification($response));

        return back()->with('status', __($response));
    }

    /**
     * Send reset link for password reset
     */
    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        if (isset($request->validate) && $request->validate->fails()) {
            return redirect()->back()
                ->withErrors($request->validate)
                ->withInput();
        }

        // Find the user by email
        $user = User::where('email', $request->input('email'))->first();

        // If the user does not exist, return an error response
        if (!$user) {
            return redirect()->back()
                ->withErrors(['email' => 'User with this email is not exists!'])
                ->withInput();
        }

        // Generate a password reset token
        $token = Password::getRepository()->create($user);

        $user->notify(new ResetPasswordNotification($token));

        return redirect()->back()->with(['status' => __('We sent you email with instruction to reset password!')]);
    }


    /**
     * Show reset password form
     */
    public function showResetPasswordForm($token)
    {
        return view('backend.authentication.password', ['token' => $token]);
    }

    /**
     * Handle reset password
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|confirmed|min:6',
            'token' => 'required'
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->password = Hash::make($password);
                $user->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('backend.login')->with('status', __('Password has been reset!'))
            : back()->withErrors(['email' => __($status)]);
    }
}
