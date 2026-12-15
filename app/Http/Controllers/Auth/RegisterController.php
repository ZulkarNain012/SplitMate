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
        $user = $this->authService->register($request->validated());

       return response()->json(['success' => true,'message' => 'Account created successfully!','redirect' => route('home')], 201);
    }
}
