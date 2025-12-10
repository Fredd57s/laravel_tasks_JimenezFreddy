@extends('layouts.app')

@section('title', 'Editar Tarea')

@section('content')
<h2>Editar Tarea</h2>

<form action="{{ route('tasks.update', $task->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Título</label><br>
    <input type="text" name="title" value="{{ old('title', $task->title) }}" required><br>
    @error('title')
        <small style="color:red;">{{ $message }}</small><br>
    @enderror
    <br>

    <label>Descripción</label><br>
    <textarea name="description">{{ old('description', $task->description) }}</textarea><br>
    @error('description')
        <small style="color:red;">{{ $message }}</small><br>
    @enderror
    <br>

    <label>Fecha límite</label><br>
    <input type="date" name="due_date" value="{{ old('due_date', $task->due_date) }}"><br>
    @error('due_date')
        <small style="color:red;">{{ $message }}</small><br>
    @enderror
    <br>

    <label>Completada</label>
    <input type="checkbox" name="is_done" value="1" {{ old('is_done', $task->is_done) ? 'checked' : '' }}>
    <br><br>

    <button type="submit">Actualizar</button>
</form>
@endsection
