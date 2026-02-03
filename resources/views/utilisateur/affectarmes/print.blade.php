<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BE d’Affectation</title>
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
        text-decoration: underline; /* Soulignement ajouté ici */
    }
    </style>






</head>
<body>

    <!-- ENTÊTE -->
        <div class="header-section">
                <!-- Partie gauche -->
        <div class="container-align">
        <div class="left-column">
                <h4>{{ str_replace(' ', '  ',strtoupper($initiales->minist1)) }}</h4>
                <h4>{{ str_replace(' ', ' ',strtoupper($initiales->minist2)) }}</h4>
                <h4>{{ str_replace(' ', '         ',strtoupper($initiales->corps)) }}</h4>
                <h4>{{ str_replace('-', '         -        ', strtoupper($initiales->autre)) }}</h4>
                <h4>{{ strtoupper($initiales->legion) }}</h4>

        </div>
        <div class="left-colum1">
                <div class="groupe">

                    <h4>
                        N°___{{$affectarme->ordre }}/{{ now()->format('Y') }}___/A-A/{{ $initiales->nom_buro }}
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
        <p style="text-align: right;"><u>OUAGADOUGOU</u></p>

        <p style="width: 600px; margin: 0 auto; text-indent: 200px; text-align: center; line-height: 2; padding-left: 400px;">
            AU {{ $affectarme->grade->libelleGrade }}., l'Unité Spéciale d'Intervention de la Gendarmerie Nationale A
        </p>
        <p style="text-align: right;"><u>OUAGADOUGOU</u></p>

    <!-- TITRE -->
    <h2>BORDEREAU D’ENVOI</h2>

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
            @php $ordre = 1; $total = 0; @endphp

            {{-- Armes (fusionnées + comptage) --}}
            @php
                $armes = collect($affectarme->armes)
                    ->merge($affectarme->reintegrationsArmes->pluck('arme'))
                    ->filter(); // Supprime les null
                $countArmes = $armes->count();
            @endphp

            @if($countArmes > 0)
                <tr>
                    <td style="text-align: center;">{{ sprintf('%02d', $ordre++) }}°</td>
                    <td>
                        @foreach($armes as $arme)
                            <strong>Arme de marque :</strong> {{ $arme->marquearmes->nom ?? 'N/A' }}<br>
                            <strong>Modèle :</strong> {{ $arme->model ?? 'N/A' }}<br>
                            <strong>Numéro de série :</strong> {{ $arme->numero_serie ?? 'N/A' }}<br>
                            …………………………………………………………………………<br>
                        @endforeach
                    </td>
                    <td style="text-align: center;">{{ $countArmes }}/{{ $countArmes }}</td>
                    <td style="text-align: center;">“ Pour attribution ”</td>
                </tr>
                @php $total++; @endphp
            @endif


            {{-- Munitions (fusionnées + comptage) --}}
            {{-- @dd($affectarme->munitions->pluck('pivot')) --}}
                @php
                    $munitions = collect($affectarme->munitions)
                        ->map(function ($m) {
                            return [
                                'type' => $m->categorie->nom_cat_munition ?? 'N/A',
                                'calibre' => $m->calibre->nomCalibrearme ?? 'N/A',
                                'quantite' => $m->pivot->quant_reelmunition ?? 0,
                            ];
                        })
                        ->merge(
                            $affectarme->reintegrationsMunitions->map(function ($r) {
                                return [
                                    'type' => $r->munition->categorie->nom_cat_munition ?? 'Munition réintégrée',
                                    'calibre' => $r->munition->calibre->nomCalibrearme ?? 'N/A',
                                    'quantite' => $r->quantite ?? 0,
                                ];
                            })
                        );

                    $totalMunitions = $munitions->sum('quantite');
                @endphp

                @if($totalMunitions > 0)
                    <tr>
                        <td style="text-align: center;">{{ sprintf('%02d', $ordre++) }}°</td>
                        <td>
                            @foreach($munitions as $m)
                                <strong>Munition :</strong> {{ $m['type'] }}<br>
                                <strong>Calibre :</strong> {{ $m['calibre'] }}<br>
                                • …………………………………………………………………………<br><br>
                            @endforeach
                        </td>
                        <td style="text-align: center;">{{ $totalMunitions }}/{{ $totalMunitions }}</td>
                        <td style="text-align: center;">“ Pour attribution ”</td>
                    </tr>
                    @php $total++; @endphp
                @endif


            {{-- Chargeurs (fusionnés + comptage) --}}
            @php
                $chargeurs = collect($affectarme->chargeurs)
                    ->map(function ($c) {
                        return [
                            'type' => $c->type,
                            'calibre' => $c->calibre->nomCalibrearme ?? 'N/A',
                            'quantite' => $c->pivot->quant_affectchargeur ?? 0,
                        ];
                    })
                    ->merge(
                        $affectarme->reintegrationsChargeurs->map(function ($r) {
                            return [
                                'type' => 'Chargeur réintégré',
                                'calibre' => $r->chargeur->calibre->nomCalibrearme ?? 'N/A',
                                'quantite' => $r->quantite ?? 0,
                            ];
                        })
                    );

                $totalChargeurs = $chargeurs->sum('quantite');
            @endphp

            @if($totalChargeurs > 0)
                <tr>
                    <td style="text-align: center;">{{ sprintf('%02d', $ordre++) }}°</td>
                    <td>
                        @foreach($chargeurs as $item)
                            <strong>Chargeur :</strong> {{ $item['type'] ?? 'N/A' }}<br>
                            <strong>Calibre :</strong> {{ $item['calibre'] }}<br>
                            • …………………………………………………………………………<br>
                        @endforeach
                    </td>
                    <td style="text-align: center;">{{ $totalChargeurs }}/{{ $totalChargeurs }}</td>
                    <td style="text-align: center;">“ Pour attribution ”</td>
                </tr>
                @php $total++; @endphp
            @endif

            {{-- Matériels spécifiques (fusionnés + comptage) --}}
            @php
                $materielsSpecifiques = collect($affectarme->materielspecifiques)
                    ->merge($affectarme->reintegrationsSpecifiques->pluck('materielspecifique'))
                    ->filter(); // Enlève les null
                $countMateriels = $materielsSpecifiques->count();
            @endphp

            @if($countMateriels > 0)
                <tr>
                    <td style="text-align: center;">{{ sprintf('%02d', $ordre++) }}°</td>
                    <td>
                        @foreach($materielsSpecifiques as $mat)
                            <strong>Matériel :</strong> {{ $mat->nomMat ?? 'N/A' }}<br>
                            <strong>Numéro de série :</strong> {{ $mat->num_serie ?? 'N/A' }}<br>
                            …………………………………………………………………………<br>
                        @endforeach
                    </td>
                    <td style="text-align: center;">{{ $countMateriels }}/{{ $countMateriels }}</td>
                    <td style="text-align: center;">“ Pour attribution ”</td>
                </tr>
                @php $total++; @endphp
            @endif
            {{-- Accessoires --}}
            @php
                $accessoires = $affectarme->accessoires;
                $countAccessoires = $accessoires->sum('pivot.quant_affectaccessoire');
            @endphp

            @if($countAccessoires > 0)
                <tr>
                    <td style="text-align: center;">{{ sprintf('%02d', $ordre++) }}°</td>
                    <td>
                        @foreach($accessoires as $acc)
                            <strong>Accessoire :</strong> {{ $acc->nom_access ?? 'N/A' }}<br>
                            <strong>Quantité :</strong> {{ $acc->pivot->quant_affectaccessoire }}<br>
                            <strong>État :</strong> Bon ☐ / Mauvais ☐<br>
                            …………………………………………………………………………<br>
                        @endforeach
                    </td>
                    <td style="text-align: center;">{{ $countAccessoires }}/{{ $countAccessoires }}</td>
                    <td style="text-align: center;">" Pour attribution "</td>
                </tr>
                @php $total++; @endphp
            @endif
            <!-- Total -->
            <tr>
                <td colspan="2" style="text-align: right;"><strong>TOTAL………………………….</strong></td>
                <td style="text-align: center;"><strong>{{ $total }}/{{ $total }}</strong></td>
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

</body>
</html>
