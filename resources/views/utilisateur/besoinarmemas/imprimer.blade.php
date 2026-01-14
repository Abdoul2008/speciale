<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>.</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 30px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        h2 { text-align: center; }
    </style>
   <style>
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
        white-space: pre; /* préserve les espaces */
        width: 100%; /* s’adapte à la largeur */
        text-align: left;
    }
    .left-colum h4 {
        font-family: 'Courier New', monospace;
        font-size: 10pt;
        white-space: pre; /* préserve les espaces */
        width: 100%; /* s’adapte à la largeur */
        text-align: left;
    }

    .right-column {
        top: 0;
        right: 0;
        text-align: right;
        font-family: 'Courier New', monospace;
        font-size: 10pt;
        width: 40%; /* Ajuste selon ta mise en page */
    }

    .right-column .pays {
        text-align: center;
        margin-bottom: 10px;
        text-decoration: underline; /* Soulignement ajouté ici */
    }

    .right-column .devise {
        white-space: nowrap; /* force sur une seule ligne */
        text-align: right;
    }

    .left-column h2,
    .left-column h3,
    .left-column h4,
    .right-column h4 {
        margin: 2px 0;
        font-weight: normal;
    }

    @media print {
        body {
            margin: 0,5cm;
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
    <h4>{{ str_replace(' ', '   ',strtoupper($initiales->minist1)) }}</h4>
    <h4>{{ str_replace(' ', '  ',strtoupper($initiales->minist2)) }}</h4>
    <h4>{{ str_replace(' ', '         ',strtoupper($initiales->corps)) }}</h4>
    <h4>{{ str_replace('-', '         -        ', strtoupper($initiales->autre)) }}</h4>
    <h4>{{ strtoupper($initiales->legion) }}</h4>
    
</div>
<div class="left-colum">
@foreach($besoinarmes->groupBy('numero_groupearme') as $numero => $groupe)
    <div class="groupe">
        <h4>N°___{{ substr($numero, -3) }}/{{ now()->format('Y') }}___/E-B/{{ $initiales->nom_buro }}</h4>
        @foreach($groupe as $besoinarme)
            <!-- Contenu des besoins -->
        @endforeach
    </div>
@endforeach
</div>
</div>

<!-- Partie droite -->
<div class="right-column">
    <h4 class="pays">{{ ($initiales->pays) }}</h4>
    <h4 class="devise" style="text-align: center;">{{ ($initiales->devise) }}</h4>
</div>
</div>
    {{-- <div class="header">


        <h4>{{ $initiales->nom_cdt }}</h4>
        <h4>{{ $initiales->nom_buro }}</h4>
        <h4>{{ $initiales->ville }}</h4>
        <h4>{{ $initiales->decoration }}</h4>
    </div> --}}
    <br>
    <br>
    <br>
    <br>
    <br>

    <h2 style="text-decoration: underline;">{{ strtoupper($libellearme) }}</h2>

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
                        @foreach($besoinarmes as $besoinarme)
                        @php
                            $total = $besoinarme->quantitearme * $besoinarme->prix_unitarme;
                            $totalGeneral += $total;
                        @endphp
                        <tr>
                            <td>{{ $i++ }}</td>
                            <td>{{ strtoupper($besoinarme->designationarme) }}</td>
                            <td>{{ $besoinarme->quantitearme }}</td>
                            <td>{{ number_format($besoinarme->prix_unitarme, 2, ',', ' ') }} F CFA</td>
                            <td>{{ number_format($total, 2, ',', ' ') }} F CFA</td>
                        </tr>
                        @endforeach

                        <!-- Ligne du total général -->
                        <tr>
                            <td colspan="4" style="text-align: center; font-weight: bold;">TOTAL GÉNÉRAL</td>
                            <td style="font-weight: bold;">{{ number_format($totalGeneral, 2, ',', ' ') }} F CFA</td>
                        </tr>
                    </tbody>
                </table>
                <br>
                <br>
<h4 style="text-align: center; font-weight: bold;">Arrêté le présent état à la somme de {{ number_format($totalGeneral, 2, ',', ' ') }} F CFA</h4>
<!-- Partie droite -->

@php
use Carbon\Carbon;
Carbon::setLocale('fr');
$dateFormatted = Carbon::now()->translatedFormat('d F Y');
@endphp
<br><br><br>
<h3 class="pays" style="text-align: right;">{{ $initiales->ville }}, le {{ $dateFormatted }}</h3>
<br><br><br><br><br><br><br>
<h4 style="text-align: center; font-weight: bold;">AVIS DU CHEF DE CORPS</h4>

    <script>
    window.onload = function () {
        window.print();

        // Après impression, redirige automatiquement
        window.onafterprint = function () {
            window.location.href = "{{ route('utilisateur.besoinarmemas.create') }}";
        };
    };
</script>

</body>
</html>
