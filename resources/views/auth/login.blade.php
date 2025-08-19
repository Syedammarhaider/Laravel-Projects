@extends('layouts.main')

@section('title', 'Login')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endsection
<style>
    /* Shared styles for both login and register pages */
.container, .form-container {
    max-width: 600px;
    margin: 80px auto;
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.2);
    font-family: 'Montserrat', sans-serif;
    animation: slideIn 1s ease-in-out;
}

@keyframes slideIn {
    0% { transform: translateX(-50px); opacity: 0; }
    100% { transform: translateX(0); opacity: 1; }
}

/* Card styles */
.card, .form-container {
    background: linear-gradient(135deg, #ffffff, #f5f0ff);
}

/* Login-specific container background */
.container {
    background: linear-gradient(135deg, #e6f7ff, #ffffff);
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.2), 0 0 25px rgba(0, 184, 148, 0.3);
}

/* Register-specific container background */
.form-container {
    background: linear-gradient(135deg, #f5f0ff, #ffffff);
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.2), 0 0 25px rgba(108, 92, 231, 0.3);
}

/* Header styles */
.card-header, .form-container h2 {
    font-size: 2.5rem;
    font-weight: 800;
    text-align: center;
    margin-bottom: 30px;
    animation: rotateGlow 3s ease infinite;
}

/* Login header color */
.card-header {
    color: #00b894;
}

@keyframes rotateGlow {
    0% { transform: rotate(0deg); text-shadow: 0 0 10px rgba(0, 184, 148, 0.5); }
    50% { transform: rotate(2deg); text-shadow: 0 0 20px rgba(0, 184, 148, 0.8); }
    100% { transform: rotate(0deg); text-shadow: 0 0 10px rgba(0, 184, 148, 0.5); }
}

/* Register header color */
.form-container h2 {
    color: #6c5ce7;
}

.form-container h2 {
    animation: rotateGlowPurple 3s ease infinite;
}

@keyframes rotateGlowPurple {
    0% { transform: rotate(0deg); text-shadow: 0 0 10px rgba(108, 92, 231, 0.5); }
    50% { transform: rotate(2deg); text-shadow: 0 0 20px rgba(108, 92, 231, 0.8); }
    100% { transform: rotate(0deg); text-shadow: 0 0 10px rgba(108, 92, 231, 0.5); }
}

/* Card-specific styles */
.card {
    background: transparent;
    border: none;
}

.card-body {
    padding: 20px 0;
}

/* Form group */
.form-group {
    margin-bottom: 25px;
}

/* Labels */
label, .form-check-label {
    font-size: 1.2rem;
    font-weight: 600;
    color: #2d3436;
    display: block;
    margin-bottom: 8px;
}

/* Input fields */
.form-control, .form-container input {
    width: 100%;
    padding: 15px;
    border: 2px solid #dfe6e9;
    border-radius: 12px;
    font-size: 1.2rem;
    transition: border-color 0.4s ease, box-shadow 0.4s ease, transform 0.3s ease;
}

/* Login input focus */
.container .form-control:focus {
    border-color: #00b894;
    box-shadow: 0 0 15px rgba(0, 184, 148, 0.5);
    transform: scale(1.03);
    outline: none;
}

/* Register input focus */
.form-container input:focus {
    border-color: #6c5ce7;
    box-shadow: 0 0 15px rgba(108, 92, 231, 0.5);
    transform: scale(1.03);
    outline: none;
}

/* Invalid input */
.is-invalid {
    border-color: #ff7675;
    animation: shake 0.4s ease;
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    20% { transform: translateX(-8px); }
    40% { transform: translateX(8px); }
    60% { transform: translateX(-8px); }
    80% { transform: translateX(8px); }
}

.invalid-feedback {
    color: #ff7675;
    font-size: 1rem;
    margin-top: 8px;
    display: block;
}

/* Checkbox */
.form-check-input {
    width: 1.4rem;
    height: 1.4rem;
    margin-right: 12px;
    transition: transform 0.3s ease;
}

.form-check-input:checked {
    transform: scale(1.3);
}

.form-check-label {
    font-size: 1.2rem;
}

/* Alert styling */
.alert {
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 20px;
    animation: fadeInAlert 0.5s ease-in-out;
}

.alert-success {
    background-color: #55efc4;
    color: #2d3436;
}

.alert-danger {
    background-color: #ff7675;
    color: #2d3436;
}

@keyframes fadeInAlert {
    0% { opacity: 0; transform: translateY(-10px); }
    100% { opacity: 1; transform: translateY(0); }
}

/* Buttons */
.btn-primary, .form-container button {
    width: 100%;
    border: none;
    border-radius: 12px;
    padding: 15px;
    font-size: 1.3rem;
    font-weight: 700;
    text-transform: uppercase;
    color: white;
    transition: background 0.4s ease, transform 0.3s ease, box-shadow 0.4s ease;
    margin-bottom: 10px;
}

/* Login button */
.container .btn-primary {
    background: linear-gradient(90deg, #00b894, #55efc4);
    background-size: 200% 100%;
    animation: spinPulse 3s ease infinite;
}

.container .btn-primary:hover {
    background-position: 100% 50%;
    transform: scale(1.1) rotate(2deg);
    box-shadow: 0 10px 25px rgba(0, 184, 148, 0.5);
}

@keyframes spinPulse {
    0% { box-shadow: 0 0 0 0 rgba(0, 184, 148, 0.5); transform: rotate(0deg); }
    50% { box-shadow: 0 0 0 12px rgba(0, 184, 148, 0); transform: rotate(3deg); }
    100% { box-shadow: 0 0 0 0 rgba(0, 184, 148, 0); transform: rotate(0deg); }
}

/* Register button (on login page) */
.container .btn-register {
    background: linear-gradient(90deg, #0984e3, #74b9ff);
    background-size: 200% 100%;
    animation: spinPulseBlue 3s ease infinite;
}

.container .btn-register:hover {
    background-position: 100% 50%;
    transform: scale(1.1) rotate(2deg);
    box-shadow: 0 10px 25px rgba(9, 132, 227, 0.5);
}

@keyframes spinPulseBlue {
    0% { box-shadow: 0 0 0 0 rgba(9, 132, 227, 0.5); transform: rotate(0deg); }
    50% { box-shadow: 0 0 0 12px rgba(9, 132, 227, 0); transform: rotate(3deg); }
    100% { box-shadow: 0 0 0 0 rgba(9, 132, 227, 0); transform: rotate(0deg); }
}

/* Register page button */
.form-container button {
    background: linear-gradient(90deg, #6c5ce7, #a29bfe);
    background-size: 200% 100%;
    animation: spinPulsePurple 3s ease infinite;
}

.form-container button:hover {
    background-position: 100% 50%;
    transform: scale(1.1) rotate(2deg);
    box-shadow: 0 10px 25px rgba(108, 92, 231, 0.5);
}

@keyframes spinPulsePurple {
    0% { box-shadow: 0 0 0 0 rgba(108, 92, 231, 0.5); transform: rotate(0deg); }
    50% { box-shadow: 0 0 0 12px rgba(108, 92, 231, 0); transform: rotate(3deg); }
    100% { box-shadow: 0 0 0 0 rgba(108, 92, 231, 0); transform: rotate(0deg); }
}

/* Links */
.btn-link, .btn-account-link, .form-container a {
    color: #00b894;
    font-weight: 700;
    text-decoration: none;
    transition: color 0.4s ease, transform 0.3s ease;
    margin: 0 10px;
}

.container .btn-link:hover, .container .btn-account-link:hover {
    color: #009975;
    transform: translateX(8px);
    text-decoration: underline;
}

.form-container a {
    color: #6c5ce7;
}

.form-container a:hover {
    color: #a29bfe;
    transform: translateX(8px);
    text-decoration: underline;
}

/* Text centering */
.text-center {
    text-align: center;
    margin-top: 20px;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .container, .form-container {
        margin: 20px;
        padding: 30px;
    }
    
    .card-header, .form-container h2 {
        font-size: 2rem;
    }
    
    .form-control, .form-container input, .btn-primary, .form-container button, .container .btn-register {
        padding: 12px;
        font-size: 1.1rem;
    }
}
</style>
@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">{{ __('Login') }}</div>
        <div class="card-body">
            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                <div class="form-group">
                    <label for="email">{{ __('E-Mail Address') }}</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">{{ __('Password') }}</label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">
                            {{ __('Remember Me') }}
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        {{ __('Login') }}
                    </button>
                    <a class="btn btn-register" href="{{ route('register') }}">
                        {{ __('Register') }}
                    </a>
                </div>

                <p class="text-center">
                    @if (Route::has('password.request'))
                        <a class="btn btn-link" href="{{ route('password.request') }}">
                            {{ __('Forgot Your Password?') }}
                        </a>
                    @endif
                    <a class="btn btn-account-link" href="{{ route('register') }}">
                        {{ __('Don\'t have an account?') }}
                    </a>
                </p>
            </form>
        </div>
    </div>
</div>
@endsection