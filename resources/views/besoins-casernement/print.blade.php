<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>État de Besoins Casernement</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 30px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        h2 { text-align: center; }
        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
            font-family: Arial, sans-serif;
            font-size: 10pt;
        }
        .left-column h4 {
            font-family: 'Courier New', monospace;
            text-decoration: underline;
            font-size: 10pt;
            white-space: pre;
            width: 100%;
            text-align: left;
        }
        .left-colum h4 {
            font-family: 'Courier New', monospace;
            font-size: 10pt;
            white-space: pre;
            width: 100%;
            text-align: left;
        }
        .right-column {
            top: 0;
            right: 0;
            text-align: right;
            font-family: 'Courier New', monospace;
            font-size: 10pt;
            width: 40%;
        }
        .right-column .pays {
            text-align: center;
            margin-bottom: 10px;
            text-decoration: underline;
        }
        .right-column .devise {
            white-space: nowrap;
            text-align: right;
        }
        .left-column h2,
        .left-column h3,
        .left-column h4,
        .right-column h4 {
            margin: 2px 0;
            font-weight: normal;
        }
        .statut-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 3px;
            font-weight: bold;
            text-align: center;
            margin: 10px 0;
        }
        .statut-en-attente { background-color: #ffc107; color: #000; }
        .statut-en-cours { background-color: #17a2b8; color: #fff; }
        .statut-valide { background-color: #28a745; color: #fff; }
        .statut-rejete { background-color: #dc3545; color: #fff; }
        .panne-info {
            background-color: #fff3cd;
            border: 1px solid #ffc107;
            padding: 10px;
            margin: 10px 0;
            border-radius: 3px;
        }
        @media print {
            body {
                margin: 0.5cm;
                font-family: Arial, sans-serif;
                font-size: 10pt;
            }
        }
    </style>
</head>
<body>

    <div class="header-section">
        <!-- Partie gauche -->
        <div>
            <div class="left-column">
                <h4>{{ str_replace(' ', '   ',strtoupper($initiales->minist1 ?? '')) }}</h4>
                <h4>{{ str_replace(' ', '  ',strtoupper($initiales->minist2 ?? '')) }}</h4>
                <h4>{{ str_replace(' ', '         ',strtoupper($initiales->corps ?? '')) }}</h4>
                <h4>{{ str_replace('-', '         -        ', strtoupper($initiales->autre ?? '')) }}</h4>
                <h4>{{ strtoupper($initiales->legion ?? '') }}</h4>
            </div>
            <div class="left-colum">
                <h4>N°___{{ substr($besoins->first()->libelle_etat_id, -3) }}/{{ now()->format('Y') }}___/E-B/{{ $initiales->nom_buro ?? '' }}</h4>
            </div>
        </div>
        <!-- Partie droite -->
        <div class="right-column">
            <h4 class="pays">{{ ($initiales->pays ?? '') }}</h4>
            <h4 class="devise" style="text-align: center;">{{ ($initiales->devise ?? '') }}</h4>
        </div>
    </div>

    <br><br><br><br><br>

    @php
        $statutClass = 'statut-' . strtolower(str_replace('é', 'e', $besoins->first()->statut));
    @endphp
    <div class="statut-badge {{ $statutClass }}">
        STATUT: {{ strtoupper($besoins->first()->statut) }}
    </div>

    <h2 style="text-decoration: underline;">{{ strtoupper($besoins->first()->libelle_etat) }}</h2>

    @if($besoins->first()->panne_id)
    <div class="panne-info">
        <strong>📋 Lié à la panne:</strong> {{ $besoins->first()->panne->code_panne ?? 'N/A' }} - {{ $besoins->first()->panne->materiel_concerne ?? '' }}
    </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>{{ strtoupper('(N° Ordre)') }}</th>
                <th>{{ strtoupper('Designation') }}</th>
                <th>{{ strtoupper('Quantite') }}</th>
                <th>{{ strtoupper('Prix Unitaire') }}</th>
                <th>{{ strtoupper('Prix Total') }}</th>
            </tr>
        </thead>
        <tbody>
            @php
                $i = 1;
                $totalGeneral = 0;
            @endphp
            @foreach($besoins as $besoin)
            @php
                $totalGeneral += $besoin->prix_total;
            @endphp
            <tr>
                <td>{{ $i++ }}</td>
                <td>{{ strtoupper($besoin->designation) }}</td>
                <td>{{ $besoin->quantite }}</td>
                <td>{{ number_format($besoin->prix_unit, 2, ',', ' ') }} F CFA</td>
                <td>{{ number_format($besoin->prix_total, 2, ',', ' ') }} F CFA</td>
            </tr>
            @endforeach

            <!-- Ligne du total général -->
            <tr>
                <td colspan="4" style="text-align: center; font-weight: bold;">TOTAL GÉNÉRAL</td>
                <td style="font-weight: bold;">{{ number_format($totalGeneral, 2, ',', ' ') }} F CFA</td>
            </tr>
        </tbody>
    </table>

    @if($besoins->first()->observeB)
    <div style="margin-top: 20px;">
        <strong>Observations:</strong>
        <p>{{ $besoins->first()->observeB }}</p>
    </div>
    @endif

    <br><br>
    <h4 style="text-align: center; font-weight: bold;">Arrêté le présent état à la somme de {{ number_format($totalGeneral, 2, ',', ' ') }} F CFA</h4>

    @php
    use Carbon\Carbon;
    Carbon::setLocale('fr');
    $dateFormatted = Carbon::parse($besoins->first()->created_at)->translatedFormat('d F Y');
    @endphp

    <br><br><br>
    <h3 class="pays" style="text-align: right;">{{ $initiales->ville ?? '' }}, le {{ $dateFormatted }}</h3>
    <br><br>

    <div style="text-align: left;">
        <p><strong>Demandeur:</strong> {{ $besoins->first()->users->name ?? '' }} {{ $besoins->first()->users->prename ?? '' }}</p>
        <p><strong>Service:</strong> {{ $besoins->first()->users->services->nom ?? '' }}</p>
        <p><strong>Numéro de groupe:</strong> {{ $besoins->first()->numero_groupe ?? '' }}</p>
    </div>

    @if($besoins->first()->statut === 'rejete' && $besoins->first()->motif_rejet)
    <div style="margin-top: 20px; border: 2px solid #dc3545; padding: 15px; background-color: #f8d7da;">
        <strong style="color: #dc3545;">MOTIF DE REJET:</strong>
        <p>{{ $besoins->first()->motif_rejet }}</p>
    </div>
    @endif

    <script>
        window.onload = function () {
            window.print();
        };
    </script>

</body>
</html>
