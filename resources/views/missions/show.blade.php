@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-tasks"></i> Détails de la Mission #{{ $mission->id }}
                    </h5>
                    <div>
                        @can('mission.edit')
                        <a href="{{ route('missions.edit', $mission) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Modifier
                        </a>
                        @endcan
                        <a href="{{ route('missions.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                        </div>
                    @endif

                    <!-- Informations générales -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-primary">Informations de la Mission</h6>
                            <table class="table table-sm">
                                <tr>
                                    <th width="40%">Chef de Mission:</th>
                                    <td><strong>{{ $mission->prenom_chef }} {{ $mission->nom_chef }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Date de Début:</th>
                                    <td>{{ $mission->date_debut->format('d/m/Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Durée:</th>
                                    <td>{{ $mission->nombre_mois }} mois</td>
                                </tr>
                                <tr>
                                    <th>Date de Fin:</th>
                                    <td>{{ $mission->date_fin->format('d/m/Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Nombre d'Éléments:</th>
                                    <td><span class="badge bg-info">{{ $mission->nombre_elements }}</span></td>
                                </tr>
                                <tr>
                                    <th>Statut:</th>
                                    <td>
                                        @if($mission->statut === 'en_cours')
                                            <span class="badge bg-primary">En cours</span>
                                        @elseif($mission->statut === 'terminee')
                                            <span class="badge bg-success">Terminée</span>
                                        @else
                                            <span class="badge bg-danger">Annulée</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <div class="col-md-6">
                            <h6 class="text-primary">Informations Complémentaires</h6>
                            <table class="table table-sm">
                                <tr>
                                    <th width="40%">Créée le:</th>
                                    <td>{{ $mission->created_at->format('d/m/Y à H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Créée par:</th>
                                    <td>{{ $mission->createur->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Ordre de Mission:</th>
                                    <td>
                                        @if($mission->ordre_mission)
                                            <a href="{{ asset('storage/' . $mission->ordre_mission) }}"
                                               target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-file-download"></i> Télécharger
                                            </a>
                                        @else
                                            <span class="text-muted">Aucun fichier</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>

                            @if($mission->description)
                            <div class="mt-3">
                                <h6 class="text-primary">Description</h6>
                                <p class="text-muted">{{ $mission->description }}</p>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Demandes par parc -->
                    <h5 class="mb-3"><i class="fas fa-list"></i> Demandes aux Parcs</h5>

                    @php
                        $parcsGroupe = $mission->demandes->groupBy('type_parc');
                        $parcColors = [
                            'informatique' => 'primary',
                            'auto' => 'success',
                            'armement' => 'danger',
                            'transmission' => 'warning',
                            'casernement' => 'info',
                        ];
                    @endphp

                    @forelse($parcsGroupe as $typeParc => $demandes)
                    <div class="card mb-3">
                        <div class="card-header bg-{{ $parcColors[$typeParc] ?? 'secondary' }} text-white">
                            <h6 class="mb-0">
                                <i class="fas fa-{{
                                    $typeParc === 'informatique' ? 'laptop' :
                                    ($typeParc === 'auto' ? 'car' :
                                    ($typeParc === 'armement' ? 'shield-alt' :
                                    ($typeParc === 'transmission' ? 'broadcast-tower' : 'building')))
                                }}"></i>
                                {{ ucfirst($typeParc) }}
                                <span class="badge bg-light text-dark">{{ $demandes->count() }} demande(s)</span>
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-sm table-hover">
                                    <thead>
                                        <tr>
                                            <th>Objet Demandé</th>
                                            <th>Quantité</th>
                                            <th>Observation</th>
                                            <th>Statut</th>
                                            <th>Réponse du Parc</th>
                                            <th>Traité par</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($demandes as $demande)
                                        <tr>
                                            <td><strong>{{ $demande->objet_demande }}</strong></td>
                                            <td><span class="badge bg-secondary">{{ $demande->quantite }}</span></td>
                                            <td>{{ $demande->observation ?? '-' }}</td>
                                            <td>{!! $demande->statut_badge !!}</td>
                                            <td>{{ $demande->reponse_parc ?? '-' }}</td>
                                            <td>
                                                @if($demande->traite_par)
                                                    {{ $demande->traitePar->name }}<br>
                                                    <small class="text-muted">{{ $demande->traite_le->format('d/m/Y') }}</small>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="alert alert-warning">Aucune demande enregistrée pour cette mission.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
