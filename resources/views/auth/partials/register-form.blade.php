
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7">

            <div class="preview-card p-4 p-md-5">

                <div class="text-center mb-4">
                    <span class="eyebrow">
                        <span class="material-symbols-outlined">person_add</span>
                        Join SplitMate
                    </span>

                    <h2 class="content-title mt-3">
                        Create Your Account
                    </h2>

                    <p class="muted">
                        Start sharing expenses without stress.
                    </p>
                </div>

                <!-- Reusable Alert Component -->
                <x-alert
                    type="success"
                    :message="session('success')"
                />

                <x-alert
                    type="danger"
                    :message="session('error')"
                />

                <!-- Registration Form -->
                <form id="registerForm"
                      action="{{ route('register.store') }}"
                      method="POST">

                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">
                            Full Name
                        </label>

                        <input type="text"
                               class="form-control"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               placeholder="Enter your full name"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">
                            Email Address
                        </label>

                        <input type="email"
                               class="form-control"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="Enter your email"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">
                            Password
                        </label>

                        <input type="password"
                               class="form-control"
                               id="password"
                               name="password"
                               placeholder="Create a password"
                               required>
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation"
                               class="form-label">
                            Confirm Password
                        </label>

                        <input type="password"
                               class="form-control"
                               id="password_confirmation"
                               name="password_confirmation"
                               placeholder="Confirm your password"
                               required>
                    </div>

                    <button type="submit"
                            class="btn btn-brand w-100"
                            id="registerSubmitBtn">
                        Create Account
                    </button>

                </form>

                <div class="text-center mt-4">
                    <span class="muted">
                        Already have an account?
                    </span>

                    <a href="{{ route('login') }}" id="loginBtn">
                        Login
                    </a>
                </div>

            </div>

        </div>
    </div>
</div>
