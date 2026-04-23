@extends('adminlte::page')

@section('title', __('menu.Alta de Usuario'))

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('assets/css/panelAdmin.css') }}">
@endsection

@section('content_header')
    <div class="d-flex align-items-center mb-4">
        <a href="{{ url('admin/listUser') }}" class="btn btn-link text-muted mr-3">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="m-0 text-dark">{{ __('menu.Nuevo Usuario') }}</h1>
    </div>
@endsection

@section('content')
    @include('admin.darkmode-toggle')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">{{ __('menu.Información Personal') }}</h3>
                </div>

                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle"></i> 
                            <div>
                                <strong>{{ __('menu.Por favor, corrige los errores:') }}</strong>
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    <form action="{{ route('admin.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ __('menu.Nombre') }}</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="{{ __('menu.Ej: Juan') }}">
                                    @error('name')
                                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ __('menu.Apellidos') }}</label>
                                    <input type="text" name="surname" class="form-control" value="{{ old('surname') }}" required placeholder="{{ __('menu.Ej: Pérez García') }}">
                                    @error('surname')
                                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-3">
                            <label>{{ __('menu.Correo Electrónico') }}</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="{{ __('menu.usuario@ejemplo.com') }}">
                            @error('email')
                                <small class="text-danger d-block mt-2">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ __('menu.Departamento') }}</label>
                                    <select name="department" class="form-control">
                                        <option value="DSW" {{ old('department') == 'DSW' ? 'selected' : '' }}>{{ __('menu.DSW') }}</option>
                                        <option value="DEW" {{ old('department') == 'DEW' ? 'selected' : '' }}>{{ __('menu.DEW') }}</option>
                                    </select>
                                    @error('department')
                                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ __('menu.Rol de Usuario') }}</label>
                                    <select name="role" class="form-control">
                                        <option value="usuario" {{ old('role') == 'usuario' ? 'selected' : '' }}>{{ __('menu.Usuario Estándar') }}</option>
                                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>{{ __('menu.Administrador') }}</option>
                                    </select>
                                    @error('role')
                                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ __('menu.Contraseña') }}</label>
                                    <div class="position-relative">
                                        <input type="password" name="password" id="password" class="form-control pr-5" required minlength="8" placeholder="{{ __('menu.Contraseña') }}" autocomplete="new-password">
                                        <span class="position-absolute" style="right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; z-index: 10;" onclick="togglePassword('password', 'password-icon')">
                                            <i class="fas fa-eye text-muted" id="password-icon"></i>
                                        </span>
                                    </div>
                                    @error('password')
                                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ __('menu.Confirmar Contraseña') }}</label>
                                    <div class="position-relative">
                                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control pr-5" required minlength="8" placeholder="{{ __('menu.Confirmar Contraseña') }}" autocomplete="new-password">
                                        <span class="position-absolute" style="right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; z-index: 10;" onclick="togglePassword('password_confirmation', 'password-confirm-icon')">
                                            <i class="fas fa-eye text-muted" id="password-confirm-icon"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-5 d-flex justify-content-end gap-3">
                            <a href="{{ route('admin.listUser') }}" class="btn btn-secondary px-4 mr-2">{{ __('menu.Cancelar') }}</a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save mr-2"></i> {{ __('menu.Crear Usuario') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const passwordInput = document.getElementById(inputId);
            const passwordIcon = document.getElementById(iconId);
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordIcon.classList.remove('fa-eye');
                passwordIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                passwordIcon.classList.remove('fa-eye-slash');
                passwordIcon.classList.add('fa-eye');
            }
        }
    </script>
@endsection
