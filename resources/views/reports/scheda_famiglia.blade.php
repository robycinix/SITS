<!DOCTYPE html>
<html>

<head>
    <title>Scheda Famiglia {{ $famiglia->codice_famiglia }}</title>
    <style>
        body {
            font-family: sans-serif;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .section {
            margin-bottom: 15px;
        }

        .label {
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Scheda Famiglia</h1>
        <h2>{{ $famiglia->cognome_riferimento }}</h2>
    </div>

    <div class="section">
        <span class="label">Codice:</span> {{ $famiglia->codice_famiglia }}<br>
        <span class="label">Indirizzo:</span> {{ $famiglia->indirizzo }}<br>
        <span class="label">ISEE:</span> € {{ number_format($famiglia->isee_corrente, 2) }}
    </div>

    <div class="section">
        <h3>Componenti</h3>
        <ul>
            @foreach($famiglia->componenti as $componente)
                <li>{{ $componente->nome }} {{ $componente->cognome }} ({{ $componente->relazione_parentela }})</li>
            @endforeach
        </ul>
    </div>
</body>

</html>