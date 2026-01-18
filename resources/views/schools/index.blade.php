<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de escuelas</title>
</head>
<body>

    <h1>Listado de escuelas</h1>

    <a href="/schools/create">Crear nueva escuela</a>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Calle</th>
            <th>Número</th>
            <th>Ciudad</th>
            <th>Estado</th>
            <th>ZIP</th>
            <th>País</th>
            <th>Acciones</th>
        </tr>

        @foreach($schools as $school)
        <tr>
            <td>{{ $school->id }}</td>
            <td>{{ $school->name }}</td>
            <td>{{ $school->street_name }}</td>
            <td>{{ $school->street_number }}</td>
            <td>{{ $school->city }}</td>
            <td>{{ $school->state }}</td>
            <td>{{ $school->zip }}</td>
            <td>{{ $school->country }}</td>

            <td>
                <a href="/schools/{{ $school->id }}/edit">Editar</a>

                <form action="/schools/{{ $school->id }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach

    </table>

</body>
</html>