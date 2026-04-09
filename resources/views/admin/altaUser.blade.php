@extends('adminlte::page')

@section('title', 'Alta de Usuario')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('assets/css/panelAdmin.css') }}">
@endsection

@section('content_header')
    <h1 class="text-center mt-5" style="color:#174262;">
        <i class="fas fa-user-plus"></i> Alta de Usuario
    </h1>
@endsection

@section('content')
    @include('admin.darkmode-toggle')
    <div class="row justify-content-center mt-5">
        <div class="col-md-9">
            <div class="card card-outline card-primary shadow-sm" style="border-top:10px solid #174262;">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-id-card"></i> Datos del usuario
                    </h3>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('admin.store') }}" method="POST">
                        @csrf

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label class="font-weight-normal"><i class="fas fa-user"></i> Nombre</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                                @error('name')
                                    <small class="text-danger d-block mt-2">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label class="font-weight-normal"><i class="fas fa-user-tag"></i> Apellidos</label>
                                <input type="text" name="surname" class="form-control" value="{{ old('surname') }}" required>
                                @error('surname')
                                    <small class="text-danger d-block mt-2">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-normal"><i class="fas fa-envelope"></i> Correo Electrónico</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                            @error('email')
                                <small class="text-danger d-block mt-2">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="font-weight-normal"><i class="fas fa-building"></i> Departamento</label>
                            <select name="department" class="form-control">
                                <option value="DSW">DSW</option>
                                <option value="DEW">DEW</option>
                            </select>
                            @error('department')
                                <small class="text-danger d-block mt-2">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="font-weight-normal"><i class="fas fa-user-shield"></i> Rol</label>
                            <select name="role" class="form-control">
                                <option value="usuario">Usuario</option>
                                <option value="admin">Administrador</option>
                            </select>
                            @error('role')
                                <small class="text-danger d-block mt-2">{{ $message }}</small>
                            @enderror
                        </div>

                        <hr>

                        <div class="text-right">
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="fas fa-save"></i> Guardar
                            </button>
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times"></i> Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
