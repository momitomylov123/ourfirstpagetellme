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
    <style>
    body {
        font-family: Arial, sans-serif;
        background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 25%, #fecfef 50%, #a18cd1 75%, #fbc2eb 100%);
        margin: 0;
        padding: 20px;
        color: #333;
        text-align: center;
    }
    h1 {
        color: #ff6b6b;
        font-size: 3em;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        margin-bottom: 10px;
    }
    p {
        color: #4ecdc4;
        font-size: 1.5em;
        margin-bottom: 20px;
    }
    h3 {
        color: #45b7d1;
        font-size: 2em;
        margin-top: 30px;
    }
    ul {
        list-style-type: none;
        padding: 0;
    }
    li {
        background: rgba(255, 255, 255, 0.8);
        margin: 10px auto;
        padding: 10px;
        border-radius: 10px;
        width: 50%;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        color: #333;
        font-size: 1.2em;
    }
</style>

</body>
</html>
