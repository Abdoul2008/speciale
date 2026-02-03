<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Recherche Parc Armement - {{ strtoupper($typeEntite) }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
        }
        h1 {
            text-align: center;
            font-size: 18px;
            margin-bottom: 5px;
        }
        .subtitle {
            text-align: center;
            font-size: 12px;
            margin-bottom: 20px;
            color: #666;
        }
        .info {
            margin-bottom: 15px;
            font-size: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
        }
        th {
            background-color: #2c3e50;
            color: white;
            padding: 8px 5px;
            text-align: left;
            font-weight: bold;
        }
        td {
            border: 1px solid #ddd;
            padding: 6px 5px;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
        }
        .badge-success {
            background-color: #28a745;
            color: white;
        }
        .badge-warning {
            background-color: #ffc107;
            color: #333;
        }
        .badge-danger {
            background-color: #dc3545;
            color: white;
        }
    </style>
</head>
<body>
    <h1>RAPPORT DE RECHERCHE AVANCÉE</h1>
    <div class="subtitle">PARC ARMEMENT - {{ strtoupper(str_replace('_', ' ', $typeEntite)) }}</div>

    <div class="info">
        <strong>Date d'impression :</strong> {{ date('d/m/Y à H:i:s') }}<br>
        <strong>Nombre de résultats :</strong> {{ $resultats->count() }}
    </div>

    <table>
        <thead>
            <tr>
                @if($typeEntite == 'armes')
                    <th>N° Série</th>
                    <th>Catégorie</th>
                    <th>Type</th>
                    <th>Marque</th>
                    <th>Calibre</th>
                    <th>État</th>
                    <th>Service</th>
                @elseif($typeEntite == 'munitions')
                    <th>Catégorie</th>
                    <th>Lot Fabrication</th>
                    <th>Calibre</th>
                    <th>Marque</th>
                    <th>Quantité</th>
                    <th>Date Péremption</th>
                @elseif($typeEntite == 'chargeurs')
                    <th>Matériau</th>
                    <th>Capacité</th>
                    <th>État</th>
                    <th>Calibre</th>
                    <th>Quantité</th>
                    <th>Service</th>
                @elseif($typeEntite == 'accessoires')
                    <th>Nom</th>
                    <th>Type</th>
                    <th>Quantité</th>
                    <th>Observation</th>
                @elseif($typeEntite == 'materiel_specifique')
                    <th>N° Série</th>
                    <th>Nom Matériel</th>
                    <th>Date Création</th>
                @elseif($typeEntite == 'affectations')
                    <th>Ordre</th>
                    <th>Nom & Prénom</th>
                    <th>INCO</th>
                    <th>Grade</th>
                    <th>Date Affectation</th>
                @elseif($typeEntite == 'etat_besoins')
                    <th>Désignation</th>
                    <th>Quantité</th>
                    <th>État</th>
                    <th>Prix Unit.</th>
                    <th>Prix Total</th>
                    <th>N° Groupe</th>
                @elseif($typeEntite == 'bons')
                    <th>Ordre</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Grade</th>
                    <th>Service</th>
                    <th>Date Bon</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach($resultats as $item)
            <tr>
                @if($typeEntite == 'armes')
                    <td>{{ $item->numero_serie }}</td>
                    <td>{{ $item->categories->nomCategorie ?? '-' }}</td>
                    <td>{{ $item->typearmes->nomTypearme ?? '-' }}</td>
                    <td>{{ $item->marquearmes->nomMarquearme ?? '-' }}</td>
                    <td>{{ $item->calibres->nomCalibrearme ?? '-' }}</td>
                    <td>
                        <span class="badge badge-{{ $item->etat == 'Bon' ? 'success' : ($item->etat == 'Moyen' ? 'warning' : 'danger') }}">
                            {{ $item->etat }}
                        </span>
                    </td>
                    <td>{{ $item->services->nom ?? '-' }}</td>
                @elseif($typeEntite == 'munitions')
                    <td>{{ $item->cat_munition }}</td>
                    <td>{{ $item->lot_fabrication }}</td>
                    <td>{{ $item->calibre->nomCalibrearme ?? '-' }}</td>
                    <td>{{ $item->marquearme->nomMarquearme ?? '-' }}</td>
                    <td>{{ $item->quant_munition }}</td>
                    <td>{{ $item->date_peremption }}</td>
                @elseif($typeEntite == 'chargeurs')
                    <td>{{ $item->materiau }}</td>
                    <td>{{ $item->capacite }}</td>
                    <td>
                        <span class="badge badge-{{ $item->etat == 'Bon' ? 'success' : ($item->etat == 'Moyen' ? 'warning' : 'danger') }}">
                            {{ $item->etat }}
                        </span>
                    </td>
                    <td>{{ $item->calibre->nomCalibrearme ?? '-' }}</td>
                    <td>{{ $item->quant_chargeur }}</td>
                    <td>{{ $item->service->nom ?? '-' }}</td>
                @elseif($typeEntite == 'accessoires')
                    <td>{{ $item->nom_access }}</td>
                    <td>{{ $item->type_access }}</td>
                    <td>{{ $item->quantite_access }}</td>
                    <td>{{ $item->observation_access ?? '-' }}</td>
                @elseif($typeEntite == 'materiel_specifique')
                    <td>{{ $item->num_serie }}</td>
                    <td>{{ $item->nomMat }}</td>
                    <td>{{ $item->created_at->format('d/m/Y') }}</td>
                @elseif($typeEntite == 'affectations')
                    <td>{{ $item->ordre }}</td>
                    <td>{{ $item->nom_prenomaffect }}</td>
                    <td>{{ $item->inco_affect }}</td>
                    <td>{{ $item->grade->nom ?? '-' }}</td>
                    <td>{{ $item->date_affect }}</td>
                @elseif($typeEntite == 'etat_besoins')
                    <td>{{ $item->designationarme }}</td>
                    <td>{{ $item->quantitearme }}</td>
                    <td>{{ $item->etat }}</td>
                    <td>{{ number_format($item->prix_unitarme, 0, ',', ' ') }}</td>
                    <td>{{ number_format($item->prix_totalarme, 0, ',', ' ') }}</td>
                    <td>{{ $item->numero_groupearme }}</td>
                @elseif($typeEntite == 'bons')
                    <td>{{ $item->ordre }}</td>
                    <td>{{ $item->nom }}</td>
                    <td>{{ $item->prenom }}</td>
                    <td>{{ $item->grade->nom ?? '-' }}</td>
                    <td>{{ $item->service->nom ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->date_bon)->format('d/m/Y') }}</td>
                @endif
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
