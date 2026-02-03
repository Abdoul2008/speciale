{{-- <!DOCTYPE html>
<html lang="fr">

<body>

    <div class="header-section">
        <div class="left-column">
            <h4>{{ str_replace(' ', '   ', strtoupper($initiales->minist1 ?? '')) }}</h4>
            <h4>{{ str_replace(' ', '  ', strtoupper($initiales->minist2 ?? '')) }}</h4>
            <h4>{{ str_replace(' ', '         ', strtoupper($initiales->corps ?? '')) }}</h4>
            <h4>{{ str_replace('-', '         -        ', strtoupper($initiales->autre ?? '')) }}</h4>
            <h4>{{ strtoupper($initiales->legion ?? '') }}</h4>
        </div>

        <div class="right-column">
            <h4 class="pays">{{ $initiales->pays ?? '' }}</h4>
            <h4 class="devise">{{ $initiales->devise ?? '' }}</h4>
        </div>
    </div>

    <h2>BON DE TRAVAIL N° {{ $bon->id }}</h2>

    <table class="info-table">
        <tr>
            <td><strong>Service:</strong></td>
            <td>{{ $bon->service->libelle ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td><strong>Libellé:</strong></td>
            <td>{{ $bon->libelle_bon }}</td>
        </tr>
        <tr>
            <td><strong>Inconvénient:</strong></td>
            <td>{{ $bon->inco_bon }}</td>
        </tr>
        <tr>
            <td><strong>Date:</strong></td>
            <td>{{ $bon->date_bon->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td><strong>Créé par:</strong></td>
            <td>{{ $bon->user->name ?? 'N/A' }}</td>
        </tr>
    </table>

    <div class="vehicules">
        <h4>Véhicule(s) concerné(s):</h4>
        <ul>
            @foreach($bon->vehicules as $vehicule)
                <li @if($vehicule->pivot->principal) class="principal" @endif>
                    {{ $vehicule->numero_chassis }}
                </li>
            @endforeach
        </ul>
    </div>

    @php
        use Carbon\Carbon;
        Carbon::setLocale('fr');
        $dateFormatted = Carbon::now()->translatedFormat('d F Y');
    @endphp

    <div class="footer">
        <p>{{ $initiales->ville ?? '' }}, le {{ $dateFormatted }}</p>
        <p>Signature: _________________________</p>
        <p>Date: ____/____/______</p>
    </div>

    <div class="no-print" style="text-align: center; margin-top: 30px;">
        <button onclick="window.print()">Imprimer</button>
        <button onclick="window.close()">Fermer</button>
    </div>

    <script>
        window.onload = function () {
            setTimeout(() => window.print(), 500);
        };
    </script>

</body>
</html> --}}


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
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

    <p>N° _____________BON-{{ $bon->id}}/{{ date('Y') }}__________/{{ strtoupper($bon->user->services->libelle) }}</p>

    <h3 class="title">BON POUR {{strtoupper ($bon->libelle_bon)}}</h3>

    <p>
        Matériels ci-dessous énuméré au profit de
        <strong> {{ $bon->name_bon ?? 'N/A' }} N° Inco {{ $bon->inco_bon ?? 'N/A' }}</strong>,
        en service à <strong>{{ strtoupper($bon->serv_bon ?? 'N/A') }} </strong>.
    </p>

    <ul>
            @foreach($bon->vehicules as $vehicule)
                <li @if($vehicule->pivot->principal) class="principal" @endif>
                Un véhicule de marque {{ $vehicule->marques->nomM }}, N° Chassis {{ $vehicule->numero_chassis }}
                </li>
            @endforeach
        </ul>

    <div class="flex" style="line-height: 2;">
        <div class="box">
            Visa du représentant de la {{ strtoupper($bon->user?->services->libelle) }} à l’enlèvement du matériel ci-dessus énuméré.<br>
            <b>Grade, nom, date et signature</b><br>
            ...{{ strtoupper($bon->user->grade?->libelleGrade ?? '') }}
                {{ strtoupper($bon->user->name ?? 'N/A') }}
                {{ strtoupper($bon->user->prename ?? 'N/A') }}...<br><br>
            <b>Date: </b>{{ mb_convert_case(\Carbon\Carbon::parse($bon->date_bon)->translatedFormat('d F Y'), MB_CASE_TITLE, "UTF-8") }}
        </div>
        <div class="box">
            <b>Matériel enlevé par :</b><br>
            Grade, nom et prénom<br>
             {{ $bon->name_bon ?? 'N/A' }}<br>
            Date : {{ mb_convert_case(\Carbon\Carbon::parse($bon->date_bon)->translatedFormat('d F Y'), MB_CASE_TITLE, "UTF-8") }}<br><br>
            Signature : ...................................
        </div>
    </div>
<br>

    <div class="flex" style="line-height: 2;">
        <div class="box">
            Visa du représentant de la {{ strtoupper($bon->user->services->libelle) }} à la réintégration du matériel ci-dessus énuméré.<br>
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
        <b>Observations sur les Véhicules</b><br>
        {{-- Vehicules --}}
        @foreach ($bon->vehicules as $vehicule)
            @if(!empty($vehicule->numero_chassis))
                <li>
                    <input type="checkbox" name="etat_vehicule_{{ $vehicule->id }}" value="bon" id="vehicule_bon_{{ $vehicule->id }}">
                    <label for="vehicule_bon_{{ $vehicule->id }}" style="color: green; font-weight: bold;">Bon</label>

                    <input type="checkbox" name="etat_vehicule_{{ $vehicule->id }}" value="mauvais" id="vehicule_mauvais_{{ $vehicule->id }}">
                    <label for="vehicule_mauvais_{{ $vehicule->id }}" style="color: red; font-weight: bold;">Mauvais</label>

                    Véhicule : {{ $vehicule->numero_chassis }}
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
