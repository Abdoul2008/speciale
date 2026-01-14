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
                            <div class="card-title m-0">Détails du Chargeur #{{ $chargeur->id }}</div>
                            <div>
                                <a href="{{ route('utilisateur.chargeurs.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Retour
                                </a>
                                @can('modifier chargeurs')
                                <a href="{{ route('utilisateur.chargeurs.edit', $chargeur->id) }}" class="btn btn-warning ml-2">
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
                                    <h5>Informations Générales</h5>
                                    <div class="border p-3 rounded">
                                        <div class="mb-2">
                                            <strong>Service:</strong> 
                                            <span class="float-right">{{ $chargeur->service->libelle ?? 'N/A' }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Matériau:</strong> 
                                            <span class="float-right">{{ $chargeur->materiau ?? 'N/A' }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Capacité:</strong> 
                                            <span class="float-right">{{ $chargeur->capacite ?? 'N/A' }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>État:</strong> 
                                            <span class="float-right">{{ $chargeur->etat ?? 'N/A' }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="info-box mb-3">
                                    <h5>Dates</h5>
                                    <div class="border p-3 rounded">
                                        <div class="mb-2">
                                            <strong>Date d'acquisition:</strong> 
                                            <span class="float-right">{{ $chargeur->date_aqui ? $chargeur->date_aqui->format('d/m/Y') : 'N/A' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Colonne de droite -->
                            <div class="col-md-6">
                                <div class="info-box mb-3">
                                    <h5>Informations Techniques</h5>
                                    <div class="border p-3 rounded">
                                        <div class="mb-2">
                                            <strong>Calibre:</strong> 
                                            <span class="float-right">{{ $chargeur->calibre->nomCalibrearme ?? 'N/A' }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Observation:</strong> 
                                            <span class="float-right">{{ $chargeur->observe_chargeur ?? 'Aucune observation' }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Autre:</strong> 
                                            <span class="float-right">{{ $chargeur->autre ?? '-' }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="info-box mb-3">
                                    <h5>Informations de gestion</h5>
                                    <div class="border p-3 rounded">
                                        <div class="mb-2">
                                            <strong>Créé le:</strong> 
                                            <span class="float-right">{{ $chargeur->created_at->format('d/m/Y H:i') }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Dernière modification:</strong> 
                                            <span class="float-right">{{ $chargeur->updated_at->format('d/m/Y H:i') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Historique si tu as une relation similaire --}}
                        @if($chargeur->historique && $chargeur->historique->count() > 0)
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
                                        @foreach($chargeur->historique as $historique)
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
