<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Serviços</title>
</head>
<body>
    <h2>Nossos Serviços</h2>
    <ul>
        @forelse ($servicos as $s)
            <li>{{ $s }}</li>
        @empty
            <li>Sem serviços</li>
        @endforelse
    </ul>
</body>
</html>
