<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de libros</title>
</head>
<body>

    <!-- Usar todos los elementos del layout -->    
    @extends('layouts.app')

    <!-- Contenido específico de cada página -->
    @section('content')

    <h1>VER LIBROS</h1>
    <br>

    <div class="d-flex  justify-content-end mb-2">
        <a href="{{ route('libros.create') }}">
            <button class="btn btn-success me-3 mb-3">
                <i class="fa-solid fa-plus"></i>Nuevo libro
            </button>
        </a>

        <form action="{{ route('cerrar') }}" method="post">
            @csrf
            <button class="btn btn-danger me-3 mb-3">
                <i class="fa-solid fa-right-from-bracket"></i> Cerrar sesión
            </button>
        </form>
        <!-- Verificar si la sesión está activa -->
        @if(auth()->user()->is_admin)
        
        <a href="{{ route('admin-dashboard') }}" class="btn btn-secondary me-3 mb-3"><i class="fa-solid fa-user-shield"></i> 
            Panel de administrador
        </a>

        @endif
    </div>
    
    <table class="table table-striped table-hover">
        <thead>
            <th>ID</th>
            <th>NOMBRE</th>
            <th>AUTOR</th>
            <th>EDITORIAL</th>
            <th>PRECIO</th>
            <th>ACCIONES</th>
        </thead>
        <tbody>
            <!-- Ciclo para recorrer los datos del modelo -->
            @foreach ($libros as $libro)
            <tr>
                <!-- nombre de la BD -->
                <td> {{$libro->id }} </td>
                <td> {{$libro->nombre }} </td>
                <td> {{$libro->autor }} </td>
                <td> {{$libro->editorial}} </td>
                <td> {{$libro->precio }} </td>
                <td>
                    <a href="{{ route('libros.edit', $libro) }}">
                        <button class="btn btn-warning"><i class="fa-solid fa-pen-to-square"></i></button>
                    </a>
                    <form action="{{ route('libros.destroy', $libro) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button 
                        class="btn btn-danger"
                        onclick="return confirm('¿ELiminar el registro?')">
                        <i class="fa-solid fa-trash"></i></button>

                    </form>
                </td>
            </tr>

            @endforeach

        </tbody>

    </table>

    @endsection
</body>
</html> 