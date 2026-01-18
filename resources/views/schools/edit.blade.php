<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar escuela</title>
</head>
<body>

    <h1>Editar escuela</h1>

    <form action="/schools/{{ $school->id }}" method="POST">
        @csrf
        @method('PUT')

        <label for="name">nombre:</label>
        <input type="text" name="name" id="name" value="{{ $school->name }}">
        <br>

        <label for="street_name">calle:</label>
        <input type="text" name="street_name" id="street_name" value="{{ $school->street_name }}">
        <br>

        <label for="street_number">numero de la calle:</label>
        <input type="text" name="street_number" id="street_number" value="{{ $school->street_number }}">
        <br>

        <label for="city">ciudad:</label>
        <input type="text" name="city" id="city" value="{{ $school->city }}">
        <br>

        <label for="state">estado:</label>
        <input type="text" name="state" id="state" value="{{ $school->state }}">
        <br>

        <label for="zip">codigo postal:</label>
        <input type="text" name="zip" id="zip" value="{{ $school->zip }}">
        <br>

        <label for="country">pais:</label>
        <input type="text" name="country" id="country" value="{{ $school->country }}">
        <br>

        <button type="submit">Actualizar</button>
        <br>
        <a href="/students">
            <button type="button">Regresar a la lista</button>
        </a>


    </form>

</body>
</html>