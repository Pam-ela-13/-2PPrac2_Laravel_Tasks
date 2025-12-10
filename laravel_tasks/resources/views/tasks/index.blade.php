@extends('layouts.app') 

@section('title', 'Listado de Tareas')

@section('content')
    <h1 class="mb-4 text-center">Laravel - Tasks</h1>
    <p class="text-center text-muted mb-5">Lista completa de tareas </p>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    <div class="mb-4 text-end">
        <a href="{{ route('tasks.create') }}" class="btn btn-primary btn-lg">
            Crear Nueva Tarea
        </a>
    </div>
    
    @if ($tasks->isEmpty())
        <div class="alert alert-info text-center" role="alert">
            No hay tareas registradas.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Descripción</th>
                        <th>Estado</th>
                        <th>Fecha Límite</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tasks as $task)
                    <tr>
                        <td>{{ $task->id }}</td>
                        <td>{{ $task->title }}</td>
                        <td>{{ Str::limit($task->description, 50) }}</td> 
                        
                        <td>
                            @if ($task->is_done)
                                <span class="badge bg-success">Completada</span>
                            @else
                                <span class="badge bg-warning text-dark">Pendiente</span>
                            @endif
                        </td>
                        
                        <td>
                            {{ $task->due_date ? date('d/m/Y', strtotime($task->due_date)) : 'N/A' }}
                        </td>
                        
                        <td class="text-nowrap">
                            <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-sm btn-outline-secondary me-2">Editar</a> 
                            
                            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        onclick="return confirm('¿Estás seguro de que deseas eliminar la tarea: {{ $task->title }}?')"
                                        class="btn btn-sm btn-danger">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection