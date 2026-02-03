@extends('index')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h4 class="mb-0"><i class="fas fa-archive"></i> Archive - Année {{ $cloture->annee }}</h4>
                <div class="page-title-right">
                    <a href="{{ route('cloture-annee.export-pdf', $cloture->id) }}" class="btn btn-danger" target="_blank">
                        <i class="fas fa-file-pdf"></i> Exporter en PDF
                    </a>
                    <a href="{{ route('cloture-annee.suivi') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Retour au Suivi
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Informations générales -->
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <h1 class="display-3 text-primary">{{ $cloture->annee }}</h1>
                    <p class="mb-0">Année Clôturée</p>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> Informations de Clôture</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <p class="mb-1"><strong><i class="fas fa-calendar-check"></i> Date de clôture :</strong></p>
                            <p class="text-muted">{{ \Carbon\Carbon::parse($cloture->date_cloture)->format('d/m/Y à H:i') }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <p class="mb-1"><strong><i class="fas fa-user"></i> Clôturé par :</strong></p>
                            <p class="text-muted">{{ $cloture->cloturePar->name ?? 'N/A' }}</p>
                        </div>
                    </div>
                    @if($cloture->commentaire)
                    <div class="row">
                        <div class="col-12">
                            <p class="mb-1"><strong><i class="fas fa-comment"></i> Commentaire :</strong></p>
                            <p class="text-muted">{{ $cloture->commentaire }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques globales -->
    <div class="row mt-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-chart-pie"></i> Statistiques Globales de l'Année {{ $cloture->annee }}</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3 mb-3">
                            <div class="border rounded p-3 bg-light">
                                <h6 class="text-primary"><i class="fas fa-car"></i> Véhicules</h6>
                                <h2 class="text-primary">{{ $cloture->stats_vehicules['total_nombre'] ?? 0 }}</h2>
                                <p class="mb-0 small">besoins validés</p>
                                <hr>
                                <p class="text-primary mb-0">
                                    <strong>{{ number_format($cloture->stats_vehicules['total_montant'] ?? 0, 0, ',', ' ') }} FCFA</strong>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="border rounded p-3 bg-light">
                                <h6 class="text-danger"><i class="fas fa-shield-alt"></i> Armement</h6>
                                <h2 class="text-danger">{{ $cloture->stats_armement['total_nombre'] ?? 0 }}</h2>
                                <p class="mb-0 small">besoins validés</p>
                                <hr>
                                <p class="text-danger mb-0">
                                    <strong>{{ number_format($cloture->stats_armement['total_montant'] ?? 0, 0, ',', ' ') }} FCFA</strong>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="border rounded p-3 bg-light">
                                <h6 class="text-info"><i class="fas fa-laptop"></i> Informatique</h6>
                                <h2 class="text-info">{{ $cloture->stats_informatique['total_nombre'] ?? 0 }}</h2>
                                <p class="mb-0 small">besoins validés</p>
                                <hr>
                                <p class="text-info mb-0">
                                    <strong>{{ number_format($cloture->stats_informatique['total_montant'] ?? 0, 0, ',', ' ') }} FCFA</strong>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="border rounded p-3 bg-light">
                                <h6 class="text-success"><i class="fas fa-broadcast-tower"></i> Transmission</h6>
                                <h2 class="text-success">{{ $cloture->stats_transmission['total_nombre'] ?? 0 }}</h2>
                                <p class="mb-0 small">besoins validés</p>
                                <hr>
                                <p class="text-success mb-0">
                                    <strong>{{ number_format($cloture->stats_transmission['total_montant'] ?? 0, 0, ',', ' ') }} FCFA</strong>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="alert alert-success text-center">
                                <h4 class="mb-0">
                                    <i class="fas fa-calculator"></i> Total Général :
                                    <strong>
                                        {{ number_format(
                                            ($cloture->stats_vehicules['total_montant'] ?? 0) +
                                            ($cloture->stats_armement['total_montant'] ?? 0) +
                                            ($cloture->stats_informatique['total_montant'] ?? 0) +
                                            ($cloture->stats_transmission['total_montant'] ?? 0),
                                            0, ',', ' '
                                        ) }} FCFA
                                    </strong>
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Détail mensuel -->
    <div class="row mt-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-calendar"></i> Besoins Mensuels - Année {{ $cloture->annee }}</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Mois</th>
                                    <th colspan="2" class="text-center">Véhicules</th>
                                    <th colspan="2" class="text-center">Armement</th>
                                    <th colspan="2" class="text-center">Informatique</th>
                                    <th colspan="2" class="text-center">Transmission</th>
                                </tr>
                                <tr class="bg-light">
                                    <th></th>
                                    <th class="text-center">Nombre</th>
                                    <th class="text-center">Montant</th>
                                    <th class="text-center">Nombre</th>
                                    <th class="text-center">Montant</th>
                                    <th class="text-center">Nombre</th>
                                    <th class="text-center">Montant</th>
                                    <th class="text-center">Nombre</th>
                                    <th class="text-center">Montant</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $besoins = $cloture->besoins_mensuels;
                                    $vehicules = collect($besoins['vehicules'] ?? [])->keyBy('mois');
                                    $armement = collect($besoins['armement'] ?? [])->keyBy('mois');
                                    $informatique = collect($besoins['informatique'] ?? [])->keyBy('mois');
                                    $transmission = collect($besoins['transmission'] ?? [])->keyBy('mois');

                                    $mois = $vehicules->keys()
                                        ->merge($armement->keys())
                                        ->merge($informatique->keys())
                                        ->merge($transmission->keys())
                                        ->unique()
                                        ->sort();
                                @endphp

                                @foreach($mois as $m)
                                <tr>
                                    <td><strong>{{ \Carbon\Carbon::parse($m . '-01')->locale('fr')->isoFormat('MMMM YYYY') }}</strong></td>
                                    <!-- Véhicules -->
                                    <td class="text-center">
                                        @if($vehicules->has($m))
                                            <span class="badge badge-primary">{{ $vehicules[$m]['nombre'] ?? 0 }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        {{ $vehicules->has($m) ? number_format($vehicules[$m]['montant'] ?? 0, 0, ',', ' ') : '-' }}
                                    </td>
                                    <!-- Armement -->
                                    <td class="text-center">
                                        @if($armement->has($m))
                                            <span class="badge badge-danger">{{ $armement[$m]['nombre'] ?? 0 }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        {{ $armement->has($m) ? number_format($armement[$m]['montant'] ?? 0, 0, ',', ' ') : '-' }}
                                    </td>
                                    <!-- Informatique -->
                                    <td class="text-center">
                                        @if($informatique->has($m))
                                            <span class="badge badge-info">{{ $informatique[$m]['nombre'] ?? 0 }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        {{ $informatique->has($m) ? number_format($informatique[$m]['montant'] ?? 0, 0, ',', ' ') : '-' }}
                                    </td>
                                    <!-- Transmission -->
                                    <td class="text-center">
                                        @if($transmission->has($m))
                                            <span class="badge badge-success">{{ $transmission[$m]['nombre'] ?? 0 }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        {{ $transmission->has($m) ? number_format($transmission[$m]['montant'] ?? 0, 0, ',', ' ') : '-' }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
