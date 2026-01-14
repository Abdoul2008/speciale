@extends('index')
@section('content')

<!-- Start wrapper-->
<div id="wrapper">

<!--End topbar header-->

<div class="clearfix"></div>
    
<div class="content-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Détails de l'Affectation #{{ $affectation->id }}</div>
                            <div>
                                <a href="{{ route('utilisateur.affectations.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Retour
                                </a>
                                @can('modifier affectations')
                                <a href="{{ route('utilisateur.affectations.edit', $affectation->id) }}" class="btn btn-warning ml-2">
                                    <i class="fas fa-edit"></i> Modifier
                                </a>
                                @endcan
                            </div>
                        </div>
                        <hr>

                        <div class="row">
                            <!-- Colonne de gauche -->
                            <div class="col-md-6">
                                <div class="info-box mb-3">
                                    <h5>Informations Véhicule</h5>
                                    <div class="border p-3 rounded">
                                        <div class="mb-2">
                                            <strong>Numéro Chassis:</strong> 
                                            <span class="float-right">{{ $affectation->vehicules->numero_chassis ?? 'N/A' }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Marque:</strong> 
                                            <span class="float-right">{{ $affectation->vehicules->marques->nomM ?? 'N/A' }} {{ $affectation->vehicule->modele ?? '' }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Immatriculation:</strong> 
                                            <span class="float-right">{{ $affectation->vehicules->immatriculation ?? 'N/A' }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="info-box mb-3">
                                    <h5>Dates</h5>
                                    <div class="border p-3 rounded">
                                        <div class="mb-2">
                                            <strong>Date d'affectation:</strong> 
                                            <span class="float-right">{{ $affectation->date_affect }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Date de fin:</strong> 
                                            <span class="float-right">
                                                {{ $affectation->date_reint ? $affectation->date_reint : 'En cours' }}
                                            </span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Statut:</strong> 
                                            <span class="float-right">
                                                @if($affectation->date_reint && $affectation->date_reint < now())
                                                    <span class="badge bg-danger">Terminée</span>
                                                @else
                                                    <span class="badge bg-success">Active</span>
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Colonne de droite -->
                            <div class="col-md-6">
                                <div class="info-box mb-3">
                                    <h5>Informations Service</h5>
                                    <div class="border p-3 rounded">
                                        <div class="mb-2">
                                            <strong>Service:</strong> 
                                            <span class="float-right">{{ $affectation->services->libelle ?? 'N/A' }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Modèle:</strong> 
                                            <span class="float-right">{{ $affectation->vehicules->modeles->nomMod ?? 'N/A' }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Type:</strong> 
                                            <span class="float-right">{{ $affectation->vehicules->types->nomT ?? 'N/A' }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="info-box mb-3">
                                    <h5>Autres Informations</h5>
                                    <div class="border p-3 rounded">
                                        <div class="mb-2">
                                            <strong>Créée le:</strong> 
                                            <span class="float-right">{{ $affectation->created_at->format('d/m/Y H:i') }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Dernière modification:</strong> 
                                            <span class="float-right">{{ $affectation->updated_at->format('d/m/Y H:i') }}</span>
                                        </div>
                                        <div>
                                            <strong>Observation:</strong>
                                            <div class="mt-2 p-2 bg-light rounded">
                                                {{ $affectation->observe_affect ?? 'Aucune observation' }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Historique si disponible -->
                        @if($affectation->historique && $affectation->historique->count() > 0)
                        <div class="mt-4">
                            <h5>Historique des modifications</h5>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Utilisateur</th>
                                            <th>Modification</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($affectation->historique as $historique)
                                        <tr>
                                            <td>{{ $historique->created_at->format('d/m/Y H:i') }}</td>
                                            <td>{{ $historique->user->name ?? 'Système' }}</td>
                                            <td>{{ $historique->details }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div><!--End wrapper-->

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