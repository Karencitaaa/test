<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle de estudiante</title>
</head>
<body>
    <h1>Detalle de estudiante</h1>

    @if ($student)
        <p><strong>Nombre:</strong> {{ $student->name }}</p>
        <p><strong>ID:</strong> {{ $key }}</p>
        <p><strong>Creado:</strong> {{ $student->created_at }}</p>
        <p><strong>Actualizado:</strong> {{ $student->updated_at }}</p>
    @else
        <p>No se encontró el estudiante.</p>
    @endif

    <br>
    <a href="/students">
        <button type="button">Regresar al listado</button>
    </a>
</body>
</html>
