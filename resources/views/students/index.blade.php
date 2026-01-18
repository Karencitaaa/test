<!DOCTYPE html>
<html>
<head>
    <title>Lista de Estudiantes</title>
</head>
<body>

    <h1>Lista de Estudiantes</h1>

    <a href="/students/create"> Crear nuevo estudiante</a>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Carrera</th>
            <th>Matricula</th>
            <th>Acciones</th>
        </tr>

        @foreach ($lista as $student)
        <tr>
            <td>{{ $student->id }}</td>
            <td>{{ $student->name }}</td>
            <td>{{ $student->career }}</td>
            <td>{{ $student->student_id }}</td>
            <td>
                <a href="/students/{{ $student->id }}">Ver</a> |
                <a href="/students/{{ $student->id }}/edit">Editar</a>
            </td>
        </tr>
        @endforeach
    </table>

</body>
</html>
