@extends('layouts.app')

@section('title', 'Editar Tarea')

@section('content')
    <div class="card-form">
        <h1 class="mb-4 text-center">Editar Tarea: {{ $task->title }}</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('tasks.update', $task->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="title" class="form-label">Título:</label>
                <input type="text" id="title" name="title" class="form-control" 
                       value="{{ old('title', $task->title) }}" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Descripción:</label>
                <textarea id="description" name="description" class="form-control">{{ old('description', $task->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label for="due_date" class="form-label">Fecha Límite:</label>
                <input type="date" id="due_date" name="due_date" class="form-control" 
                       value="{{ old('due_date', $task->due_date) }}">
            </div>

            <div class="form-check mb-4">
                <input type="checkbox" id="is_done" name="is_done" value="1" class="form-check-input" 
                       {{ old('is_done', $task->is_done) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_done">Tarea Completada?</label>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-success btn-lg">Actualizar Tarea</button>
            </div>
        </form>
        
        <hr>
        <div class="text-center">
            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Volver a la Lista</a>
        </div>
    </div>
@endsection