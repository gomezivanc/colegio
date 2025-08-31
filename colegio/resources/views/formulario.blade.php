<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    
    <h1>ingrese las notas</h1>

    
    <form method="POST" action="{{ url('/notas') }}" >
        @csrf
        <label for="">nota 1 </label>
        <input type="number" name="n1" required max="5"><br>
        <label for="">nota 2 </label>
        <input type="number" name="n2" required max="5" ><br>
        <label for="">nota 3 </label>
        <input type="number" name="n3" required max="5" ><br>

        <input type="submit" name="enviar">


    </form>


</body>
</html>