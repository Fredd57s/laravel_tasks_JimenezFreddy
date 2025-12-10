@extends('layouts.app')

@section('title', 'Listado de Tareas')

@section('content')
<h2>Listado de Tareas</h2>

@if (session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<table>
    <thead>
        <tr>
            <th>Título</th>
            <th>Descripción</th>
            <th>Fecha límite</th>
            <th>Completada</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($tasks as $task)
        <tr>
            <td>{{ $task->title }}</td>
            <td>{{ $task->description }}</td>
            <td>{{ $task->due_date }}</td>
            <td>
                <span class="status-text">{{ $task->is_done ? 'Sí' : 'No' }}</span>
            </td>

            <td>
                <button class="btn btn-warning toggle-status-btn" data-id="{{ $task->id }}">
                    {{ $task->is_done ? 'Desmarcar' : 'Completar' }}
                </button>

                <a class="btn" href="{{ route('tasks.edit', $task->id) }}">Editar</a>

                <button 
                    class="btn btn-danger delete-btn"
                    data-action="{{ route('tasks.destroy', $task->id) }}">
                    Eliminar
                </button>

            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection

<script>
document.addEventListener('DOMContentLoaded', function () {

    const csrf = "{{ csrf_token() }}";

    document.querySelectorAll('.toggle-status-btn').forEach(btn => {
        btn.addEventListener('click', function () {

            const id = this.dataset.id;
            const row = this.closest('tr');
            const statusText = row.querySelector('.status-text');
            const button = this;

            fetch(`/tasks/${id}/toggle`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'Content-Type': 'application/json'
                },
            })
            .then(res => res.json())
            .then(data => {

                if (data.success) {
                    statusText.textContent = data.is_done ? 'Sí' : 'No';

                    button.textContent = data.is_done ? 'Desmarcar' : 'Completar';

                    row.style.backgroundColor = data.is_done ? '#d4ffd4' : '#ffd4d4';
                    setTimeout(() => row.style.backgroundColor = 'transparent', 450);
                }

            })
            .catch(err => console.error(err));

        });
    });

});
</script>
