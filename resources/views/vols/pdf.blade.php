
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des vols</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 13px;
            color: #333;
            margin: 30px;
        }

        h2 {
            text-align: center;
            color: #1e3a8a;
            margin-bottom: 25px;
            padding-bottom: 10px;
            border-bottom: 2px solid #1e3a8a;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background-color: #1e3a8a;
            color: white;
            padding: 12px;
            text-align: center;
        }

        td {
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
        }

        tr:nth-child(even) {
            background-color: #f1f5f9;
        }

        tr:nth-child(odd) {
            background-color: #ffffff;
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            font-size: 11px;
            color: #777;
        }
    </style>
</head>

<body>

    <h2>Liste des vols</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Numéro du vol</th>
                <th>Destination</th>
                <th>Compagnie aérienne</th>
            </tr>
        </thead>

        <tbody>
            @foreach($vols as $vol)
                <tr>
                    <td>{{ $vol->id }}</td>
                    <td>{{ $vol->NumeroVol }}</td>
                    <td>{{ $vol->Destination }}</td>
                    <td>{{ $vol->compagnie->Nom ?? 'Non définie' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Gestion des vols
    </div>

</body>
</html>
