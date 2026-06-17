<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

    <h1>Hola desde AreaCirculo</h1>

    <form action="{{route('areaCircle.store')}}" method="POST" enctype="multipart/form-data">


 @csrf
    <label>
        Radio:
        <br>
        <input type="number" step="any" name="radio">
    </label>

    <br><br>
<button type="submit">areaCirculo:</button>
</form>

</body>
</html>