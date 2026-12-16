@extends('layouts.landingpage')

@section('title', 'Iniciar Sesión - Sistema de Inmuebles')

@section('content')
<div class="min-vh-100 d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="main-container">
                    <!-- Header -->
                    <div class="welcome-header">
                        <div class="text-center py-4">
                            <i class="fas fa-lock fa-3x mb-3"></i>
                            <h2 class="h3 mb-0">Recuperar contraseña</h2>
                            <p class="mb-0 opacity-75">Introduzca su correo electronico</p>
                        </div>
                    </div>


                    <!-- Login Form -->
                    <div class="p-4">
                        <form method="POST" action="{{ route('password.email') }}">
                            @csrf

                            <!-- Email -->
                            <div class="mb-4">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope me-2"></i>Email
                                </label>
                                <input type="email"
                                    class="form-control form-control-lg @error('email') is-invalid @enderror"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="Ingresa tu email"
                                    required>
                                @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                               
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid mb-4">
                                <button type="submit" class="btn btn-custom btn-lg">
                                    <i class="fas fa-sign-in-alt me-2"></i>
                                    Enviar enlace de restablecimiento
                                </button>
                            </div>
                        </form>

                        <div class="d-flex justify-content-between mt-3">
                            <div>
                                <a href="{{ route('home') }}" class="text-muted text-decoration-none">
                                    <i class="fas fa-arrow-left me-2"></i>
                                    Volver al inicio
                                </a>
                            </div>
                            <div>
                                <a href="{{ route('login') }}" class="text-muted text-decoration-none">
                                    Iniciar sesión
                                    <i class="fas fa-arrow-right ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="text-center py-3">  
                        <p class="mb-0 text-muted">
                            @if(isset($status))
                                <div class="alert alert-info">
                                    {{ $status }}
                                </div>
                            @endif
                            @if(session('errors') && session('errors')->has('token'))
                                <div class="alert alert-info">
                                    {{ session('errors')->first('token') }}
                                </div>
                            @endif
                        </p>
                    </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('styles')
<style>
    .form-control:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 0.2rem rgba(154, 128, 96, 0.25);
    }

    .input-group-text {
        background-color: var(--surface-2);
        border-color: var(--line);
    }

    .alert-info {
        background: var(--surface-2);
        border: 1px solid rgba(154, 128, 96, 0.2);
        border-radius: var(--radius);
    }

    @media (max-width: 768px) {
        .main-container {
            margin: 1rem;
            border-radius: var(--radius);
        }
    }
</style>
@endsection

@section('scripts')
<script>
    function togglePassword() {
        const passwordField = document.getElementById('password');
        const toggleIcon = document.getElementById('toggleIcon');

        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordField.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }

    // Auto-fill demo credentials
    $(document).ready(function() {
        $('.alert-info').on('click', function() {
            $('#password').val('admin123');
        });
    });
</script>
@endsection