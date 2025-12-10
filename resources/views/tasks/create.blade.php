@extends('layouts.app')

@section('title', 'Crear Tarea')

@section('content')
<h2>Crear Tarea</h2>

<form action="{{ route('tasks.store') }}" method="POST">
    @csrf

    <label>Título</label><br>
    <input type="text" name="title" value="{{ old('title') }}" required><br>
    @error('title')
        <small style="color:red;">{{ $message }}</small><br>
    @enderror
    <br>

    <label>Descripción</label><br>
    <textarea name="description">{{ old('description') }}</textarea><br>
    @error('description')
        <small style="color:red;">{{ $message }}</small><br>
    @enderror
    <br>

    <label>Fecha límite</label><br>
    <input type="date" name="due_date" value="{{ old('due_date') }}"><br>
    @error('due_date')
        <small style="color:red;">{{ $message }}</small><br>
    @enderror
    <br>

    <label>¿Completada?</label>
    <input type="checkbox" name="is_done" value="1" {{ old('is_done') ? 'checked' : '' }}>
    <br><br>

    <button type="submit">Guardar</button>
</form>
@endsection
