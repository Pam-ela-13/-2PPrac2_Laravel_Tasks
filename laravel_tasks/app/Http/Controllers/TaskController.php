<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    //
    public function index(){
        // Recuperar todas las tareas de la base de datos
        $tasks = Task::all();

        // Pasar las tareas a la vista index.blade.php
        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        // Retorna la vista con el formulario
        return view('tasks.create');
    }

    /**
     * Almacena una nueva tarea en la base de datos.
     */
    public function store(Request $request)    {
        
        $request->validate([
            'title' => 'required|min:3', 
            'due_date' => 'nullable|date|after_or_equal:today', 
            
        ]);

       
        $task = new Task(); 

        $task->title = $request->input('title');
        $task->description = $request->input('description');
        $task->due_date = $request->input('due_date');

        // La tarea se crea como Pendiente por defecto.
        $task->is_done = false; 

        $task->save(); 

        // Redirigir al listado de tareas
        return redirect()->route('tasks.index')->with('success', 'Tarea creada exitosamente.');
    }

    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    /**
     * Actualiza la tarea en la base de datos.
     */
    public function update(Request $request, Task $task){
        
        $request->validate([
            'title' => 'required|min:3', 
            'due_date' => 'nullable|date|after_or_equal:today', 
        ]);

        
        $task->title = $request->input('title');
        $task->description = $request->input('description');
        $task->due_date = $request->input('due_date');

        
        $task->is_done = $request->has('is_done');

        $task->save(); 

        // Redirigir al listado
        return redirect()->route('tasks.index')->with('success', 'Tarea actualizada exitosamente.');
    }

    /**
     * Elimina la tarea especificada de la base de datos.
     */
    public function destroy(Task $task)
    {
        // Usamos el método delete() del modelo para eliminar el registro.
        $task->delete();

        // Redirigir al listado de tareas
        return redirect()->route('tasks.index')->with('success', 'Tarea eliminada exitosamente.');
    }

}
