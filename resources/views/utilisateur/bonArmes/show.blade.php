@extends('index')
@section('title', 'Détails du Bon Armema')
@section('content')

<div class="content-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">

                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title m-0">Détails du Bon #{{ $bonarmema->ordre }}</h5>
                            <div>
                                <a href="{{ route('utilisateur.bonarmements.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Retour
                                </a>
                                @can('modifier Bon armes')
                                <a href="{{ route('utilisateur.bonarmements.edit', $bonarmema->id) }}" class="btn btn-warning ml-2">
                                    <i class="fas fa-edit"></i> Modifier
                                </a>
                                @endcan
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <!-- Colonne gauche -->
                            <div class="col-md-6">
                                <div class="info-box mb-3">
                                    <h5>Informations générales</h5>
                                    <div class="border p-3 rounded">
                                        <div class="mb-2">
                                            <strong>Service :</strong>
                                            <span class="float-right">{{ $bonarmema->service->libelle ?? 'Aucune' }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Demandeur :</strong>
                                            <span class="float-right">{{ $bonarmema->nom }} {{ $bonarmema->prenom }} ({{ $bonarmema->inco }})</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Grade :</strong>
                                            <span class="float-right">{{ $bonarmema->grade->libelleGrade ?? 'Aucune' }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Motif du bon :</strong>
                                            <span class="float-right">{{ $bonarmema->motif ?? 'Aucune' }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Date du bon :</strong>
                                            <span class="float-right">{{ $bonarmema->date_bon->format('d/m/Y') }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Observation :</strong>
                                            <span class="float-right">{{ $bonarmema->observation ?? 'Aucune' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Colonne droite -->
                            <div class="col-md-6">
                                <div class="info-box mb-3">
                                    <h5>Matériels attribués</h5>
                                    <div class="border p-3 rounded">
                                    <div class="row">
                                        <!-- Colonne de gauche -->
                                    <div class="col-md-6">
                                        <div class="mb-2">
                                            <strong>Armes :</strong>
                                            <ul>
                                                @forelse($bonarmema->bonArmes as $item)
                                                    <li>{{ $item->arme->numero_serie ?? 'Non défini' }}</li>
                                                @empty
                                                    <li>Aucune arme</li>
                                                @endforelse
                                            </ul>
                                        </div>

                                        <div class="mb-2">
                                            <strong>Chargeurs :</strong>
                                            <ul>
                                                @forelse($bonarmema->bonChargeurs as $item)
                                                    <li>{{ $item->chargeur->calibre->nomCalibrearme ?? 'Non défini' }} (Qte: {{ $item->quantite }})</li>
                                                @empty
                                                    <li>Aucun chargeur</li>
                                                @endforelse
                                            </ul>
                                        </div>
                                        </div>

                                        <!-- Colonne de gauche -->
                                        <div class="col-md-6">
                                        <div class="mb-2">
                                            <strong>Munitions :</strong>
                                            <ul>
                                                @forelse($bonarmema->bonMunitions as $item)
                                                    <li>{{ $item->munition->calibre->nomCalibrearme ?? 'Non défini' }} (Qte: {{ $item->quantite }})</li>
                                                @empty
                                                    <li>Aucune munition</li>
                                                @endforelse
                                            </ul>
                                        </div>

                                        <div class="mb-2">
                                            <strong>Optiques :</strong>
                                            <ul>
                                                @forelse($bonarmema->bonSpecifiques as $item)
                                                    <li>{{ $item->materielSpecifique->num_serie ?? 'Non défini' }}</li>
                                                @empty
                                                    <li>Aucune Optique</li>
                                                @endforelse
                                            </ul>
                                        </div>

                                        <div class="mb-2">
                                            <strong>Accessoires :</strong>
                                            <ul>
                                                @forelse($bonarmema->bonAccessoires as $item)
                                                    <li>{{ $item->accessoire->nom_access ?? 'Non défini' }} - Quantité: {{ $item->quant_bonaccessoire }}</li>
                                                @empty
                                                    <li>Aucun accessoire</li>
                                                @endforelse
                                            </ul>
                                        </div>
                                    </div>
                                    </div>
                                </div>
                                </div>
                            </div>
                        </div>

                        <!-- Dates -->
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="info-box">
                                    <h5>Suivi</h5>
                                    <div class="border p-3 rounded">
                                        <div class="mb-2">
                                            <strong>Créé le :</strong>
                                            <span class="float-right">{{ $bonarmema->created_at->format('d/m/Y H:i') }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Modifié le :</strong>
                                            <span class="float-right">{{ $bonarmema->updated_at->format('d/m/Y H:i') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div><!-- End card-body -->

                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .info-box h5 {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 1rem;
        color: #333;
        border-bottom: 1px solid #eee;
        padding-bottom: 0.5rem;
    }
</style>

@endsection
