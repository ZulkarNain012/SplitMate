<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Interfaces\AuthServiceInterface;
use App\Http\Requests\RegisterRequest;
use App\Http\Controllers\Auth\RegisterController;

class RegisterController extends Controller
{
    public function __construct( private AuthServiceInterface $authService)
    {

    }

    public function create()
    {
        return view('auth.partials.register-form');
    }

    public function store(RegisterRequest $request)
    {
        $this->authService->register($request->validated());

        $request->session()->flash(
            'success',
            'Account created successfully!'
        );

        return response()->json([
            'success' => true,
            'redirect' => route('login')
        ], 201);
    }
}
