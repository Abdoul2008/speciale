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
                                <i class="fas fa-info-circle"></i> Détails des Caractéristiques
                            </div>
                            <div>
                                @can('modifier Caractéristiques Matériel Informatique')
                                <a href="{{ route('utilisateur.caracteristiques.edit', $caracteristique->id) }}" class="btn btn-warning">
                                    <i class="fas fa-edit"></i> Modifier
                                </a>
                                @endcan
                                <a href="{{ route('utilisateur.caracteristiques.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Retour
                                </a>
                            </div>
                        </div>
                        <hr>

                        <!-- Informations sur le matériel -->
                        <div class="card mb-3">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fas fa-laptop"></i> Matériel Informatique</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <strong><i class="fas fa-tag"></i> Type:</strong>
                                        <p>{{ $caracteristique->informatique->type ?? 'N/A' }}</p>
                                    </div>
                                    <div class="col-md-4">
                                        <strong><i class="fas fa-industry"></i> Marque:</strong>
                                        <p>{{ $caracteristique->informatique->marque ?? 'N/A' }}</p>
                                    </div>
                                    <div class="col-md-4">
                                        <strong><i class="fas fa-file-alt"></i> Désignation:</strong>
                                        <p>{{ $caracteristique->informatique->designation ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Caractéristiques techniques -->
                        <div class="card mb-3">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0"><i class="fas fa-cogs"></i> Caractéristiques Techniques</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="border rounded p-3">
                                            <strong><i class="fas fa-microchip text-primary"></i> Processeur:</strong>
                                            <p class="mb-0 mt-2">{{ $caracteristique->processeur ?? '-' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="border rounded p-3">
                                            <strong><i class="fas fa-memory text-info"></i> RAM:</strong>
                                            <p class="mb-0 mt-2">
                                                @if($caracteristique->ram)
                                                    <span class="badge badge-info badge-lg">{{ $caracteristique->ram }}</span>
                                                @else
                                                    -
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="border rounded p-3">
                                            <strong><i class="fas fa-hdd text-warning"></i> Disque Dur / SSD:</strong>
                                            <p class="mb-0 mt-2">{{ $caracteristique->disque ?? '-' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="border rounded p-3">
                                            <strong><i class="fas fa-desktop text-secondary"></i> Taille Écran:</strong>
                                            <p class="mb-0 mt-2">{{ $caracteristique->taille_ecran ?? '-' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <div class="border rounded p-3">
                                            <strong><i class="fab fa-windows text-success"></i> Système d'Exploitation:</strong>
                                            <p class="mb-0 mt-2">
                                                @if($caracteristique->systeme)
                                                    <span class="badge badge-success badge-lg">{{ $caracteristique->systeme }}</span>
                                                @else
                                                    -
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    @if($caracteristique->autres_details)
                                        <div class="col-md-12">
                                            <div class="border rounded p-3 bg-light">
                                                <strong><i class="fas fa-clipboard-list text-dark"></i> Autres Détails:</strong>
                                                <p class="mb-0 mt-2">{{ $caracteristique->autres_details }}</p>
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
                                            {{ $caracteristique->createdBy->name ?? 'N/A' }}
                                            <br>
                                            <small class="text-muted">
                                                <i class="fas fa-calendar"></i>
                                                {{ $caracteristique->created_at ? $caracteristique->created_at->format('d/m/Y H:i') : 'N/A' }}
                                            </small>
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <strong><i class="fas fa-user-edit"></i> Dernière modification par:</strong>
                                        <p>
                                            {{ $caracteristique->updatedBy->name ?? 'N/A' }}
                                            <br>
                                            <small class="text-muted">
                                                <i class="fas fa-calendar"></i>
                                                {{ $caracteristique->updated_at ? $caracteristique->updated_at->format('d/m/Y H:i') : 'N/A' }}
                                            </small>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="text-center mt-4">
                            @can('modifier Caractéristiques Matériel Informatique')
                            <a href="{{ route('utilisateur.caracteristiques.edit', $caracteristique->id) }}" class="btn btn-warning btn-lg">
                                <i class="fas fa-edit"></i> Modifier
                            </a>
                            @endcan
                            @can('supprimer Caractéristiques Matériel Informatique')
                            <form action="{{ route('utilisateur.caracteristiques.destroy', $caracteristique->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ces caractéristiques ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-lg">
                                    <i class="fas fa-trash"></i> Supprimer
                                </button>
                            </form>
                            @endcan
                            <a href="{{ route('utilisateur.caracteristiques.index') }}" class="btn btn-secondary btn-lg">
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
