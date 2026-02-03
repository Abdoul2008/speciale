@extends('index')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h4 class="mb-0"><i class="fas fa-lock"></i> Clôture d'Année</h4>
                <div class="page-title-right">
                    <a href="{{ route('cloture-annee.suivi') }}" class="btn btn-info">
                        <i class="fas fa-folder-open"></i> Consulter le Suivi
                    </a>
                    @if(!$anneeDejaClotureee)
                    <a href="{{ route('cloture-annee.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nouvelle Clôture
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <h1 class="display-4 text-primary">{{ $anneeCourante }}</h1>
                    <p class="mb-3">Année en Cours</p>
                    @if($anneeDejaClotureee)
                        <span class="badge badge-success badge-lg">
                            <i class="fas fa-check-circle"></i> Année Clôturée
                        </span>
                    @else
                        <span class="badge badge-warning badge-lg">
                            <i class="fas fa-clock"></i> En Activité
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> Instructions</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-check text-success"></i> La clôture archive toutes les statistiques de l'année précédente</li>
                        <li class="mb-2"><i class="fas fa-check text-success"></i> Le dashboard affichera uniquement les données de l'année en cours</li>
                        <li class="mb-2"><i class="fas fa-check text-success"></i> Les archives restent consultables dans le suivi</li>
                        <li class="mb-2"><i class="fas fa-exclamation-triangle text-warning"></i> Cette action est irréversible</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-history"></i> Historique des Clôtures</h5>
                </div>
                <div class="card-body">
                    @if($dernieresClotures->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Année</th>
                                    <th>Date de Clôture</th>
                                    <th>Clôturé par</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($dernieresClotures as $cloture)
                                <tr>
                                    <td>
                                        <strong class="text-primary">{{ $cloture->annee }}</strong>
                                    </td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($cloture->date_cloture)->format('d/m/Y') }}
                                    </td>
                                    <td>
                                        {{ $cloture->cloturePar->name ?? 'N/A' }}
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('cloture-annee.show', $cloture->id) }}" 
                                           class="btn btn-sm btn-info" 
                                           title="Voir les détails">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('cloture-annee.export-pdf', $cloture->id) }}" 
                                           class="btn btn-sm btn-danger" 
                                           title="Exporter en PDF"
                                           target="_blank">
                                            <i class="fas fa-file-pdf"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $dernieresClotures->links() }}
                    </div>
                    @else
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-folder-open fa-3x mb-3"></i>
                        <p>Aucune clôture d'année enregistrée</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
