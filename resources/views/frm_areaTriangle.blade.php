<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

    <h1>Hola desde AreaTriangulo</h1>

    <form action="{{route('areaTriangle.store')}}" method="POST" enctype="multipart/form-data">


 @csrf
     <label>
            Base:
            <br>
            <input type="number" step="any" name="base">
        </label>

        <br>

        <label>
            Height:
            <br>
            <input type="number" step="any" name="height">
        </label>

        <br><br>

<button type="submit">areaTriangulo:</button>
</form>

</body>
</html>