@extends('layouts.app')

@section('title', 'Crear Tarea')

@section('content')
    <div class="card-form">
        <h1 class="mb-4 text-center">Crear Nueva Tarea</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf 

            <div class="mb-3">
                <label for="title" class="form-label">Título:</label>
                <input type="text" id="title" name="title" class="form-control" value="{{ old('title') }}" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Descripción:</label>
                <textarea id="description" name="description" class="form-control">{{ old('description') }}</textarea>
            </div>

            <div class="mb-3">
                <label for="due_date" class="form-label">Fecha Límite:</label>
                <input type="date" id="due_date" name="due_date" class="form-control" value="{{ old('due_date') }}">
            </div>

            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-primary btn-lg">Guardar Tarea</button>
            </div>
        </form>
        
        <hr>
        <div class="text-center">
            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Volver a la Lista</a>
        </div>
    </div>
@endsection