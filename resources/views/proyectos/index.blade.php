<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión Proyectos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <h2>Gestión de Proyectos</h2>
    <a class="btn btn-outline-success" href="{{ route('proyectos.crear')}}">Nuevo Proyecto</a>

    <table class="table table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>NOMBRE</th>
                <th>PRESUPUESTO</th>
                <th>ESTADO</th>
            </tr>
        </thead>
        <tbody>
            @foreach($proyectos as $proyecto)
            <tr>
                <td>{{ $proyecto->id }}</td>
                <td>{{ $proyecto->nombre_proyecto }} </td>
                <td>{{ $proyecto->presupuesto}}</td>
                <td>{{ $proyecto->estado_proyecto}}</td>
                <td>
                    <a class="btn btn-outline-primary" href="{{ route('proyectos.editar', $proyecto->id) }}">Editar</a>
                    <a class="btn btn-outline-danger" href="{{ route('proyectos.eliminar', $proyecto->id) }}">Eliminar</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>