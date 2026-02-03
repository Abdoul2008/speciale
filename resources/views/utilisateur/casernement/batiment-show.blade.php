@extends('index')
@section('content')

<div class="content-wrapper">
    <div class="container-fluid">
        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="card-title m-0">Détails du Bâtiment</h4>
                            <div>
                                @can('modifier batiments')
                                    <a href="{{ route('utilisateur.casernement.batiments.edit', $batiment) }}" class="btn btn-warning btn-sm">
                                        <i class="fa fa-edit"></i> Modifier
                                    </a>
                                @endcan
                                <a href="{{ route('utilisateur.casernement.batiments.index') }}" class="btn btn-secondary btn-sm">
                                    <i class="fa fa-arrow-left"></i> Retour
                                </a>
                            </div>
                        </div>
                        <hr>

                        <div class="row">
                            <!-- Informations principales -->
                            <div class="col-md-6">
                                <h5 class="text-primary">Informations Générales</h5>
                                <table class="table table-bordered">
                                    <tr>
                                        <th width="40%">Code</th>
                                        <td><strong>{{ $batiment->code }}</strong></td>
                                    </tr>
                                    <tr>
                                        <th>Nom</th>
                                        <td>{{ $batiment->nom }}</td>
                                    </tr>
                                    <tr>
                                        <th>Localisation</th>
                                        <td>{{ $batiment->localisation }}</td>
                                    </tr>
                                    <tr>
                                        <th>Nombre d'Étages</th>
                                        <td>{{ $batiment->nombre_etages }}</td>
                                    </tr>
                                    <tr>
                                        <th>Capacité Totale</th>
                                        <td>{{ $batiment->capacite_totale }} personnes</td>
                                    </tr>
                                    <tr>
                                        <th>État</th>
                                        <td>
                                            <span class="badge {{ $batiment->etat_classe }}">
                                                {{ $batiment->etat_libelle }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Responsable</th>
                                        <td>{{ $batiment->responsable->name ?? 'Non défini' }}</td>
                                    </tr>
                                </table>
                            </div>

                            <!-- Statistiques -->
                            <div class="col-md-6">
                                <h5 class="text-primary">Statistiques</h5>
                                <table class="table table-bordered">
                                    <tr>
                                        <th width="40%">Nombre de Chambres</th>
                                        <td><strong>{{ $batiment->nombre_chambres }}</strong></td>
                                    </tr>
                                    <tr>
                                        <th>Taux d'Occupation</th>
                                        <td>
                                            <div class="progress">
                                                <div class="progress-bar {{ $batiment->taux_occupation >= 80 ? 'bg-danger' : ($batiment->taux_occupation >= 60 ? 'bg-warning' : 'bg-success') }}" 
                                                     role="progressbar" 
                                                     style="width: {{ $batiment->taux_occupation }}%">
                                                    {{ number_format($batiment->taux_occupation, 1) }}%
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Date de Construction</th>
                                        <td>{{ $batiment->date_construction ? \Carbon\Carbon::parse($batiment->date_construction)->format('d/m/Y') : 'Non renseignée' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Dernière Rénovation</th>
                                        <td>{{ $batiment->derniere_renovation ? \Carbon\Carbon::parse($batiment->derniere_renovation)->format('d/m/Y') : 'Jamais' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Créé le</th>
                                        <td>{{ $batiment->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Modifié le</th>
                                        <td>{{ $batiment->updated_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <!-- Description et Observations -->
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <h5 class="text-primary">Description</h5>
                                <div class="alert alert-info">
                                    {{ $batiment->description ?: 'Aucune description' }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h5 class="text-primary">Observations</h5>
                                <div class="alert alert-warning">
                                    {{ $batiment->observations ?: 'Aucune observation' }}
                                </div>
                            </div>
                        </div>

                        <!-- Liste des chambres -->
                        <div class="row mt-3">
                            <div class="col-12">
                                <h5 class="text-primary">Chambres du Bâtiment</h5>
                                @if($batiment->chambres->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Numéro</th>
                                                    <th>Étage</th>
                                                    <th>Type</th>
                                                    <th>Capacité</th>
                                                    <th>Occupants</th>
                                                    <th>État</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($batiment->chambres as $chambre)
                                                    <tr>
                                                        <td><strong>{{ $chambre->numero_complet }}</strong></td>
                                                        <td>{{ $chambre->etage }}</td>
                                                        <td>{{ ucfirst(str_replace('_', ' ', $chambre->type)) }}</td>
                                                        <td>{{ $chambre->capacite }}</td>
                                                        <td>{{ $chambre->occupants_actuels }}/{{ $chambre->capacite }}</td>
                                                        <td>
                                                            <span class="badge badge-{{ $chambre->etat == 'disponible' ? 'success' : ($chambre->etat == 'occupee' ? 'warning' : 'danger') }}">
                                                                {{ ucfirst($chambre->etat) }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            @can('voir chambres')
                                                                <a href="{{ route('utilisateur.casernement.chambres.show', $chambre) }}" class="btn btn-info btn-sm">
                                                                    <i class="fa fa-eye"></i>
                                                                </a>
                                                            @endcan
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="alert alert-info">
                                        Aucune chambre enregistrée pour ce bâtiment.
                                        @can('créer chambres')
                                            <a href="{{ route('utilisateur.casernement.chambres.create', ['batiment_id' => $batiment->id]) }}">Créer une chambre</a>
                                        @endcan
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
