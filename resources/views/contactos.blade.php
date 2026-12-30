<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8" />
    <title>Contactos</title>
</head>

<body>
    <h1>Contactos</h1>
    <p>fernando.bento@islasantarem.pt - 243 305 880</p>
    <form action="{{ route('acercade.pagina') }}" method="GET">
        Idade: <input type="number" name="VIdade" min="0" />
        <button type="submit">Ir para Acerca de</button>
    </form>
</body>
</html>
