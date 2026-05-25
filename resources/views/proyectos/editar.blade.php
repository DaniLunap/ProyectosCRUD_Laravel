<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edita Proyecto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>
<body>
    <h2>Editar de Proyectos</h2>
    <form action="{{ route('proyectos.actualizar', $proyecto->id) }}" METHOD="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="">Nombre Proyecto</label>
            <input type="text" id="nombre_proyecto" name="nombre_proyecto" value="{{ $proyecto->nombre_proyecto }}" required>

        </div>
        <div>
            <label for="">Presupuesto</label>
            <input type="number" id="presupuesto" name="presupuesto" value="{{ $proyecto->presupuesto }}" required>
            
        </div>
        <div>
            <label for="">Estado<label>
            <select name="estado_proyecto" id="estado_proyecto">
                <option value="activo" {{ $proyecto->estado_proyecto == 'activo' ? 'selected' : ''}} >Activo</option>
                <option value="inactivo" {{ $proyecto->estado_proyecto =='inactivo' ? 'selected' : ''}} >Inactivo</option>
            </select>          
        </div>


        <button class="btn btn-outline-success" type="submit">Guardar</button>
    </form>
</body>
</html>