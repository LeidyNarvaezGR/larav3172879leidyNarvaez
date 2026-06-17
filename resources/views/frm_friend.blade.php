<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

    <h1>Hola desde Amigos</h1>

    <form action="{{route('friend.store')}}" method="POST" enctype="multipart/form-data">


 @csrf
     <label>
        Number 1:
        <br>
        <input type="number" name="number1">
    </label>

    <br>

    <label>
        Number 2:
        <br>
        <input type="number" name="number2">
    </label>

    <br><br>
<button type="submit">Amigos:</button>
</form>

</body>
</html>