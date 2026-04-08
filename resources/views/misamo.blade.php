<!DOCTYPE html>
<html>
<head>
    <title>Grupo</title>
</head>
<body>

    <h1>{{ $grupo }}</h1>
    <p><strong>Tema:</strong> {{ $tema }}</p>

    <h3>Integrantes:</h3>
    <ul>
        @foreach ($integrantes as $integrante)
            <li>{{ $integrante }}</li>
        @endforeach
    </ul>

</body>
</html>