@extends('index')

@section('content')

<div class="content-wrapper">
    <div class="container-fluid mt-4">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card shadow">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Détails de l'affectation</h5>
                <a href="{{ route('utilisateur.affectations.index') }}" class="btn btn-light btn-sm">← Retour</a>
            </div>

            <div class="card-body">
                <p class="mb-3 text-center" style="font-size: 25px;">
                    <strong style="color: rgb(255, 255, 255);">Service :</strong> {{ $affectation->services->libelle }}
                </p>
                <div class="row fs-5" style="font-size: 25px;">
                    <!-- Colonne de gauche -->
                    <div class="col-md-6">
                        <p class="mb-3"><strong style="color: black;">Date d'affectation :</strong> {{ $affectation->date_affect }}</p>
                        <p class="mb-3"><strong style="color: black;">N° Chassis :</strong> {{ $affectation->vehicules->numero_chassis ?? 'N/A'}}</p>
                        <p class="mb-3"><strong style="color: black;">Date de Fabrication :</strong> {{ $affectation->vehicules->date_manufacture ?? 'N/A'}}</p>
                        <p class="mb-3"><strong style="color: black;">provenance du vehicule :</strong> {{ $affectation->vehicules->provenance ?? 'N/A'}}</p>
                        <p class="mb-3"><strong style="color: black;">Marque du vehicule :</strong> {{ $affectation->vehicules->marques->nomM ?? 'N/A'}}</p>
                    </div>  
                    <!-- Colonne de droite -->
                    <div class="col-md-6">
                        <p class="mb-3"><strong style="color: black;">Type de vehicule :</strong> {{ $affectation->vehicules->types->nomT ?? 'N/A'}}</p>
                        <p class="mb-3"><strong style="color: black;">Etat du vehicule :</strong> {{ $affectation->vehicules->etat ?? 'N/A'}}</p>
                        <p class="mb-3"><strong style="color: black;">Couleur du vehicule :</strong> {{ $affectation->vehicules->couleur ?? 'N/A'}}</p>
                        <p class="mb-3"><strong style="color: black;">Modele du vehicule :</strong> {{ $affectation->vehicules->modeles->nomMod ?? 'N/A' }}</p>
                        <p class="mb-3"><strong style="color: black;">Observation :</strong> {{ $affectation->observe_affect }}</p>
                    </div>
                </div>
                {{-- <p class="mb-3"><strong style="color: black;">Date réintégration du vehicule :</strong> {{ $affectation->date_reint->format('d/m/Y') ?? 'N/A' }}</p> --}}
                <p class="mb-3 text-center" style="font-size: 25px;"><strong style="color: black;">Date réintégration du vehicule :</strong> @if ($affectation->date_reint)
                        {{ \Carbon\Carbon::parse($affectation->date_reint)->format('d/m/Y') }}
                    @else
                        Véhicule toujours affecté au service {{ $affectation->services->libelle }}
                    @endif
                </p>
            </div>
        </div>
    </div>
</div>

@endsection
