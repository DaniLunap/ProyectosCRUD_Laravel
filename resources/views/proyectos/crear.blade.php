<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Proyectos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>
<body>
    <h2>Crear nuevo proyecto</h2>
    <form action="{{ route('proyectos.guardar') }}" method="POST">
        @csrf
        <label for="nombre">Nombre Proyecto</label>
        <input type="text" id="nombre_proyecto" name="nombre_proyecto"><br>
        <label for="">Presupuesto</label>
        <input type="number" id="presupuesto" name="presupuesto"><br>
        <label for="">Estado</label>
        <select name="estado_proyecto" id="estado_proyecto">
            <option value="activo">Activo</option>
            <option value="inactivo" selected>Inactivo</option>
        </select><br>
        <button class="btn btn-outline-success" type="submit">Guardar</button>
    </form>
</body>
</html>