<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    este es el formulario para crear escuelas
    <form action="http://localhost:8000/schools" method="POST">
        @csrf
        <label for="name">nombre:</label>
        <input type="text" name="name" id="name">
        <br>
        <label for="street_name">calle:</label>
        <input type="text" name="street_name" id="street_name">
        <br>
        <label for="street_number">numero de la calle:</label>
        <input type="text" name="street_number" id="street_number">
        <br>
        <label for="city">ciudad:</label>
        <input type="text" name="city" id="city">
        <br>
        <label for="state">estado:</label>
        <input type="text" name="state" id="state">
        <br>
         <label for="zip">codigo postal:</label>
        <input type="text" name="zip" id="zip">
        <br>
         <label for="country">pais:</label>
        <input type="text" name="country" id="country">
        <br>
        <button type="submit">Guardar</button>

    </form>
</body>
</html>