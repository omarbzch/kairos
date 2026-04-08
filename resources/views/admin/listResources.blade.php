@extends('adminlte::page')

@section('title', 'Recursos')

@section('content_header')
    <h1 class="text-center mt-5" style="color:#174262;">
        <i class="fas fa-list"></i> Listar Recursos
    </h1>
@endsection

@section('content')
    @include('admin.darkmode-toggle')
    <div class="row justify-content-center mt-2">
        <div class="col-md-10">
            <div class="card card-outline card-primary shadow-sm" style="border-top:10px solid #174262;">
                <div class="card-body">

                    <table class="table table-bordered table-hover">
                        <thead class="thead-light">
                            <tr class="text-center">
                                <th style="width: 80px;">ID</th>
                                <th>Nombre</th>
                                <th>Tipo</th>
                                <th style="width: 120px;">Cantidad Disponible</th>
                                <th>Creación</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody class="text-center">
                            
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
@endsection