@extends('adminlte::page')

@section('title', __('menu.Usuarios'))

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('assets/css/panelAdmin.css') }}">
@endsection

@section('content_header')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h1 class="m-0 text-dark">
            <i class="fas fa-users mr-2 text-primary"></i> {{ __('menu.Usuarios') }}
        </h1>
        <a href="{{ url('admin/altaUser') }}" class="btn btn-primary">
            <i class="fas fa-user-plus mr-2"></i> {{ __('menu.Nuevo Usuario') }}
        </a>
    </div>
@endsection

@section('content')
    @include('admin.darkmode-toggle')

    <div class="row justify-content-center">
        <div class="col-12">
            {{-- Mensajes de Éxito --}}
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    <i class="fas fa-check-circle"></i> 
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            {{-- Mensajes de Error --}}
            @if (session('error'))
                <div class="alert alert-danger" role="alert">
                    <i class="fas fa-exclamation-circle"></i> 
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <div class="card card-outline card-primary">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th class="pl-4">{{ __('menu.Usuario') }}</th>
                                    <th>{{ __('menu.Email') }}</th>
                                    <th>{{ __('menu.Departamento') }}</th>
                                    <th>{{ __('menu.Rol') }}</th>
                                    <th class="text-right pr-4">{{ __('menu.Acciones') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                    <tr>
                                        <td class="pl-4">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar bg-light rounded-circle mr-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                    <span class="text-primary font-weight-bold">{{ substr($user->name, 0, 1) }}</span>
                                                </div>
                                                <div>
                                                    <div class="font-weight-bold text-dark">{{ $user->name }} {{ $user->surname }}</div>
                                                    <small class="text-muted">ID: #{{ $user->id }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-middle">{{ $user->email }}</td>
                                        <td class="align-middle">
                                            <span class="badge badge-secondary">{{ __('menu.' . $user->department) }}</span>
                                        </td>
                                        <td class="align-middle">
                                            <span class="badge {{ $user->role === 'admin' ? 'badge-primary' : 'badge-secondary' }}">
                                                {{ __('menu.' . $user->role) }}
                                            </span>
                                        </td>
                                        <td class="text-right pr-4 align-middle">
                                            <a href="{{ route('admin.editUser', $user) }}" class="btn btn-sm btn-warning mr-1" title="{{ __('menu.Editar') }}">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.destroy', $user) }}" method="POST" style="display: inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('{{ __('menu.¿Estás seguro de que deseas eliminar este usuario?') }}')" title="{{ __('menu.Eliminar') }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
