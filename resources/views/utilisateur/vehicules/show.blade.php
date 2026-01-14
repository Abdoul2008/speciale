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
                <h5 class="mb-0">Détails du véhicule</h5>
                <a href="{{ route('utilisateur.vehicules.index') }}" class="btn btn-light btn-sm">← Retour</a>
            </div>

            <div class="card-body">
                <p class="mb-3 text-center" style="font-size: 25px;">
                    <strong style="color: rgb(255, 255, 255);">Service :</strong> {{ $vehicule->services->libelle }}
                </p>
                <div class="row fs-5" style="font-size: 25px;">
                    <!-- Colonne de gauche -->
                    <div class="col-md-6">
                        <p class="mb-3"><strong style="color: black;">N° Châssis :</strong> {{ $vehicule->numero_chassis }}</p>
                        <p class="mb-3"><strong style="color: black;">Immatriculation :</strong> {{ $vehicule->immatriculation }}</p>
                        <p class="mb-3"><strong style="color: black;">Marque :</strong> {{ $vehicule->marques->nomM ?? '-' }}</p>
                        <p class="mb-3"><strong style="color: black;">Date de manufacture :</strong> {{ \Carbon\Carbon::parse($vehicule->date_manufacture)->format('d/m/Y') }}</p>
                        <p class="mb-3"><strong style="color: black;">État :</strong> {{ $vehicule->etat }}</p>
                    </div>
                    <div class="form-group">
                      <label for="photo">Photo du vehicule</label><br>
                      @if($vehicule->photo)
                          <img src="{{ asset('storage/' . $vehicule->photo) }}" 
                               alt="Photo du vehicule" 
                               style="max-width: 300px; max-height: 300px; border-radius: 5px; border: 2px solid #ddd;">
                      @else
                          <p style="font-size: 20px; text-transform: uppercase;">Aucune photo disponible</p>
                      @endif
                  </div>
                    <!-- Colonne de droite -->
                    <div class="col-md-6">
                        <p class="mb-3"><strong style="color: black;">Modèle :</strong> {{ $vehicule->modeles->nomMod ?? '-' }}</p>
                        <p class="mb-3"><strong style="color: black;">Type :</strong> {{ $vehicule->types->nomT ?? '-' }}</p>
                        <p class="mb-3"><strong style="color: black;">Couleur :</strong> {{ $vehicule->couleur }}</p>
                        <p class="mb-3"><strong style="color: black;">Provenance :</strong> {{ $vehicule->provenance }}</p>
                        <p class="mb-3"><strong style="color: black;">Observation :</strong> {{ $vehicule->observation }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
