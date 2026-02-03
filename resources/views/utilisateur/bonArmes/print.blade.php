<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bon pour</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 15px; }
        .header { display: flex; justify-content: space-between; }
        .title { text-align: center; font-weight: bold; margin: 15px 0; }
        .box { border: 1px dashed black; padding: 5px; width: 45%; }
        .flex { display: flex; justify-content: space-between; margin-top: 15px; }
        .observations { border: 1px dashed black; padding: 5px; margin-top: 15px; }
        u { color: blue; }

        .left-column h4 {
            font-family: 'Courier New', monospace;
            white-space: pre;
            margin: 0;
            text-decoration: underline;
            font-size: 18px;
            font-weight: bold;
        }
    </style>
    <style>
    p {
        line-height: 1.5;
    }
</style>
</head>
<body>

    <div class="header">
        <div class="left-column">
                <h4 style="font-size: 20px; font-weight: bold;">{{ str_replace(' ', '  ',strtoupper($initiales->minist1)) }}</h4>
                <h4 style="font-size: 20px; font-weight: bold;">{{ str_replace(' ', ' ',strtoupper($initiales->minist2)) }}</h4>
                <h4 style="font-size: 20px; font-weight: bold;">{{ str_replace(' ', '         ',strtoupper($initiales->corps)) }}</h4>
                <h4 style="font-size: 20px; font-weight: bold;">{{ str_replace('-', '         -        ', strtoupper($initiales->autre)) }}</h4>
                <h4 style="font-size: 20px; font-weight: bold;">{{ strtoupper($initiales->legion) }}</h4>

        </div>
        <div style="text-align: right;">
            <div style="display: inline-block; text-align: center;">
                BURKINA FASO<br>
                <small>La Patrie ou la Mort, Nous Vaincrons</small>
            </div>
        </div>
    </div>

    <p>N° _____________{{ $bon->ordre}}/{{ date('Y') }}__________/{{ strtoupper($bon->creator?->services->libelle) }}</p>

    <h3 class="title">BON POUR {{strtoupper ($bon->motif)}}</h3>

    <p>
        Matériels ci-dessous énuméré au profit de
        <strong> {{ $bon->grade->libelleGrade }} {{ $bon->nom ?? 'N/A' }} {{ $bon->prenom ?? 'N/A' }} N° Inco {{ $bon->inco ?? 'N/A' }}</strong>,
        en service à <strong>{{ strtoupper($bon->service->nom ?? 'N/A') }} </strong>.
    </p>

    @php
    // Fonction pour convertir nombre en lettres avec genre
    $numToWords = function(int $n, string $gender = 'm') {
        if (!class_exists(\NumberFormatter::class)) {
            // Fallback minimal si intl pas installé
            $map = [0=>'zéro',1=>'un',2=>'deux',3=>'trois',4=>'quatre',5=>'cinq',6=>'six',7=>'sept',8=>'huit',9=>'neuf',10=>'dix'];
            $word = $map[$n] ?? (string)$n;
        } else {
            $fmt = new \NumberFormatter('fr', \NumberFormatter::SPELLOUT);
            $word = $fmt->format($n);
        }

        // Ajuste pour le féminin si besoin
        if ($gender === 'f' && $n % 10 === 1 && ($n % 100) !== 11) {
            $word = preg_replace('/\bun$/u', 'une', $word);
        }

        // Majuscule
        return ucfirst($word);
    };
    @endphp

    <ul>
        {{-- Armes --}}
        @php
            $series = $bon->bonArmes->pluck('arme.numero_serie')->filter()->toArray();
            $count = count($series);
        @endphp
        @if($count > 0)
            <li>{{ $numToWords($count, 'f') }} ({{ str_pad($count, 2, '0', STR_PAD_LEFT) }}) {{ \Illuminate\Support\Str::plural('arme', $count) }} ({{ implode(', ', $series) }})</li>
        @endif

        {{-- Matériels spécifiques --}}
        @php
            $seriesSpecifiques = $bon->bonSpecifiques->pluck('materielSpecifique.num_serie')->filter()->toArray();
            $countSpecifiques = count($seriesSpecifiques);
        @endphp
        @if($countSpecifiques > 0)
            <li>{{ $numToWords($countSpecifiques, 'm') }} ({{ str_pad($countSpecifiques, 2, '0', STR_PAD_LEFT) }}) {{ \Illuminate\Support\Str::plural('matériel spécifique', $countSpecifiques) }} ({{ implode(', ', $seriesSpecifiques) }})</li>
        @endif

        {{-- Chargeurs --}}
        @foreach ($bon->bonChargeurs as $item)
            @if($item->quant_bonchargeur > 0)
                <li>{{ $numToWords($item->quant_bonchargeur, 'm') }} ({{ str_pad($item->quant_bonchargeur, 2, '0', STR_PAD_LEFT) }}) {{ \Illuminate\Support\Str::plural('Chargeur de calibre', $item->quant_bonchargeur) }} {{ $item->chargeur->calibre->nomCalibrearme ?? 'Chargeur inconnu' }}</li>
            @endif
        @endforeach

        {{-- Munitions --}}
        @foreach ($bon->bonMunitions as $item)
            @if($item->quant_bonmunition > 0)
                <li>{{ $numToWords($item->quant_bonmunition, 'f') }} ({{ str_pad($item->quant_bonmunition, 2, '0', STR_PAD_LEFT) }}) {{ \Illuminate\Support\Str::plural('Munition de calibre', $item->quant_bonmunition) }} {{ $item->munition->calibre->nomCalibrearme ?? 'Munition inconnue' }}</li>
            @endif
        @endforeach
    </ul>

    <div class="flex" style="line-height: 2;">
        <div class="box">
            Visa du représentant de la {{ strtoupper($bon->creator?->services->libelle) }} à l’enlèvement du matériel ci-dessus énuméré.<br>
            <b>Grade, nom, date et signature</b><br>
            ...{{ strtoupper($bon->user?->name) }}
                {{ strtoupper($bon->user->prename ?? 'N/A') }}...<br><br>
            <b>Date: </b>{{ mb_convert_case(\Carbon\Carbon::parse($bon->date_bon)->translatedFormat('d F Y'), MB_CASE_TITLE, "UTF-8") }}
        </div>
        <div class="box">
            <b>Matériel enlevé par :</b><br>
            Grade, nom et prénom<br>
            {{ $bon->grade->libelleGrade }} {{ $bon->nom ?? 'N/A' }} {{ $bon->prenom ?? 'N/A' }}<br>
            Date : {{ mb_convert_case(\Carbon\Carbon::parse($bon->date_bon)->translatedFormat('d F Y'), MB_CASE_TITLE, "UTF-8") }}<br><br>
            Signature : ...................................
        </div>
    </div>
<br>

    <div class="flex" style="line-height: 2;">
        <div class="box">
            Visa du représentant de la {{ strtoupper($bon->creator?->services->libelle) }} à la réintégration du matériel ci-dessus énuméré.<br>
            <b>Grade, nom, date et signature</b>
        </div>
        <div class="box">
            <b>Matériel reversé par :</b><br>
            Grade, nom et prénom<br>
            Date : ..................<br>
            Signature : ..................<br>
            <b>ETAT DU MATÉRIEL</b>
        </div>
    </div>
<br>
    <div class="observations" style="line-height: 2;">
        <b>Observations sur les matériels</b><br>

        {{-- Armes --}}
        @foreach ($bon->bonArmes as $arme)
            @if(!empty($arme->arme->numero_serie))
                <li>
                    <input type="checkbox" name="etat_arme_{{ $arme->id }}" value="bon" id="arme_bon_{{ $arme->id }}">
                    <label for="arme_bon_{{ $arme->id }}" style="color: green; font-weight: bold;">Bon</label>

                    <input type="checkbox" name="etat_arme_{{ $arme->id }}" value="mauvais" id="arme_mauvais_{{ $arme->id }}">
                    <label for="arme_mauvais_{{ $arme->id }}" style="color: red; font-weight: bold;">Mauvais</label>

                    Arme : {{ $arme->arme->numero_serie }}
                </li>

            @endif
        @endforeach

        {{-- Optiques --}}
        @foreach ($bon->bonSpecifiques as $specifique)
            @if(!empty($specifique->materielSpecifique->num_serie))
                <li>
                    <input type="checkbox" name="etat_specifique_{{ $specifique->id }}" value="bon" id="specifique_bon_{{ $specifique->id }}">
                    <label for="specifique_bon_{{ $specifique->id }}" style="color: green; font-weight: bold;">Bon</label>

                    <input type="checkbox" name="etat_specifique_{{ $specifique->id }}" value="mauvais" id="specifique_mauvais_{{ $specifique->id }}">
                    <label for="specifique_mauvais_{{ $specifique->id }}" style="color: red; font-weight: bold;">Mauvais</label>

                    Optiques : {{ $specifique->materielSpecifique->num_serie }}
                </li>
            @endif
        @endforeach

        {{-- Accessoires --}}
        @foreach ($bon->bonAccessoires as $accessoire)
            @if($accessoire->quant_bonaccessoire > 0)
                <li>
                    <input type="checkbox" name="etat_accessoire_{{ $accessoire->id }}" value="bon" id="accessoire_bon_{{ $accessoire->id }}">
                    <label for="accessoire_bon_{{ $accessoire->id }}" style="color: green; font-weight: bold;">Bon</label>

                    <input type="checkbox" name="etat_accessoire_{{ $accessoire->id }}" value="mauvais" id="accessoire_mauvais_{{ $accessoire->id }}">
                    <label for="accessoire_mauvais_{{ $accessoire->id }}" style="color: red; font-weight: bold;">Mauvais</label>

                    Accessoire : {{ $accessoire->accessoire->nom_access ?? 'inconnu' }} - Quantité : {{ $accessoire->quant_bonaccessoire }}
                </li>
            @endif
        @endforeach

        {{-- Chargeurs --}}
        @foreach ($bon->bonChargeurs as $chargeur)
            @if($chargeur->quant_bonchargeur > 0)
                <li>
                    <input type="checkbox" name="etat_chargeur_{{ $chargeur->id }}" value="bon" id="chargeur_bon_{{ $chargeur->id }}">
                    <label for="chargeur_bon_{{ $chargeur->id }}" style="color: green; font-weight: bold;">Bon</label>

                    <input type="checkbox" name="etat_chargeur_{{ $chargeur->id }}" value="mauvais" id="chargeur_mauvais_{{ $chargeur->id }}">
                    <label for="chargeur_mauvais_{{ $chargeur->id }}" style="color: red; font-weight: bold;">Mauvais</label>

                    Chargeur de calibre {{ $chargeur->chargeur->calibre->nomCalibrearme ?? 'inconnu' }} :
                    Quantité - {{ $chargeur->quant_bonchargeur }}
                </li>
            @endif
        @endforeach

        {{-- Munitions --}}
        @foreach ($bon->bonMunitions as $munition)
            @if($munition->quant_bonmunition > 0)
                <li>
                    <input type="checkbox" name="etat_munition_{{ $munition->id }}" value="bon" id="munition_bon_{{ $munition->id }}">
                    <label for="munition_bon_{{ $munition->id }}" style="color: green; font-weight: bold;">Bon</label>

                    <input type="checkbox" name="etat_munition_{{ $munition->id }}" value="mauvais" id="munition_mauvais_{{ $munition->id }}">
                    <label for="munition_mauvais_{{ $munition->id }}" style="color: red; font-weight: bold;">Mauvais</label>

                    Munition de calibre {{ $munition->munition->calibre->nomCalibrearme ?? 'inconnu' }} :
                    Quantité - {{ $munition->quant_bonmunition }}
                </li>
            @endif
        @endforeach
    </div>

    <script>
        window.onload = function () {
            window.print();
        };
    </script>
</body>
</html>
