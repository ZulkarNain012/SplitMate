<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Interfaces\AuthServiceInterface;
use App\Models\User;

class LoginController extends Controller
{
    public function __construct(
        protected AuthServiceInterface $authService
    ) {}

    public function create()
    {
        return view('auth.partials.login-form');
    }


    public function store(LoginRequest $request)
    {
        $credentials = $request->validated();

        // Check user existence
        $user = User::where('email', $credentials['email'])->first();

        if (!$user) {
            $request->session()->flash(
                'error',
                'No account found with this email address.'
            );

            return response()->json(['success' => false], 401);
        }

        // Check password
        if (!$this->authService->login($credentials)) {
            $request->session()->flash(
                'error',
                'Incorrect password. Please try again.'
            );

            return response()->json(['success' => false], 401);
        }

        // Regenerate session
        $request->session()->regenerate();

        // Get authenticated user
        $authenticatedUser = auth()->user();

        // Determine redirect URL based on role
        $redirectUrl = $authenticatedUser->role === 'admin'
            ? route('admin.dashboard')
            : route('dashboard');

        $request->session()->flash(
            'success',
            'Login successful!'
        );

        return response()->json([
            'success' => true,
            'redirect' => $redirectUrl
        ]);
    }


    public function destroy()
    {
        $this->authService->logout();

        return redirect()->route('home')
            ->with('success', 'Logged out successfully!');
    }
}
