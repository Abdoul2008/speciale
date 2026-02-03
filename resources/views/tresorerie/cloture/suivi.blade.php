@extends('index')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h4 class="mb-0"><i class="fas fa-folder-open"></i> Suivi des Années Clôturées</h4>
                <div class="page-title-right">
                    <a href="{{ route('cloture-annee.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        @if($clotures->count() > 0)
            @foreach($clotures as $cloture)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 border-primary">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">
                            <i class="fas fa-calendar-alt"></i> Année {{ $cloture->annee }}
                        </h4>
                    </div>
                    <div class="card-body">
                        <p class="mb-2">
                            <strong><i class="fas fa-calendar-check"></i> Date de clôture :</strong><br>
                            {{ \Carbon\Carbon::parse($cloture->date_cloture)->format('d/m/Y à H:i') }}
                        </p>
                        <p class="mb-2">
                            <strong><i class="fas fa-user"></i> Clôturé par :</strong><br>
                            {{ $cloture->cloturePar->name ?? 'N/A' }}
                        </p>

                        <hr>

                        <h6 class="mb-3"><i class="fas fa-chart-bar"></i> Statistiques</h6>

                        <div class="row text-center mb-2">
                            <div class="col-6">
                                <small class="text-muted">Véhicules</small>
                                <h5 class="text-primary mb-0">{{ $cloture->stats_vehicules['total_nombre'] ?? 0 }}</h5>
                                <small>{{ number_format($cloture->stats_vehicules['total_montant'] ?? 0, 0, ',', ' ') }} F</small>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Armement</small>
                                <h5 class="text-danger mb-0">{{ $cloture->stats_armement['total_nombre'] ?? 0 }}</h5>
                                <small>{{ number_format($cloture->stats_armement['total_montant'] ?? 0, 0, ',', ' ') }} F</small>
                            </div>
                        </div>

                        <div class="row text-center">
                            <div class="col-6">
                                <small class="text-muted">Informatique</small>
                                <h5 class="text-info mb-0">{{ $cloture->stats_informatique['total_nombre'] ?? 0 }}</h5>
                                <small>{{ number_format($cloture->stats_informatique['total_montant'] ?? 0, 0, ',', ' ') }} F</small>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Transmission</small>
                                <h5 class="text-success mb-0">{{ $cloture->stats_transmission['total_nombre'] ?? 0 }}</h5>
                                <small>{{ number_format($cloture->stats_transmission['total_montant'] ?? 0, 0, ',', ' ') }} F</small>
                            </div>
                        </div>

                        @if($cloture->commentaire)
                        <hr>
                        <p class="mb-0 small">
                            <strong><i class="fas fa-comment"></i> Commentaire :</strong><br>
                            {{ Str::limit($cloture->commentaire, 100) }}
                        </p>
                        @endif
                    </div>
                    <div class="card-footer">
                        <div class="btn-group btn-block" role="group">
                            <a href="{{ route('cloture-annee.show', $cloture->id) }}" class="btn btn-info">
                                <i class="fas fa-eye"></i> Détail
                            </a>
                            <a href="{{ route('cloture-annee.export-pdf', $cloture->id) }}" class="btn btn-danger" target="_blank">
                                <i class="fas fa-file-pdf"></i> PDF
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        @else
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-folder-open fa-4x text-muted mb-3"></i>
                        <h5 class="text-muted">Aucune année clôturée</h5>
                        <p class="text-muted">Les années clôturées apparaîtront ici</p>
                        <a href="{{ route('cloture-annee.index') }}" class="btn btn-primary mt-3">
                            <i class="fas fa-lock"></i> Effectuer une Clôture
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
