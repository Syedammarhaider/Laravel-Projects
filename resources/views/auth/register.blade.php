
@extends('layouts.main')

@section('title', 'Register')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
@endsection
<style>
    /* Form container with slide-in animation */
.form-container {
    max-width: 600px;
    margin: 80px auto;
    padding: 40px;
    background: linear-gradient(135deg, #f5f0ff, #ffffff);
    border-radius: 20px;
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.2), 0 0 25px rgba(108, 92, 231, 0.3);
    font-family: 'Montserrat', sans-serif;
    animation: slideIn 1s ease-in-out;
}

@keyframes slideIn {
    0% { transform: translateX(-50px); opacity: 0; }
    100% { transform: translateX(0); opacity: 1; }
}

/* Heading with rotate and glow animation */
.form-container h2 {
    font-size: 2.5rem;
    font-weight: 800;
    color: #6c5ce7;
    text-align: center;
    margin bottoms: 30px;
    animation: rotateGlow 3s ease infinite;
}

@keyframes rotateGlow {
    0% { transform: rotate(0deg); text-shadow: 0 0 10px rgba(108, 92, 231, 0.5); }
    50% { transform: rotate(2deg); text-shadow: 0 0 20px rgba(108, 92, 231, 0.8); }
    100% { transform: rotate(0deg); text-shadow: 0 0 10px rgba(108, 92, 231, 0.5); }
}

/* Alert styling with fade-in */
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

/* Form group with spacing */
.form-group {
    margin-bottom: 25px;
}

/* Input fields with glow and scale */
.form-container input {
    width: 100%;
    padding: 15px;
    border: 2px solid #dfe6e9;
    border-radius: 12px;
    font-size: 1.2rem;
    transition: border-color 0.4s ease, box-shadow 0.4s ease, transform 0.3s ease;
}

.form-container input:focus {
    border-color: #6c5ce7;
    box-shadow: 0 0 15px rgba(108, 92, 231, 0.5);
    transform: scale(1.03);
    outline: none;
}

/* Invalid input with shake animation */
.form-container .is-invalid {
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

.form-container .invalid-feedback {
    color: #ff7675;
    font-size: 1rem;
    margin-top: 8px;
}

/* Register button with vibrant gradient and spin animation */
.form-container button {
    width: 100%;
    background: linear-gradient(90deg, #6c5ce7, #a29bfe);
    background-size: 200% 100%;
    border: none;
    border-radius: 12px;
    padding: 15px;
    font-size: 1.3rem;
    font-weight: 700;
    text-transform: uppercase;
    color: white;
    transition: background 0.4s ease, transform 0.3s ease, box-shadow 0.4s ease;
    animation: spinPulse 3s ease infinite;
}

.form-container button:hover {
    background-position: 100% 50%;
    transform: scale(1.1) rotate(2deg);
    box-shadow: 0 10px 25px rgba(108, 92, 231, 0.5);
}

@keyframes spinPulse {
    0% { box-shadow: 0 0 0 0 rgba(108, 92, 231, 0.5); transform: rotate(0deg); }
    50% { box-shadow: 0 0 0 12px rgba(108, 92, 231, 0); transform: rotate(3deg); }
    100% { box-shadow: 0 0 0 0 rgba(108, 92, 231, 0); transform: rotate(0deg); }
}

/* Login link with slide animation */
.form-container p {
    text-align: center;
    margin-top: 20px;
    font-size: 1.1rem;
    color: #2d3436;
}

.form-container a {
    color: #6c5ce7;
    font-weight: 700;
    text-decoration: none;
    transition: color 0.4s ease, transform 0.3s ease;
}

.form-container a:hover {
    color: #a29bfe;
    transform: translateX(8px);
    text-decoration: underline;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .form-container {
        margin: 20px;
        padding: 30px;
    }
    
    .form-container h2 {
        font-size: 2rem;
    }
    
    .form-container input, .form-container button {
        padding: 12px;
        font-size: 1.1rem;
    }
}
</style>
@section('content')
    <div class="form-container">
        
        <h2>Register</h2>
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        <form action="{{ route('registeruser') }}" id="register-form" method="POST">
            @csrf
            <div class="form-group">
                <input type="text" name="fullname" placeholder="Full Name" id="reg-name" value="{{ old('fullname') }}" class="@error('fullname') is-invalid @enderror" required>
                @error('fullname')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <input type="email" name="email" placeholder="Email" id="reg-email" value="{{ old('email') }}" class="@error('email') is-invalid @enderror" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <input type="password" name="password" placeholder="Password" id="reg-password" class="@error('password') is-invalid @enderror" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <input type="password" name="password_confirmation" placeholder="Confirm Password" id="reg-password-confirm" required>
            </div>
            <button type="submit">Register</button>
        </form>
        <p>Already have an account? <a href="{{ route('login') }}">Login</a></p>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('js/register.js') }}"></script>
@endsection