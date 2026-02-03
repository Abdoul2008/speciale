<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Archive Année {{ $cloture->annee }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 10pt;
            color: #333;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 10px;
            border-bottom: 3px solid #007bff;
        }
        .header h1 {
            color: #007bff;
            font-size: 24pt;
            margin-bottom: 5px;
        }
        .header h2 {
            color: #666;
            font-size: 14pt;
            font-weight: normal;
        }
        .info-section {
            margin-bottom: 20px;
            padding: 10px;
            background-color: #f8f9fa;
            border-left: 4px solid #007bff;
        }
        .info-section h3 {
            color: #007bff;
            font-size: 12pt;
            margin-bottom: 8px;
        }
        .info-row {
            margin-bottom: 5px;
            line-height: 1.4;
        }
        .info-row strong {
            color: #333;
        }
        .stats-grid {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }
        .stats-row {
            display: table-row;
        }
        .stats-cell {
            display: table-cell;
            width: 25%;
            padding: 10px;
            text-align: center;
            border: 1px solid #dee2e6;
        }
        .stats-cell h4 {
            font-size: 11pt;
            margin-bottom: 5px;
        }
        .stats-cell .number {
            font-size: 18pt;
            font-weight: bold;
            margin: 5px 0;
        }
        .stats-cell .amount {
            font-size: 10pt;
            font-weight: bold;
        }
        .vehicules { background-color: #e3f2fd; color: #1976d2; }
        .armement { background-color: #ffebee; color: #c62828; }
        .informatique { background-color: #e0f7fa; color: #00838f; }
        .transmission { background-color: #e8f5e9; color: #2e7d32; }
        .total-section {
            margin-bottom: 20px;
            padding: 15px;
            background-color: #d4edda;
            border: 2px solid #28a745;
            text-align: center;
        }
        .total-section h3 {
            color: #155724;
            font-size: 14pt;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 8pt;
        }
        table th {
            background-color: #343a40;
            color: white;
            padding: 8px 5px;
            text-align: center;
            font-weight: bold;
            border: 1px solid #dee2e6;
        }
        table th.sub-header {
            background-color: #6c757d;
            font-weight: normal;
        }
        table td {
            padding: 6px 5px;
            border: 1px solid #dee2e6;
            text-align: center;
        }
        table tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        table td:first-child {
            text-align: left;
            font-weight: bold;
            background-color: #e9ecef;
        }
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 3px;
            color: white;
            font-weight: bold;
            font-size: 8pt;
        }
        .badge-primary { background-color: #007bff; }
        .badge-danger { background-color: #dc3545; }
        .badge-info { background-color: #17a2b8; }
        .badge-success { background-color: #28a745; }
        .footer {
            position: fixed;
            bottom: 10px;
            left: 20px;
            right: 20px;
            text-align: center;
            font-size: 8pt;
            color: #666;
            border-top: 1px solid #dee2e6;
            padding-top: 5px;
        }
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <!-- En-tête -->
    <div class="header">
        <h1>Archive - Année {{ $cloture->annee }}</h1>
        <h2>Clôture Annuelle du Système de Gestion</h2>
    </div>

    <!-- Informations de clôture -->
    <div class="info-section">
        <h3>Informations de Clôture</h3>
        <div class="info-row">
            <strong>Date de clôture :</strong> 
            {{ \Carbon\Carbon::parse($cloture->date_cloture)->format('d/m/Y à H:i') }}
        </div>
        <div class="info-row">
            <strong>Clôturé par :</strong> 
            {{ $cloture->cloturePar->name ?? 'N/A' }}
        </div>
        @if($cloture->commentaire)
        <div class="info-row">
            <strong>Commentaire :</strong> 
            {{ $cloture->commentaire }}
        </div>
        @endif
    </div>

    <!-- Statistiques globales -->
    <h3 style="color: #007bff; margin-bottom: 10px;">Statistiques Globales</h3>
    <div class="stats-grid">
        <div class="stats-row">
            <div class="stats-cell vehicules">
                <h4>Véhicules</h4>
                <div class="number">{{ $cloture->stats_vehicules['total_nombre'] ?? 0 }}</div>
                <div style="font-size: 8pt;">besoins validés</div>
                <div class="amount">{{ number_format($cloture->stats_vehicules['total_montant'] ?? 0, 0, ',', ' ') }} FCFA</div>
            </div>
            <div class="stats-cell armement">
                <h4>Armement</h4>
                <div class="number">{{ $cloture->stats_armement['total_nombre'] ?? 0 }}</div>
                <div style="font-size: 8pt;">besoins validés</div>
                <div class="amount">{{ number_format($cloture->stats_armement['total_montant'] ?? 0, 0, ',', ' ') }} FCFA</div>
            </div>
            <div class="stats-cell informatique">
                <h4>Informatique</h4>
                <div class="number">{{ $cloture->stats_informatique['total_nombre'] ?? 0 }}</div>
                <div style="font-size: 8pt;">besoins validés</div>
                <div class="amount">{{ number_format($cloture->stats_informatique['total_montant'] ?? 0, 0, ',', ' ') }} FCFA</div>
            </div>
            <div class="stats-cell transmission">
                <h4>Transmission</h4>
                <div class="number">{{ $cloture->stats_transmission['total_nombre'] ?? 0 }}</div>
                <div style="font-size: 8pt;">besoins validés</div>
                <div class="amount">{{ number_format($cloture->stats_transmission['total_montant'] ?? 0, 0, ',', ' ') }} FCFA</div>
            </div>
        </div>
    </div>

    <!-- Total général -->
    <div class="total-section">
        <h3>
            Total Général : 
            {{ number_format(
                ($cloture->stats_vehicules['total_montant'] ?? 0) + 
                ($cloture->stats_armement['total_montant'] ?? 0) + 
                ($cloture->stats_informatique['total_montant'] ?? 0) + 
                ($cloture->stats_transmission['total_montant'] ?? 0), 
                0, ',', ' '
            ) }} FCFA
        </h3>
    </div>

    <!-- Détail mensuel -->
    <h3 style="color: #007bff; margin-bottom: 10px;">Besoins Mensuels - Année {{ $cloture->annee }}</h3>
    <table>
        <thead>
            <tr>
                <th rowspan="2">Mois</th>
                <th colspan="2">Véhicules</th>
                <th colspan="2">Armement</th>
                <th colspan="2">Informatique</th>
                <th colspan="2">Transmission</th>
            </tr>
            <tr class="sub-header">
                <th>Nb</th>
                <th>Montant</th>
                <th>Nb</th>
                <th>Montant</th>
                <th>Nb</th>
                <th>Montant</th>
                <th>Nb</th>
                <th>Montant</th>
            </tr>
        </thead>
        <tbody>
            @foreach($mois as $m)
            <tr>
                <td>{{ \Carbon\Carbon::parse($m . '-01')->locale('fr')->isoFormat('MMMM YYYY') }}</td>
                <!-- Véhicules -->
                <td>
                    @if($vehicules->has($m))
                        <span class="badge badge-primary">{{ $vehicules[$m]['nombre'] ?? 0 }}</span>
                    @else
                        -
                    @endif
                </td>
                <td style="text-align: right;">
                    {{ $vehicules->has($m) ? number_format($vehicules[$m]['montant'] ?? 0, 0, ',', ' ') : '-' }}
                </td>
                <!-- Armement -->
                <td>
                    @if($armement->has($m))
                        <span class="badge badge-danger">{{ $armement[$m]['nombre'] ?? 0 }}</span>
                    @else
                        -
                    @endif
                </td>
                <td style="text-align: right;">
                    {{ $armement->has($m) ? number_format($armement[$m]['montant'] ?? 0, 0, ',', ' ') : '-' }}
                </td>
                <!-- Informatique -->
                <td>
                    @if($informatique->has($m))
                        <span class="badge badge-info">{{ $informatique[$m]['nombre'] ?? 0 }}</span>
                    @else
                        -
                    @endif
                </td>
                <td style="text-align: right;">
                    {{ $informatique->has($m) ? number_format($informatique[$m]['montant'] ?? 0, 0, ',', ' ') : '-' }}
                </td>
                <!-- Transmission -->
                <td>
                    @if($transmission->has($m))
                        <span class="badge badge-success">{{ $transmission[$m]['nombre'] ?? 0 }}</span>
                    @else
                        -
                    @endif
                </td>
                <td style="text-align: right;">
                    {{ $transmission->has($m) ? number_format($transmission[$m]['montant'] ?? 0, 0, ',', ' ') : '-' }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Pied de page -->
    <div class="footer">
        Document généré le {{ \Carbon\Carbon::now()->format('d/m/Y à H:i') }} | 
        Système de Gestion - Archive Année {{ $cloture->annee }}
    </div>
</body>
</html>
