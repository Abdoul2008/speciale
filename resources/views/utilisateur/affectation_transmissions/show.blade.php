@extends('index')
@section('content')

<div class="content-wrapper">
    <div class="container-fluid">
        @if(session('success'))
            <div id="success-message" style="background-color: green; color: white; padding: 10px; border-radius: 5px;">
                {{ session('success') }}
            </div>
        @endif

        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">
                                <i class="fas fa-exchange-alt"></i> Détails de l'Affectation
                            </div>
                            <div>
                                @if($affectation->is_active)
                                    @can('modifier Affectations transmission')
                                    <a href="{{ route('utilisateur.affectation-transmissions.edit', $affectation->id) }}" class="btn btn-warning">
                                        <i class="fas fa-edit"></i> Modifier
                                    </a>
                                    @endcan
                                    @can('reintegrer Affectations transmission')
                                    <form action="{{ route('utilisateur.affectation-transmissions.reintegrer', $affectation->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Êtes-vous sûr de vouloir réintégrer ce matériel ?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-info">
                                            <i class="fas fa-undo"></i> Réintégrer
                                        </button>
                                    </form>
                                    @endcan
                                @endif
                                <a href="{{ route('utilisateur.affectation-transmissions.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Retour
                                </a>
                            </div>
                        </div>
                        <hr>

                        <!-- Statut -->
                        <div class="alert {{ $affectation->is_active ? 'alert-success' : 'alert-secondary' }}">
                            <h5 class="mb-0">
                                <i class="fas fa-{{ $affectation->is_active ? 'check-circle' : 'times-circle' }}"></i>
                                Statut: <strong>{{ $affectation->is_active ? 'Affectation Active' : 'Matériel Réintégré' }}</strong>
                            </h5>
                        </div>

                        <!-- Informations sur le matériel -->
                        <div class="card mb-3">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fas fa-laptop"></i> Matériel transmission</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <strong><i class="fas fa-tag"></i> Type:</strong>
                                        <p>{{ $affectation->transmission->typeinfo->type ?? 'N/A' }}</p>
                                    </div>
                                    <div class="col-md-4">
                                        <strong><i class="fas fa-file-alt"></i> Désignation:</strong>
                                        <p>{{ $affectation->transmission->designation ?? 'N/A' }}</p>
                                    </div>
                                    <div class="col-md-4">
                                        <strong><i class="fas fa-barcode"></i> N° Série:</strong>
                                        <p>{{ $affectation->transmission->numero_serie ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informations d'affectation -->
                        <div class="card mb-3">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0"><i class="fas fa-info-circle"></i> Détails de l'Affectation</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="border rounded p-3">
                                            <strong><i class="fas fa-user text-info"></i> Bénéficiaire:</strong>
                                            <p class="mb-0 mt-2">
                                                {{ $affectation->nom }} {{ $affectation->prenom }}
                                                @if($affectation->grade)
                                                    <br><small class="text-muted">Grade: {{ $affectation->grade }}</small>
                                                @endif
                                                @if($affectation->fonction)
                                                    <br><small class="text-muted">Motif: {{ $affectation->fonction }}</small>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="border rounded p-3">
                                            <strong><i class="fas fa-building text-primary"></i> Service:</strong>
                                            <p class="mb-0 mt-2">{{ $affectation->service->nom ?? 'Non spécifié' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="border rounded p-3">
                                            <strong><i class="fas fa-calendar-alt text-warning"></i> Date Affectation:</strong>
                                            <p class="mb-0 mt-2">
                                                {{ $affectation->date_affectation ? $affectation->date_affectation->format('d/m/Y') : 'N/A' }}
                                            </p>
                                        </div>
                                    </div>
                                    @if($affectation->date_reintegration)
                                    <div class="col-md-12 mb-3">
                                        <div class="border rounded p-3 bg-light">
                                            <strong><i class="fas fa-undo text-secondary"></i> Date Réintégration:</strong>
                                            <p class="mb-0 mt-2">
                                                {{ $affectation->date_reintegration->format('d/m/Y') }}
                                            </p>
                                        </div>
                                    </div>
                                    @endif
                                    @if($affectation->observation)
                                    <div class="col-md-12">
                                        <div class="border rounded p-3 bg-light">
                                            <strong><i class="fas fa-clipboard-list text-dark"></i> Observation:</strong>
                                            <p class="mb-0 mt-2">{{ $affectation->observation }}</p>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Informations d'audit -->
                        <div class="card">
                            <div class="card-header bg-secondary text-white">
                                <h5 class="mb-0"><i class="fas fa-history"></i> Informations de Suivi</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong><i class="fas fa-user-plus"></i> Créé par:</strong>
                                        <p>
                                            {{ $affectation->createdBy->name ?? 'N/A' }}
                                            <br>
                                            <small class="text-muted">
                                                <i class="fas fa-calendar"></i>
                                                {{ $affectation->created_at ? $affectation->created_at->format('d/m/Y H:i') : 'N/A' }}
                                            </small>
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <strong><i class="fas fa-user-edit"></i> Dernière modification par:</strong>
                                        <p>
                                            {{ $affectation->updatedBy->name ?? 'N/A' }}
                                            <br>
                                            <small class="text-muted">
                                                <i class="fas fa-calendar"></i>
                                                {{ $affectation->updated_at ? $affectation->updated_at->format('d/m/Y H:i') : 'N/A' }}
                                            </small>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="text-center mt-4">
                            @if($affectation->is_active)
                                @can('modifier Affectations transmission')
                                <a href="{{ route('utilisateur.affectation-transmissions.edit', $affectation->id) }}" class="btn btn-warning btn-lg">
                                    <i class="fas fa-edit"></i> Modifier
                                </a>
                                @endcan
                                @can('show Affectations transmission')
                                <a href="{{ route('utilisateur.affectation-transmissions.print', $affectation->id) }}" class="btn btn-primary btn-lg" target="_blank">
                                    <i class="fas fa-print"></i> Imprimer BE
                                </a>
                                @endcan
                                @can('reintegrer Affectations transmission')
                                <form action="{{ route('utilisateur.affectation-transmissions.reintegrer', $affectation->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Êtes-vous sûr de vouloir réintégrer ce matériel ?');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-info btn-lg">
                                        <i class="fas fa-undo"></i> Réintégrer
                                    </button>
                                </form>
                                @endcan
                            @endif
                            @can('supprimer Affectations transmission')
                            <form action="{{ route('utilisateur.affectation-transmissions.destroy', $affectation->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette affectation ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-lg">
                                    <i class="fas fa-trash"></i> Supprimer
                                </button>
                            </form>
                            @endcan
                            <a href="{{ route('utilisateur.affectation-transmissions.index') }}" class="btn btn-secondary btn-lg">
                                <i class="fas fa-arrow-left"></i> Retour à la liste
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    'use strict';

    setTimeout(function() {
        const successMsg = document.getElementById('success-message');
        if (successMsg) successMsg.style.display = 'none';
    }, 5000);
})();
</script>

@endsection

