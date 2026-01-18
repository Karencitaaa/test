<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear estudiante</title>
</head>
<body>

    <h1>Crear estudiante</h1>

    <form action="/students" method="POST">
        @csrf

        <label for="name">Nombre:</label>
        <input type="text" name="name" id="name">
        <br>

        <label for="career">Carrera:</label>
        <input type="text" name="career" id="career">
        <br>

        <label for="student_id">Matrícula:</label>
        <input type="text" name="student_id" id="student_id">
        <br>

        <button type="submit">Guardar</button>
    </form>

</body>
</html>