@extends('adminlte::page')

@section('title', __('menu.Editar Usuario'))

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('assets/css/panelAdmin.css') }}">
@endsection

@section('content_header')
    <div class="d-flex align-items-center mb-4">
        <a href="{{ url('admin/listUser') }}" class="btn btn-link text-muted mr-3">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="m-0 text-dark">{{ __('menu.Editar Usuario') }}</h1>
    </div>
@endsection

@section('content')
    @include('admin.darkmode-toggle')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">{{ __('menu.Modificar Información') }}</h3>
                </div>

                <div class="card-body">
                    {{-- Mensajes de error --}}
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm mb-4">
                            <i class="fas fa-exclamation-circle mr-2"></i> {{ __('menu.Por favor, corrige los errores.') }}
                        </div>
                    @endif

                    {{-- Mensajes de éxito --}}
                    @if (session('success'))
                        <div class="alert alert-success border-0 shadow-sm mb-4">
                            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('admin.updateUser', $user->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-muted small font-weight-bold uppercase">{{ __('menu.Nombre') }}</label>
                                    <input type="text" name="name" class="form-control form-control-lg bg-light border-0" value="{{ old('name', $user->name) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-muted small font-weight-bold uppercase">{{ __('menu.Apellidos') }}</label>
                                    <input type="text" name="surname" class="form-control form-control-lg bg-light border-0" value="{{ old('surname', $user->surname) }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-3">
                            <label class="text-muted small font-weight-bold uppercase">{{ __('menu.Correo Electrónico') }}</label>
                            <input type="email" name="email" class="form-control form-control-lg bg-light border-0" value="{{ old('email', $user->email) }}" required>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-muted small font-weight-bold uppercase">{{ __('menu.Departamento') }}</label>
                                    <select name="department" class="form-control form-control-lg bg-light border-0">
                                        <option value="DSW" {{ old('department', $user->department) == 'DSW' ? 'selected' : '' }}>{{ __('menu.DSW') }}</option>
                                        <option value="DEW" {{ old('department', $user->department) == 'DEW' ? 'selected' : '' }}>{{ __('menu.DEW') }}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-muted small font-weight-bold uppercase">{{ __('menu.Rol de Usuario') }}</label>
                                    <select name="role" class="form-control form-control-lg bg-light border-0">
                                        <option value="usuario" {{ old('role', $user->role) == 'usuario' ? 'selected' : '' }}>{{ __('menu.Usuario Estándar') }}</option>
                                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>{{ __('menu.Administrador') }}</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 d-flex justify-content-end">
                            <a href="{{ url('admin/listUser') }}" class="btn btn-link text-muted mr-3">{{ __('menu.Cancelar') }}</a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save mr-2"></i> {{ __('menu.Guardar Cambios') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
