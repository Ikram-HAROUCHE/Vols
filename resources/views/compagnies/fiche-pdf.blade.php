
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Fiche Compagnie Aérienne</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            margin: 30px;
            color: #333333;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            color: #8a1e78;
            margin-bottom: 25px;
            padding-bottom: 12px;
            border-bottom: 2px solid #811e8a;
        }

        h3 {
            color: #681e8a;
            margin-top: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #6b1e8a;
            color: white;
        }

        .info-table th {
            width: 35%;
            text-align: left;
        }

        .info-table td {
            text-align: left;
        }

        tr:nth-child(even) td {
            background-color: #f1f5f9;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            color: #777;
            font-size: 10px;
        }
    </style>
</head>

<body>

    <h2>Fiche de la compagnie aérienne</h2>

    {{-- Informations de la compagnie --}}
    <table class="info-table">

        <tr>
            <th>ID Compagnie</th>
            <td>{{ $compagnie->id }}</td>
        </tr>

        <tr>
            <th>Nom</th>
            <td>{{ $compagnie->Nom }}</td>
        </tr>

        <tr>
            <th>Description</th>
            <td>{{ $compagnie->description ?? 'Aucune description' }}</td>
        </tr>

        <tr>
            <th>Nombre de vols</th>
            <td>{{ $compagnie->vols->count() }}</td>
        </tr>

    </table>

    {{-- Liste des vols --}}
    <h3>Liste des vols associés</h3>

    <table>

        <thead>
            <tr>
                <th>ID Vol</th>
                <th>Numéro du vol</th>
                <th>Destination</th>
            </tr>
        </thead>

        <tbody>

            @forelse($compagnie->vols as $vol)

                <tr>
                    <td>{{ $vol->id }}</td>

                    <td>{{ $vol->NumeroVol }}</td>

                    <td>{{ $vol->Destination }}</td>
                </tr>

            @empty

                <tr>
                    <td colspan="3">
                        Aucun vol associé à cette compagnie.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    <div class="footer">
        Gestion des compagnies aériennes
    </div>

</body>
</html>
