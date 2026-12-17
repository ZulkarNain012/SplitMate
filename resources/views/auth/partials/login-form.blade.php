@extends('layouts.app')

@section('title', 'Login - SplitMate')

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7">

            <div class="preview-card p-4 p-md-5">

                <div class="text-center mb-4">
                    <span class="eyebrow">
                        <span class="material-symbols-outlined">login</span>
                        Welcome Back
                    </span>

                    <h2 class="content-title mt-3">
                        Login to SplitMate
                    </h2>

                    <p class="muted">
                        Sign in to manage and share your expenses.
                    </p>
                </div>

                <x-alert
                    type="success"
                    :message="session('success')" />

                <x-alert
                    type="danger"
                    :message="session('error')" />

                <form id="loginForm"
                    action="{{ route('login.store') }}"
                    method="POST"
                    novalidate>

                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">
                            Email Address
                        </label>

                        <input type="email"
                            class="form-control"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Enter your email">

                        <div class="invalid-feedback" id="emailError"></div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">
                            Password
                        </label>

                        <input type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            placeholder="Enter your password">

                        <div class="invalid-feedback" id="passwordError"></div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input"
                                type="checkbox"
                                name="remember"
                                id="remember">

                            <label class="form-check-label" for="remember">
                                Remember me
                            </label>
                        </div>

                        <a href="#" class="text-decoration-none">
                            Forgot Password?
                        </a>
                    </div>

                    <button type="submit"
                        class="btn btn-brand w-100"
                        id="loginSubmitBtn">
                        Login
                    </button>

                </form>

                <div class="text-center mt-4">
                    <span class="muted">
                        Don't have an account?
                    </span>

                    <a href="{{ route('register') }}" data-ajax="true">
                        Create Account
                    </a>
                </div>

            </div>

        </div>
    </div>
</div>

@endsection