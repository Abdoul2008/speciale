@extends('index')
@section('content')

<div class="content-wrapper">
    <div class="container-fluid">
        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Détails de la Maintenance d'Arme</div>
                            <div>
                                <a href="{{ route('utilisateur.maintenance-armes.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Retour
                                </a>
                                @can('Gestion maintenances armes')
                                    <a href="{{ route('utilisateur.maintenance-armes.edit', $maintenance->id) }}" class="btn btn-warning">
                                        <i class="fas fa-edit"></i> Modifier
                                    </a>
                                @endcan
                            </div>
                        </div>
                        <hr>

                        <div class="row">
                            <!-- Informations générales -->
                            <div class="col-md-6">
                                <div class="card border-primary mb-3">
                                    <div class="card-header bg-primary text-white">
                                        <h5 class="mb-0"><i class="fas fa-info-circle"></i> Informations Générales</h5>
                                    </div>
                                    <div class="card-body">
                                        <table class="table table-borderless">
                                            <tr>
                                                <th width="40%">N° Maintenance:</th>
                                                <td><strong class="text-primary">{{ $maintenance->numero_maintenance }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th>Arme:</th>
                                                <td>
                                                    @if($maintenance->arme_id && $maintenance->arme)
                                                        <span class="badge badge-info">
                                                            <i class="fas fa-gun"></i>
                                                            {{ $maintenance->arme->numero_serie ?? 'N/A' }}
                                                        </span>
                                                    @else
                                                        <span class="badge badge-secondary">
                                                            {{ $maintenance->numero_serie_arme ?? 'Non renseigné' }}
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Statut:</th>
                                                <td>{!! $maintenance->statut_badge !!}</td>
                                            </tr>
                                            <tr>
                                                <th>Date Début:</th>
                                                <td>{{ $maintenance->date_debut ? $maintenance->date_debut->format('d/m/Y') : 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th>Date Fin:</th>
                                                <td>{{ $maintenance->date_fin ? $maintenance->date_fin->format('d/m/Y') : '-' }}</td>
                                            </tr>
                                            <tr>
                                                <th>Coût Total:</th>
                                                <td><strong class="text-success">{{ number_format($maintenance->cout_total, 0, ',', ' ') }} FCFA</strong></td>
                                            </tr>
                                            <tr>
                                                <th>Technicien:</th>
                                                <td>{{ $maintenance->technicien ?? 'Non renseigné' }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>

                                <!-- Pièce jointe -->
                                @if($maintenance->piece_jointe)
                                    <div class="card border-success mb-3">
                                        <div class="card-header bg-success text-white">
                                            <h5 class="mb-0"><i class="fas fa-paperclip"></i> Pièce Jointe</h5>
                                        </div>
                                        <div class="card-body text-center">
                                            <a href="{{ asset('storage/' . $maintenance->piece_jointe) }}"
                                               target="_blank"
                                               class="btn btn-success btn-lg">
                                                <i class="fas fa-download"></i> Télécharger le fichier
                                            </a>
                                            <p class="mt-2 mb-0 text-muted">
                                                <small>{{ basename($maintenance->piece_jointe) }}</small>
                                            </p>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- Détails techniques -->
                            <div class="col-md-6">
                                <div class="card border-danger mb-3">
                                    <div class="card-header bg-danger text-white">
                                        <h5 class="mb-0"><i class="fas fa-tools"></i> Détails Techniques</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <h6 class="text-danger"><i class="fas fa-exclamation-triangle"></i> Problème Signalé</h6>
                                            <p class="border p-2 bg-light">{{ $maintenance->probleme_signale }}</p>
                                        </div>

                                        @if($maintenance->diagnostic)
                                            <div class="mb-3">
                                                <h6 class="text-primary"><i class="fas fa-stethoscope"></i> Diagnostic</h6>
                                                <p class="border p-2 bg-light">{{ $maintenance->diagnostic }}</p>
                                            </div>
                                        @endif

                                        @if($maintenance->actions_effectuees)
                                            <div class="mb-3">
                                                <h6 class="text-success"><i class="fas fa-wrench"></i> Actions Effectuées</h6>
                                                <p class="border p-2 bg-light">{{ $maintenance->actions_effectuees }}</p>
                                            </div>
                                        @endif

                                        @if($maintenance->observation)
                                            <div class="mb-3">
                                                <h6 class="text-info"><i class="fas fa-comment"></i> Observation</h6>
                                                <p class="border p-2 bg-light">{{ $maintenance->observation }}</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informations de suivi -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card border-secondary">
                                    <div class="card-header bg-secondary text-white">
                                        <h5 class="mb-0"><i class="fas fa-history"></i> Informations de Suivi</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p><strong>Créé par:</strong> {{ $maintenance->createdBy->name ?? 'Inconnu' }}</p>
                                                <p><strong>Date de création:</strong> {{ $maintenance->created_at->format('d/m/Y à H:i') }}</p>
                                            </div>
                                            <div class="col-md-6">
                                                <p><strong>Modifié par:</strong> {{ $maintenance->updatedBy->name ?? '-' }}</p>
                                                <p><strong>Dernière modification:</strong> {{ $maintenance->updated_at->format('d/m/Y à H:i') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr>
                        <div class="text-center">
                            @can('Gestion maintenances armes')
                                <a href="{{ route('utilisateur.maintenance-armes.edit', $maintenance->id) }}" class="btn btn-warning">
                                    <i class="fas fa-edit"></i> Modifier
                                </a>
                                <form action="{{ route('utilisateur.maintenance-armes.destroy', $maintenance->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette maintenance ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-trash-alt"></i> Supprimer
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
