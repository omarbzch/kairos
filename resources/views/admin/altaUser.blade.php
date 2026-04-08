@extends('adminlte::page')

@section('title', 'Alta de Usuario')

@section('content_header')
        <h1 class="text-center mt-5" style="color:#174262;">
            <i class="fas fa-user-plus"></i> Alta de Usuario
        </h1>
@endsection

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-9">
        <div class="card card-outline card-primary shadow-sm"  style="border-top:10px solid #174262;">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-id-card"></i> Datos del usuario
                </h3>
            </div>

            <div class="card-body">

                {{-- Errores --}}
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <strong>Ups!</strong> Revisa los campos.
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Éxito --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('admin.store') }}" method="POST">
                    @csrf

                    <div class="form-row">
                        <div class="form-group col-md-6 ">
                            <label class="font-weight-normal"><i class="fas fa-user"></i> Nombre</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        </div>

                        <div class="form-group col-md-6">
                            <label  class="font-weight-normal"><i class="fas fa-user-tag"></i> Apellidos</label>
                            <input type="text" name="surname" class="form-control" value="{{ old('surname') }}" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label  class="font-weight-normal"><i class="fas fa-envelope"></i> Correo Electrónico</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="font-weight-normal"><i class="fas fa-building"></i> Departamento</label>
                            <select name="department" class="form-control">
                                <option value="DSW" {{ old('department') == 'DSW' ? 'selected' : '' }}>DSW</option>
                                <option value="DEW" {{ old('department') == 'DEW' ? 'selected' : '' }}>DEW</option>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="font-weight-normal"><i class="fas fa-user-shield"></i> Rol</label>
                            <select name="role" class="form-control">
                                <option value="usuario" {{ old('role') == 'usuario' ? 'selected' : '' }}>Usuario</option>
                                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrador</option>
                            </select>
                        </div>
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
