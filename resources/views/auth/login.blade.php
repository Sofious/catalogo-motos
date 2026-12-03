@extends('repuesto.base')

@section('titulo', 'Iniciar sesión')

@section('contenido')
    <div class="row justify-content-center py-3 py-md-5">
        <div class="col-12 col-md-8 col-lg-5 col-xl-4">
            <div class="card card-cm border-0 login-card shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <span class="brand-icon login-brand mx-auto mb-3"><i class="bi bi-shield-lock"></i></span>
                        <h1 class="h4 fw-bold mb-1">Iniciar sesión</h1>
                        <p class="text-muted small mb-0">Accede para administrar el catálogo de repuestos.</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger d-flex gap-2" role="alert">
                            <i class="bi bi-exclamation-triangle-fill mt-1"></i>
                            <div>
                                <ul class="mb-0 ps-3 small">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('login.attempt') }}" method="POST" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Correo electrónico</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email"
                                       id="email"
                                       name="email"
                                       value="{{ old('email') }}"
                                       class="form-control @error('email') is-invalid @enderror"
                                       placeholder="tu@correo.com"
                                       autocomplete="email"
                                       autofocus
                                       required>
                            </div>
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password"
                                       id="password"
                                       name="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="••••••••"
                                       autocomplete="current-password"
                                       required>
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember">
                            <label class="form-check-label small" for="remember">Mantener sesión iniciada</label>
                        </div>

                        <button type="submit" class="btn btn-cm w-100 py-2 fw-semibold">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Entrar
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <a href="{{ route('repuesto.index') }}" class="small text-decoration-none text-muted">
                            <i class="bi bi-arrow-left me-1"></i> Volver al catálogo
                        </a>
                    </div>
                </div>
            </div>

            <p class="text-center text-muted small mt-3 mb-0">
                <i class="bi bi-info-circle me-1"></i>
                Solo los usuarios autorizados pueden crear, editar o eliminar repuestos.
            </p>
        </div>
    </div>
@endsection
