@extends('index')
@section('content')

<div id="wrapper">
<div class="clearfix"></div>

<div class="content-wrapper">
    <div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Détails de la Panne : {{ $panne->code_panne }}</h3>
                    <div class="card-tools">
                        @can('modifier Panne')
                        <a href="{{ route('pannes.edit', $panne->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Modifier
                        </a>
                        @endcan
                        <a href="{{ route('pannes.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <div class="row">
                        <!-- Informations principales -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-primary">
                                    <h5 class="card-title mb-0">Informations Principales</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <th width="40%">Code Panne:</th>
                                            <td><strong class="text-primary">{{ $panne->code_panne }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th>Service:</th>
                                            <td>{{ $panne->service->nom ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Déclaré par:</th>
                                            <td>{{ $panne->user->name ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Type de Panne:</th>
                                            <td><span class="badge badge-secondary">{{ $panne->type_panne_libelle }}</span></td>
                                        </tr>
                                        <tr>
                                            <th>Matériel/Équipement/Équipement:</th>
                                            <td>{{ $panne->materiel_concerne ?? 'Non spécifié' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Urgence:</th>
                                            <td>{!! $panne->urgence_badge !!}</td>
                                        </tr>
                                        <tr>
                                            <th>Statut:</th>
                                            <td>{!! $panne->statut_badge !!}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <!-- Dates -->
                            <div class="card mt-3">
                                <div class="card-header bg-info">
                                    <h5 class="card-title mb-0">Dates Importantes</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <th width="40%">Déclaration:</th>
                                            <td>{{ $panne->date_declaration->format('d/m/Y à H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Constat:</th>
                                            <td>{{ $panne->date_constat ? $panne->date_constat->format('d/m/Y') : 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Résolution:</th>
                                            <td>{{ $panne->date_resolution ? $panne->date_resolution->format('d/m/Y à H:i') : 'En cours' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Durée:</th>
                                            <td>
                                                @if($panne->date_resolution)
                                                    {{ $panne->dureeDepuisDeclaration() }} jour(s)
                                                @else
                                                    {{ $panne->dureeDepuisDeclaration() }} jour(s) (en cours)
                                                @endif
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <!-- Coûts -->
                            <div class="card mt-3">
                                <div class="card-header bg-success">
                                    <h5 class="card-title mb-0">Coût</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <th width="40%">Coût Réel:</th>
                                            <td>{{ $panne->cout_reel ? number_format($panne->cout_reel, 0, ',', ' ') . ' FCFA' : 'N/A' }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Description et diagnostic -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-warning">
                                    <h5 class="card-title mb-0">Description de la Panne</h5>
                                </div>
                                <div class="card-body">
                                    <p class="text-justify">{{ $panne->description_panne }}</p>
                                </div>
                            </div>

                            @if($panne->diagnostic)
                            <div class="card mt-3">
                                <div class="card-header bg-info">
                                    <h5 class="card-title mb-0">Diagnostic</h5>
                                </div>
                                <div class="card-body">
                                    <p class="text-justify">{{ $panne->diagnostic }}</p>
                                </div>
                            </div>
                            @endif

                            @if($panne->solution_appliquee)
                            <div class="card mt-3">
                                <div class="card-header bg-success">
                                    <h5 class="card-title mb-0">Solution Appliquée</h5>
                                </div>
                                <div class="card-body">
                                    <p class="text-justify">{{ $panne->solution_appliquee }}</p>
                                </div>
                            </div>
                            @endif

                            @if($panne->observations)
                            <div class="card mt-3">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Observations</h5>
                                </div>
                                <div class="card-body">
                                    <p class="text-justify">{{ $panne->observations }}</p>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Photos -->
                    @if($panne->photos && count($panne->photos) > 0)
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0"><i class="fas fa-images"></i> Photos</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        @foreach($panne->photos as $index => $photo)
                                        <div class="col-md-3 mb-3">
                                            <div class="position-relative">
                                                <img src="{{ Storage::url($photo) }}" class="img-thumbnail" alt="Photo {{ $index + 1 }}" style="height: 200px; object-fit: cover; width: 100%;">
                                                @can('modifier Panne')
                                                <button type="button" class="btn btn-danger btn-sm position-absolute" style="top: 5px; right: 20px;" onclick="deletePhoto({{ $panne->id }}, {{ $index }})">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                                @endcan
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Documents -->
                    @if($panne->documents && count($panne->documents) > 0)
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0"><i class="fas fa-file-alt"></i> Documents</h5>
                                </div>
                                <div class="card-body">
                                    <div class="list-group">
                                        @foreach($panne->documents as $index => $document)
                                        <div class="list-group-item d-flex justify-content-between align-items-center">
                                            <div>
                                                <i class="fas fa-file"></i>
                                                <a href="{{ Storage::url($document['path']) }}" target="_blank">
                                                    {{ $document['nom'] }}
                                                </a>
                                            </div>
                                            @can('modifier Panne')
                                            <button type="button" class="btn btn-danger btn-sm" onclick="deleteDocument({{ $panne->id }}, {{ $index }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            @endcan
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- États de besoin liés -->
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0"><i class="fas fa-list"></i> États de Besoin Liés</h5>
                                    @if($panne->peutCreerBesoin())
                                    <div class="card-tools">
                                        @can('créer Besoin')
                                        <a href="{{ route('pannes.creer-besoin', $panne->id) }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus"></i> Créer État de Besoin
                                        </a>
                                        @endcan
                                    </div>
                                    @endif
                                </div>
                                <div class="card-body">
                                    @if($panne->besoins->count() > 0)
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Désignation</th>
                                                <th>Quantité</th>
                                                <th>Prix Unitaire</th>
                                                <th>Prix Total</th>
                                                <th>Statut</th>
                                                <th>Créé par</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($panne->besoins as $besoin)
                                            <tr>
                                                <td>{{ $besoin->designation }}</td>
                                                <td>{{ $besoin->quantite }}</td>
                                                <td>{{ number_format($besoin->prix_unit, 0, ',', ' ') }} FCFA</td>
                                                <td>{{ number_format($besoin->prix_total, 0, ',', ' ') }} FCFA</td>
                                                <td>{!! $besoin->statut_badge !!}</td>
                                                <td>{{ $besoin->users->name ?? 'N/A' }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    @else
                                    <p class="text-muted text-center">Aucun état de besoin créé pour cette panne</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</div>
</div>

@endsection

@push('scripts')
<script>
function deletePhoto(panneId, index) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cette photo ?')) {
        fetch(`/pannes/${panneId}/photos/${index}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erreur lors de la suppression');
            }
        });
    }
}

function deleteDocument(panneId, index) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce document ?')) {
        fetch(`/pannes/${panneId}/documents/${index}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erreur lors de la suppression');
            }
        });
    }
}
</script>
@endpush
