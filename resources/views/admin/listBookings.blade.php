@extends('adminlte::page')

@section('title', __('menu.Reservas'))

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('assets/css/panelAdmin.css') }}">
@endsection

@section('content_header')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h1 class="m-0 text-dark">
            <i class="fas fa-calendar-alt mr-2 text-primary"></i> {{ __('menu.Reservas') }}
        </h1>
        <a href="{{ route('admin.altaBooking') }}" class="btn btn-primary">
            <i class="fas fa-plus mr-2"></i> {{ __('menu.Nueva Reserva') }}
        </a>
    </div>
@endsection

@section('content')
    @include('admin.darkmode-toggle')

    <div class="row justify-content-center">
        <div class="col-12">
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    <i class="fas fa-check-circle"></i> 
                    <span>{{ session('success') }}</span>
                </div>
            @endif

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
                                    <th class="pl-4">{{ __('menu.Título') }}</th>
                                    <th>{{ __('menu.Usuario') }}</th>
                                    <th>{{ __('menu.Recurso') }}</th>
                                    <th>{{ __('menu.Cantidad') }}</th>
                                    <th>{{ __('menu.Inicio') }}</th>
                                    <th>{{ __('menu.Fin') }}</th>
                                    <th class="text-right pr-4">{{ __('menu.Acciones') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($bookings as $booking)
                                    <tr>
                                        <td class="pl-4 align-middle">
                                            <div>
                                                <div class="font-weight-bold text-dark">{{ $booking->title }}</div>
                                                <small class="text-muted">ID: #{{ $booking->id }}</small>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <span>{{ $booking->user->name ?? 'N/A' }} {{ $booking->user->surname ?? '' }}</span>
                                        </td>
                                        <td class="align-middle">
                                            <span class="badge" style="background-color: #8b5cf6; color: #fff; padding: 0.5em 0.8em;">
                                                {{ $booking->resource->nombreRecurso ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td class="align-middle">
                                            <span class="badge badge-info">{{ $booking->quantity }} {{ __('menu.unidades') }}</span>
                                        </td>
                                        <td class="align-middle text-muted">
                                            {{ $booking->start ? $booking->start->format('d/m/Y H:i') : 'N/A' }}
                                        </td>
                                        <td class="align-middle text-muted">
                                            {{ $booking->end ? $booking->end->format('d/m/Y H:i') : 'N/A' }}
                                        </td>
                                        <td class="text-right pr-4 align-middle">
                                            <a href="{{ route('admin.editBooking', $booking) }}" class="btn btn-sm btn-warning mr-1" title="{{ __('menu.Editar') }}">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.destroyBooking', $booking) }}" method="POST" style="display: inline-block;" class="delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-sm btn-danger" title="{{ __('menu.Eliminar') }}" onclick="confirmDelete(this, '{{ __('menu.¿Estás seguro de que deseas eliminar esta reserva?') }}')">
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

@section('js')
    <script>
        function confirmDelete(button, message) {
            const isDark = document.body.classList.contains('dark-mode') || document.documentElement.classList.contains('dark');
            
            Swal.fire({
                title: '{{ __('menu.¿Estás seguro?') }}',
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: isDark ? '#334155' : '#64748b',
                confirmButtonText: '{{ __('menu.Sí, eliminar') }}',
                cancelButtonText: '{{ __('menu.Cancelar') }}',
                reverseButtons: true,
                background: isDark ? '#0f172a' : '#ffffff',
                color: isDark ? '#f1f5f9' : '#1e293b',
                iconColor: '#f59e0b',
                customClass: {
                    popup: 'swal-custom-popup',
                    confirmButton: 'swal-custom-confirm',
                    cancelButton: 'swal-custom-cancel'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    button.closest('form').submit();
                }
            });
        }
    </script>
@endsection
