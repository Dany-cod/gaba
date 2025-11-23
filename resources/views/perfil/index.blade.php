@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row g-4">
        <!-- Información del Usuario -->
        <div class="col-12 col-lg-5">
            <div class="card elevated-card border-0 h-100">
                <div class="card-header bg-gradient-primary text-white">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-person-circle fs-4 me-2"></i>
                        <h2 class="h5 mb-0">Mis datos</h2>
                    </div>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="avatar-circle mx-auto mb-3">
                            <i class="bi bi-person-fill fs-1 text-primary"></i>
                        </div>
                        <h5 class="mb-1">{{ $usuario->name }}</h5>
                        <p class="text-muted mb-0">{{ $usuario->email }}</p>
                        @if($usuario->hasRole('admin'))
                            <span class="badge bg-danger mt-2">Administrador</span>
                        @elseif($usuario->empleado)
                            <span class="badge bg-info mt-2">Empleado</span>
                        @endif
                    </div>

                    <hr>

                    <dl class="row mb-0">
                        <dt class="col-sm-5 fw-semibold">Nombre completo</dt>
                        <dd class="col-sm-7 mb-3">{{ $usuario->name }}</dd>

                        <dt class="col-sm-5 fw-semibold">Correo electrónico</dt>
                        <dd class="col-sm-7 mb-3">{{ $usuario->email }}</dd>

                        <dt class="col-sm-5 fw-semibold">Estado</dt>
                        <dd class="col-sm-7 mb-3">
                            <span class="badge bg-success">Activo</span>
                        </dd>

                        @if($usuario->empleado)
                            <dt class="col-sm-5 fw-semibold">Código empleado</dt>
                            <dd class="col-sm-7 mb-3">{{ $usuario->empleado->codigo_empleado }}</dd>

                            <dt class="col-sm-5 fw-semibold">Departamento</dt>
                            <dd class="col-sm-7 mb-3">{{ optional($usuario->empleado->departamento)->nombre ?? 'Sin asignar' }}</dd>

                            <dt class="col-sm-5 fw-semibold">Puesto</dt>
                            <dd class="col-sm-7 mb-3">{{ optional($usuario->empleado->puesto)->nombre ?? 'Sin asignar' }}</dd>

                            <dt class="col-sm-5 fw-semibold">Supervisor</dt>
                            <dd class="col-sm-7">{{ optional($usuario->empleado->supervisor)->nombres ? optional($usuario->empleado->supervisor)->nombres . ' ' . optional($usuario->empleado->supervisor)->apellidos : 'Sin asignar' }}</dd>
                        @endif
                    </dl>
                </div>
            </div>
        </div>

        <!-- Cambio de Contraseña -->
        <div class="col-12 col-lg-7">
            <div class="card elevated-card border-0 h-100">
                <div class="card-header bg-gradient-warning text-white">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-shield-lock fs-4 me-2"></i>
                        <h2 class="h5 mb-0">Cambiar contraseña</h2>
                    </div>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-4">
                        Para mantener tu cuenta segura, cambia tu contraseña regularmente.
                        Asegúrate de usar una contraseña fuerte con al menos 8 caracteres.
                    </p>

                    <form method="POST" action="{{ route('perfil.actualizar-password') }}" class="row g-3" id="form-cambiar-password">
                        @csrf

                        <div class="col-12">
                            <label for="password_actual" class="form-label fw-semibold">
                                <i class="bi bi-key me-1"></i>Contraseña actual
                            </label>
                            <div class="input-group">
                                <input type="password" name="password_actual" id="password_actual"
                                       class="form-control @error('password_actual') is-invalid @enderror"
                                       placeholder="Ingresa tu contraseña actual" required>
                                <button class="btn btn-outline-secondary" type="button" id="toggle-password-actual">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            @error('password_actual')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="password_nuevo" class="form-label fw-semibold">
                                <i class="bi bi-lock me-1"></i>Nueva contraseña
                            </label>
                            <div class="input-group">
                                <input type="password" name="password_nuevo" id="password_nuevo"
                                       class="form-control @error('password_nuevo') is-invalid @enderror"
                                       placeholder="Nueva contraseña" required>
                                <button class="btn btn-outline-secondary" type="button" id="toggle-password-nuevo">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <div class="form-text">
                                Mínimo 8 caracteres, incluye mayúsculas, minúsculas y números
                            </div>
                            @error('password_nuevo')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="password_nuevo_confirmation" class="form-label fw-semibold">
                                <i class="bi bi-lock-fill me-1"></i>Confirmar contraseña
                            </label>
                            <div class="input-group">
                                <input type="password" name="password_nuevo_confirmation" id="password_nuevo_confirmation"
                                       class="form-control" placeholder="Confirma la nueva contraseña" required>
                                <button class="btn btn-outline-secondary" type="button" id="toggle-password-confirm">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="progress mb-3" style="height: 6px;">
                                <div class="progress-bar" id="password-strength" role="progressbar" style="width: 0%"></div>
                            </div>
                            <small class="text-muted" id="password-strength-text">La contraseña debe tener al menos 8 caracteres</small>
                        </div>

                        <div class="col-12 text-end">
                            <button type="button" class="btn btn-secondary me-2" onclick="resetForm()">
                                <i class="bi bi-x-circle me-1"></i>Cancelar
                            </button>
                            <button type="submit" class="btn btn-primary" id="btn-submit">
                                <i class="bi bi-check-circle me-1"></i>Actualizar contraseña
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.avatar-circle {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}

.elevated-card {
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.elevated-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.bg-gradient-warning {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

.input-group .btn {
    border-left: none;
}

.input-group .form-control:focus + .btn,
.input-group .btn:focus {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle password visibility
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);
        const icon = button.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }

    document.getElementById('toggle-password-actual').addEventListener('click', function() {
        togglePassword('password_actual', this);
    });

    document.getElementById('toggle-password-nuevo').addEventListener('click', function() {
        togglePassword('password_nuevo', this);
    });

    document.getElementById('toggle-password-confirm').addEventListener('click', function() {
        togglePassword('password_nuevo_confirmation', this);
    });

    // Password strength indicator
    const passwordInput = document.getElementById('password_nuevo');
    const strengthBar = document.getElementById('password-strength');
    const strengthText = document.getElementById('password-strength-text');

    passwordInput.addEventListener('input', function() {
        const password = this.value;
        let strength = 0;
        let feedback = [];

        if (password.length >= 8) strength += 25;
        else feedback.push('al menos 8 caracteres');

        if (/[a-z]/.test(password)) strength += 25;
        else feedback.push('una letra minúscula');

        if (/[A-Z]/.test(password)) strength += 25;
        else feedback.push('una letra mayúscula');

        if (/[0-9]/.test(password)) strength += 25;
        else feedback.push('un número');

        strengthBar.style.width = strength + '%';

        if (strength < 25) {
            strengthBar.className = 'progress-bar bg-danger';
            strengthText.textContent = 'Muy débil: ' + feedback.join(', ');
        } else if (strength < 50) {
            strengthBar.className = 'progress-bar bg-warning';
            strengthText.textContent = 'Débil: ' + feedback.join(', ');
        } else if (strength < 75) {
            strengthBar.className = 'progress-bar bg-info';
            strengthText.textContent = 'Buena: ' + feedback.join(', ');
        } else {
            strengthBar.className = 'progress-bar bg-success';
            strengthText.textContent = 'Muy fuerte';
        }
    });

    // Form validation
    const form = document.getElementById('form-cambiar-password');
    form.addEventListener('submit', function(e) {
        const newPassword = document.getElementById('password_nuevo').value;
        const confirmPassword = document.getElementById('password_nuevo_confirmation').value;

        if (newPassword !== confirmPassword) {
            e.preventDefault();
            alert('Las contraseñas no coinciden');
            return false;
        }

        const submitBtn = document.getElementById('btn-submit');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Actualizando...';
    });
});

function resetForm() {
    document.getElementById('form-cambiar-password').reset();
    document.getElementById('password-strength').style.width = '0%';
    document.getElementById('password-strength-text').textContent = 'La contraseña debe tener al menos 8 caracteres';
}
</script>
@endpush

