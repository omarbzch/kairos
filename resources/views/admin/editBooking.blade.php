@extends('adminlte::page')

@section('title', __('menu.Editar Reserva'))

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('assets/css/panelAdmin.css') }}">
@endsection

@section('content_header')
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('admin.listBookings') }}" class="btn btn-link text-muted mr-3">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="m-0 text-dark">{{ __('menu.Editar Reserva') }}</h1>
    </div>
@endsection

@section('content')
    @include('admin.darkmode-toggle')

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">{{ __('menu.Detalles de la Reserva') }}</h3>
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

                    <form action="{{ route('admin.updateBooking', $booking->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-group mb-4">
                            <label>{{ __('menu.Título') }}</label>
                            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $booking->title) }}" placeholder="{{ __('menu.Título') }}">
                            @error('title')
                                <small class="text-danger d-block mt-2">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ __('menu.Usuario') }}</label>
                                    <select name="user_id" id="user_id" class="form-control @error('user_id') is-invalid @enderror">
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}" {{ old('user_id', $booking->user_id) == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }} {{ $user->surname }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('user_id')
                                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ __('menu.Recurso') }}</label>
                                    <select name="resource_id" id="resource_id" class="form-control @error('resource_id') is-invalid @enderror">
                                        @foreach($resources as $resource)
                                            <option value="{{ $resource->id }}" {{ old('resource_id', $booking->resource_id) == $resource->id ? 'selected' : '' }}>
                                                {{ $resource->nombreRecurso }} ({{ __('menu.' . $resource->tipoRecurso) }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('resource_id')
                                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ __('menu.Fecha') }}</label>
                                    <input type="date" name="date" id="date" class="form-control @error('date') is-invalid @enderror" value="{{ old('date', date('Y-m-d', strtotime($booking->start))) }}">
                                    @error('date')
                                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ __('menu.Cantidad') }}</label>
                                    <input type="number" name="quantity" id="quantity" class="form-control @error('quantity') is-invalid @enderror" value="{{ old('quantity', $booking->quantity) }}" min="1">
                                    @error('quantity')
                                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                @php 
                                    $currentStart = old('start_time', date('H:i', strtotime($booking->start)));
                                @endphp
                                @include('admin.partials.time-picker', [
                                    'id' => 'start_time',
                                    'name' => 'start_time',
                                    'value' => $currentStart,
                                    'label' => __('menu.Hora de Inicio')
                                ])
                                @error('start_time')
                                    <small class="text-danger d-block mt-2">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                @php 
                                    $currentEnd = old('end_time', date('H:i', strtotime($booking->end)));
                                @endphp
                                @include('admin.partials.time-picker', [
                                    'id' => 'end_time',
                                    'name' => 'end_time',
                                    'value' => $currentEnd,
                                    'label' => __('menu.Hora de Fin')
                                ])
                                @error('end_time')
                                    <small class="text-danger d-block mt-2">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-5 d-flex justify-content-end gap-3">
                            <a href="{{ route('admin.listBookings') }}" class="btn btn-secondary px-4 mr-2">{{ __('menu.Cancelar') }}</a>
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
