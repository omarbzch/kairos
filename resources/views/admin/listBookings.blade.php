@extends('adminlte::page')

@section('title', 'Reservas')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('assets/css/panelAdmin.css') }}">
@endsection

@section('content_header')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h1 class="m-0 text-dark">
            <i class="fas fa-calendar-alt mr-2 text-primary"></i> Reservas
        </h1>
        <a href="{{ route('admin.altaBooking') }}" class="btn btn-primary">
            <i class="fas fa-plus mr-2"></i> Nueva Reserva
        </a>
    </div>
@endsection

@section('content')
    @include('admin.darkmode-toggle')

    <div class="row justify-content-center">
        <div class="col-12">
            @if (session('success'))
                <div class="alert alert-success border-0 shadow-sm mb-4" role="alert">
                    <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger border-0 shadow-sm mb-4" role="alert">
                    <i class="fas fa-exclamation-triangle mr-2"></i> {{ session('error') }}
                </div>
            @endif

            <div class="card card-outline card-primary">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th class="pl-4">Título</th>
                                    <th>Usuario</th>
                                    <th>Recurso</th>
                                    <th>Inicio</th>
                                    <th>Fin</th>
                                    <th class="text-right pr-4">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($bookings as $booking)
                                    <tr>
                                        <td class="pl-4">
                                            <div>
                                                <div class="font-weight-bold text-dark">{{ $booking->title }}</div>
                                                <small class="text-muted">ID: #{{ $booking->id }}</small>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <span>{{ $booking->user->name }} {{ $booking->user->surname }}</span>
                                        </td>
                                        <td class="align-middle">
                                            <span class="badge" style="background-color: #8b5cf6; color: #fff; padding: 0.5em 0.8em;">
                                                {{ $booking->resource->nombreRecurso }}
                                            </span>
                                        </td>
                                        <td class="align-middle text-muted">
                                            {{ date('d/m/Y H:i', strtotime($booking->start)) }}
                                        </td>
                                        <td class="align-middle text-muted">
                                            {{ date('d/m/Y H:i', strtotime($booking->end)) }}
                                        </td>
                                        <td class="text-right pr-4 align-middle">
                                            <a href="{{ route('admin.editBooking', $booking) }}" class="btn btn-sm btn-warning mr-1" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.destroyBooking', $booking) }}" method="POST" style="display: inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de que deseas eliminar esta reserva?')" title="Eliminar">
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
