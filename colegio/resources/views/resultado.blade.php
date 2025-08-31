<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>aqui se mostrara el resultado</h1>



    <p>Promedio: {{ number_format($promedio, 2) }}</p>


    <br><br>
    <a href="{{ url('/notas') }}">Volver</a>

</body>
</html>