<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Personages - Galactic Archives</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <h1>Personages</h1>
    <a href="/">Terug naar de homepage</a>

    @if (count($characters) === 0)
        <p>Geen personages gevonden. Zelfs Yoda is vrij.</p>
    @else
        <ul>
            @foreach ($characters as $character)
                <li>
                    {{ $character['name'] }}
                    {{ $character['species'] }}
                    ({{ $character['affiliation'] }})
                    @if ($character['affiliation'] === 'Sith')
                        <strong>Pas op: duistere kant!</strong>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif
</body>
</html>
