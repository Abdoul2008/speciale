<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport Parc Automobile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            margin: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #333;
            padding-bottom: 15px;
        }

        .header h1 {
            font-size: 18px;
            margin: 0 0 5px 0;
            color: #333;
        }

        .header p {
            margin: 5px 0;
            font-size: 11px;
            color: #666;
        }

        .info-box {
            background-color: #f5f5f5;
            padding: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #007bff;
        }

        .info-box p {
            margin: 3px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table thead {
            background-color: #343a40;
            color: white;
        }

        table th {
            padding: 8px 5px;
            text-align: left;
            font-size: 9px;
            border: 1px solid #ddd;
        }

        table td {
            padding: 6px 5px;
            border: 1px solid #ddd;
            font-size: 9px;
        }

        table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table tbody tr:hover {
            background-color: #f0f0f0;
        }

        .badge {
            display: inline-block;
            padding: 3px 6px;
            font-size: 8px;
            border-radius: 3px;
            color: white;
        }

        .badge-success {
            background-color: #28a745;
        }

        .badge-warning {
            background-color: #ffc107;
            color: #333;
        }

        .badge-danger {
            background-color: #dc3545;
        }

        .badge-primary {
            background-color: #007bff;
        }

        .badge-secondary {
            background-color: #6c757d;
        }

        .footer {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 2px solid #333;
            text-align: center;
            font-size: 9px;
            color: #666;
        }

        .stats {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }

        .stat-item {
            display: table-cell;
            width: 33.33%;
            text-align: center;
            padding: 10px;
            background-color: #e9ecef;
            border-right: 2px solid white;
        }

        .stat-item:last-child {
            border-right: none;
        }

        .stat-value {
            font-size: 20px;
            font-weight: bold;
            color: #007bff;
        }

        .stat-label {
            font-size: 10px;
            color: #666;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>RAPPORT DE RECHERCHE - PARC AUTOMOBILE</h1>
        <p>Date d'édition: {{ date('d/m/Y à H:i') }}</p>
        <p>Nombre total de véhicules: <strong>{{ $vehicules->count() }}</strong></p>
    </div>

    @php
        $affectes = $vehicules->filter(function($v) { return $v->affectationActive->count() > 0; })->count();
        $nonAffectes = $vehicules->count() - $affectes;
        $maintenances = $vehicules->sum(function($v) { return $v->maintenance->count(); });
    @endphp

    <div class="stats">
        <div class="stat-item">
            <div class="stat-value">{{ $vehicules->count() }}</div>
            <div class="stat-label">Total Véhicules</div>
        </div>
        <div class="stat-item">
            <div class="stat-value">{{ $affectes }}</div>
            <div class="stat-label">Véhicules Affectés</div>
        </div>
        <div class="stat-item">
            <div class="stat-value">{{ $maintenances }}</div>
            <div class="stat-label">Total Maintenances</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">#</th>
                <th style="width: 12%;">N° Chassis</th>
                <th style="width: 12%;">Immatriculation</th>
                <th style="width: 10%;">Type</th>
                <th style="width: 10%;">Marque</th>
                <th style="width: 10%;">Modèle</th>
                <th style="width: 8%;">Couleur</th>
                <th style="width: 8%;">État</th>
                <th style="width: 10%;">Service</th>
                <th style="width: 15%;">Conducteur</th>
            </tr>
        </thead>
        <tbody>
            @foreach($vehicules as $index => $vehicule)
            @php
                $affectation = $vehicule->affectationActive->first();
                $conducteur = $affectation && $affectation->conducteur
                    ? $affectation->conducteur->nom . ' ' . $affectation->conducteur->prenom
                    : 'Non affecté';
            @endphp
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $vehicule->numero_chassis }}</td>
                <td><strong>{{ $vehicule->immatriculation }}</strong></td>
                <td>{{ $vehicule->types->libelle ?? '-' }}</td>
                <td>{{ $vehicule->marques->libelle ?? '-' }}</td>
                <td>{{ $vehicule->modeles->libelle ?? '-' }}</td>
                <td>{{ $vehicule->couleur }}</td>
                <td>
                    @if($vehicule->etat == 'Bon')
                        <span class="badge badge-success">{{ $vehicule->etat }}</span>
                    @elseif($vehicule->etat == 'Moyen')
                        <span class="badge badge-warning">{{ $vehicule->etat }}</span>
                    @else
                        <span class="badge badge-danger">{{ $vehicule->etat }}</span>
                    @endif
                </td>
                <td>{{ $vehicule->services->nom ?? '-' }}</td>
                <td>{{ $conducteur }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p><strong>Système de Gestion du Parc Automobile</strong></p>
        <p>Document généré automatiquement - {{ date('d/m/Y à H:i:s') }}</p>
    </div>
</body>
</html>
