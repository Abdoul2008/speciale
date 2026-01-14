@extends('index')
@section('content')

<!-- Start wrapper-->
<div id="wrapper">
<div class="clearfix"></div>

<div class="content-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Détails du Bon #{{ $bon->id }}</div>
                            <div>
                                <a href="{{ route('utilisateur.bons.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Retour
                                </a>
                                @can('modifier bons')
                                <a href="{{ route('utilisateur.bons.edit', $bon->id) }}" class="btn btn-warning ml-2">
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
                                    <h5>Informations du Bon</h5>
                                    <div class="border p-3 rounded">
                                        <div class="mb-2">
                                            <strong>Libellé:</strong>
                                            <span class="float-right">{{ $bon->libelle_bon }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Date:</strong>
                                            <span class="float-right">{{ \Carbon\Carbon::parse($bon->date_bon)->format('d/m/Y') }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Initiateur:</strong>
                                            <span class="float-right">{{ $bon->inco_bon ?? 'N/A' }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Responsable:</strong>
                                            <span class="float-right">{{ $bon->name_bon ?? 'N/A' }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Service:</strong>
                                            <span class="float-right">{{ $bon->serv_bon ?? 'N/A' }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Statut:</strong>
                                            <span class="float-right">
                                                @php
                                                    $statusColors = [
                                                        'en attente' => 'warning',
                                                        'reintegrer' => 'info',
                                                        'validé' => 'success',
                                                        'rejeté' => 'danger'
                                                    ];
                                                @endphp
                                                <span class="badge bg-{{ $statusColors[$bon->etat_bon] ?? 'secondary' }}">
                                                    {{ ucfirst($bon->etat_bon) }}
                                                </span>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="info-box mb-3">
                                    <h5>Observation</h5>
                                    <div class="border p-3 rounded bg-light">
                                        {{ $bon->obs_bon ?? 'Aucune observation' }}
                                    </div>
                                </div>
                            </div>

                            <!-- Colonne droite -->
                            <div class="col-md-6">
                                <div class="info-box mb-3">
                                    <h5>Véhicules concernés</h5>
                                    <div class="border p-3 rounded">
                                        @if($bon->vehicules && $bon->vehicules->count() > 0)
                                            <ul class="list-group">
                                                @foreach($bon->vehicules as $vehicule)
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                    <span>{{ $vehicule->immatriculation }} - {{ $vehicule->marques->nomM ?? '' }} {{ $vehicule->modeles->nomMod ?? '' }}</span>
                                                    <span class="text-muted">Chassis: {{ $vehicule->numero_chassis }}</span>
                                                </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <p>Aucun véhicule associé.</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="info-box mb-3">
                                    <h5>Historique</h5>
                                    <div class="border p-3 rounded">
                                        <div class="mb-2">
                                            <strong>Créé le:</strong>
                                            <span class="float-right">{{ $bon->created_at->format('d/m/Y H:i') }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Dernière modification:</strong>
                                            <span class="float-right">{{ $bon->updated_at->format('d/m/Y H:i') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Historique des modifications (facultatif) -->
                        @if($bon->historique && $bon->historique->count() > 0)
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
                                        @foreach($bon->historique as $historique)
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
