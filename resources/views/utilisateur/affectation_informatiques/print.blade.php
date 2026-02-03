<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BE d'Affectation Informatique</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 30px; font-size: 12pt; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; vertical-align: top; }
        h2 { text-align: center; margin-top: 40px; }

        .header-section {
            display: flex;
            justify-content: space-between;
            font-size: 10pt;
        }
        .left-column h4 {
            font-family: 'Courier New', monospace;
            white-space: pre;
            margin: 0;
            text-decoration: underline;
            font-size: 18px;
            font-weight: bold;
        }
        .right-column { text-align: right; font-family: 'Courier New', monospace; }

        .footer-section {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            font-size: 14px;
        }
        .footer-left {
            width: 60%;
            font-weight: bold;
        }
        .footer-right {
            width: 40%;
            text-align: right;
        }

        @media print {
            body { margin: 0; }
        }

        .left-column h2,
        .left-column h3,
        .left-column h4,
        .right-column h4 {
            margin: 2px 0;
            font-weight: normal;
        }
        .left-colum1 {
            padding-left: 3px;
        }

        .pays {
            text-align: center;
            margin-bottom: 10px;
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <!-- ENTÊTE -->
    <div class="header-section">
        <!-- Partie gauche -->
        <div class="container-align">
            <div class="left-column">

                <h4 style="font-size: 20px; font-weight: bold;">{{ str_replace(' ', '  ',strtoupper($initiales->minist1)) }}</h4>
                <h4 style="font-size: 20px; font-weight: bold;">{{ str_replace(' ', ' ',strtoupper($initiales->minist2)) }}</h4>
                <h4 style="font-size: 20px; font-weight: bold;">{{ str_replace(' ', '         ',strtoupper($initiales->corps)) }}</h4>
                <h4 style="font-size: 20px; font-weight: bold;">{{ str_replace('-', '         -        ', strtoupper($initiales->autre)) }}</h4>
                <h4 style="font-size: 20px; font-weight: bold;">{{ strtoupper($initiales->legion) }}</h4>
            </div>
            <div class="left-colum1">
                <div class="groupe">
                    <h4>
                        N°___{{ str_pad($affectation->id, 4, '0', STR_PAD_LEFT) }}/{{ now()->format('Y') }}___/INFO/{{ $initiales->nom_buro }}
                    </h4>
                </div>
            </div>
        </div>
        <!-- Partie droite -->
        <div class="right-column">
            <h4 style="font-size: 20px; font-weight: bold;" class="pays">{{ ($initiales->pays) }}</h4>
            <h4 style="font-size: 20px; font-weight: bold;" class="devise" style="text-align: center;">{{ ($initiales->devise) }}</h4>
        </div>
    </div>

    <!-- DESTINATAIRE -->
    <p style="width: 600px; margin: 0 auto; text-indent: 200px; text-align: center; line-height: 2; padding-left: 400px;">
        Le {{ $initiales->nom_cdt }}., Commandant de l'Unité Spéciale d'Intervention de la Gendarmerie Nationale A
    </p>
    <p style="text-align: right;"><u>{{ strtoupper($initiales->ville) }}</u></p>

    <p style="width: 600px; margin: 0 auto; text-indent: 200px; text-align: center; line-height: 2; padding-left: 400px;">
        AU {{ $affectation->grade ?? '........' }}., {{ $affectation->nom }} {{ $affectation->prenom }}
    </p>
    <p style="text-align: right;"><u>{{ strtoupper($initiales->ville) }}</u></p>

    <!-- TITRE -->
    <h2>BORDEREAU D'ENVOI</h2>

    <!-- TABLEAU DE DÉTAILS -->
    <table>
        <thead>
            <tr>
                <th style="width: 10%; text-align: center;">N°<br>ORDRE</th>
                <th style="width: 60%; text-align: center;">DESIGNATION</th>
                <th style="width: 15%; text-align: center;">NOMBRE</th>
                <th style="width: 15%; text-align: center;">OBSERVATION</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="text-align: center;">01°</td>
                <td>
                    <strong>Matériel Informatique :</strong> {{ $affectation->informatique->typeinfo->type ?? 'N/A' }}<br>
                    <strong>Désignation :</strong> {{ $affectation->informatique->designation ?? 'N/A' }}<br>
                    @if($affectation->informatique->numero_serie)
                        <strong>Numéro de série :</strong> {{ $affectation->informatique->numero_serie }}<br>
                    @endif
                    @if($affectation->informatique->marque)
                        <strong>Marque :</strong> {{ $affectation->informatique->marque }}<br>
                    @endif
                    @if($affectation->informatique->caracteristique)
                        @if($affectation->informatique->caracteristique->processeur)
                            <strong>Processeur :</strong> {{ $affectation->informatique->caracteristique->processeur }}<br>
                        @endif
                        @if($affectation->informatique->caracteristique->ram)
                            <strong>RAM :</strong> {{ $affectation->informatique->caracteristique->ram }}<br>
                        @endif
                        @if($affectation->informatique->caracteristique->disque)
                            <strong>Disque :</strong> {{ $affectation->informatique->caracteristique->disque }}<br>
                        @endif
                    @endif
                    @if($affectation->service)
                        <strong>Service :</strong> {{ $affectation->service->nom }}<br>
                    @endif
                    @if($affectation->fonction)
                        <strong>Motif :</strong> {{ $affectation->fonction }}<br>
                    @endif
                    …………………………………………………………………………
                </td>
                <td style="text-align: center;">01/01</td>
                <td style="text-align: center;">" Pour attribution "</td>
            </tr>

            <!-- Total -->
            <tr>
                <td colspan="2" style="text-align: right;"><strong>TOTAL………………………….</strong></td>
                <td style="text-align: center;"><strong>01/01</strong></td>
                <td></td>
            </tr>
        </tbody>
    </table>

    <!-- PIED DE PAGE -->
    <div class="footer-section">
        <div class="footer-left">
            <p>
                Accusé de réception n°……………………………………….<br>
                Reçu les pièces énumérées au présent BE.<br>
                Le……………………………à……………………………………<br>
                Par……………………………………………………………<br>
                ………………………………………………………………<br>
            </p>
        </div>
        <div class="footer-right">
            @php
                \Carbon\Carbon::setLocale('fr');
                $dateFormatted = \Carbon\Carbon::now()->translatedFormat('d F Y');
            @endphp
            <p>{{ $initiales->ville }}, le {{ $dateFormatted }}</p>
            <br><br><br>
            <p><strong><u>{{ strtoupper($initiales->nom_cdt) }}</u></strong></p>
        </div>
    </div>

    <script>
        window.onload = function () {
            window.print();
        };
    </script>

