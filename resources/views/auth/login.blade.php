@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header text-center fw-bold fs-5">
                    {{ __('Iniciar Sesión') }}
                </div>

                <div class="card-body p-4">

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">
                                {{ __('Correo Electrónico') }}
                            </label>
                            <div class="col-md-6">
                                <input id="email" type="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    name="email" value="{{ old('email') }}"
                                    required autocomplete="email" autofocus>
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end">
                                {{ __('Contraseña') }}
                            </label>
                            <div class="col-md-6">
                                <input id="password" type="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    name="password" required autocomplete="current-password">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6 offset-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                        name="remember" id="remember"
                                        {{ old('remember') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="remember">
                                        {{ __('Recordarme') }}
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-8 offset-md-4 d-flex align-items-center gap-3">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Ingresar') }}
                                </button>
                                @if (Route::has('password.request'))
                                    <a class="btn btn-link p-0" href="{{ route('password.request') }}">
                                        {{ __('¿Olvidaste tu contraseña?') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>

                    {{-- Separador --}}
                    <div class="d-flex align-items-center my-4">
                        <hr class="flex-grow-1">
                        <span class="mx-3 text-muted small">O continúa con</span>
                        <hr class="flex-grow-1">
                    </div>

                    {{-- Botón Google --}}
                    <div class="d-flex justify-content-center">
                        <a href="{{ route('google.login') }}"
                           class="d-flex align-items-center gap-2"
                           style="background:#fff; border:1px solid #ddd; padding:10px 28px;
                                  border-radius:6px; color:#444; font-weight:500;
                                  text-decoration:none; box-shadow:0 1px 4px rgba(0,0,0,0.15);
                                  transition: box-shadow 0.2s;"
                           onmouseover="this.style.boxShadow='0 3px 8px rgba(0,0,0,0.2)'"
                           onmouseout="this.style.boxShadow='0 1px 4px rgba(0,0,0,0.15)'">
                            <img src="https://www.google.com/favicon.ico" width="20" height="20" alt="Google">
                            <span>Iniciar sesión con Google</span>
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection