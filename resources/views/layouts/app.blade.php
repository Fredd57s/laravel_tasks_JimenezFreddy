<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestor de Tareas')</title>

    <style>
        body { 
            font-family: Arial, sans-serif; 
            padding: 20px; 
        }
        header {
            margin-bottom: 20px; 
            }
        nav a { 
            margin-right: 15px; 
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px; 
        }
        th, td { 
            border: 1px solid #ccc; 
            padding: 10px; 
            text-align: left; }
        th { 
            background: #f4f4f4; 
        }

        .btn {
            padding: 6px 12px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            background: #4a76a8;
            color: white;
            text-decoration: none;
        }

        .btn:hover {
            background: #3b5f85;
        }

        .btn-danger {
            background: #c62828;
        }

        .btn-danger:hover {
            background: #a61e1e;
        }

        .btn-warning {
            background: #e0a800;
        }

        .btn-warning:hover {
            background: #c99600;
        }

    </style>
</head>
<body>

<header>
    <h1>Mini Task Manager</h1>    
    <nav>
        <a href="{{ route('tasks.index') }}">Inicio</a>
        <a href="{{ route('tasks.create') }}">Crear tarea</a>
    </nav>

    <hr>
</header>

@yield('content')

<div id="deleteModal" style="
    display:none;
    position:fixed;
    top:0; left:0; width:100%; height:100%;
    background: rgba(0,0,0,0.5);
    justify-content:center;
    align-items:center;">
    
    <div style="background:white; padding:20px; width:300px; border-radius:8px; text-align:center;">
        <h3>Confirmar eliminación</h3>
        <p>¿Deseas eliminar esta tarea?</p>

        <form id="deleteForm" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" style="background:#c62828; color:white; margin-right:10px; padding:6px 12px; border:none; cursor:pointer; border-radius:5px;">
                Eliminar
            </button>
            <button type="button" id="cancelDelete" style="padding:6px 12px; border:none; cursor:pointer; border-radius:5px;">
                Cancelar
            </button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('deleteModal');
    const cancelBtn = document.getElementById('cancelDelete');
    const deleteForm = document.getElementById('deleteForm');

    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            deleteForm.action = this.dataset.action;

            modal.style.display = 'flex';
        });
    });

    cancelBtn.addEventListener('click', function () {
        modal.style.display = 'none';
    });
});
</script>

</body>
</html>
