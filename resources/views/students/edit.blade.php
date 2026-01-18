<!DOCTYPE html>
<html>
<head>
    <title>Editar Estudiante</title>
</head>
<body>

    <h1>Editar Estudiante</h1>

    <form action="/students/{{ $student->id }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nombre:</label><br>
        <input type="text" name="name" value="{{ $student->name }}"><br><br>

        <label>Carrera:</label><br>
        <input type="text" name="career" value="{{ $student->career }}"><br><br>

        <label>Matrícula:</label><br>
        <input type="text" name="student_id" value="{{ $student->student_id }}"><br><br>

        <button type="submit">Actualizar</button>
    </form>

</body>
</html>
