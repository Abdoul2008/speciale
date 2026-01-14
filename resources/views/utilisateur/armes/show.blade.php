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
                <h5 class="mb-0">Détails des armes</h5>
                <a href="{{ route('utilisateur.armes.index') }}" class="btn btn-light btn-sm">← Retour</a>
            </div>

            <div class="card-body">
                <p class="mb-3 text-center" style="font-size: 25px;">
                    <strong style="color: rgb(255, 255, 255);">Service :</strong> {{ $arme->services->libelle }}
                </p>
                <div class="row fs-5" style="font-size: 25px;">
                    <!-- Colonne de gauche -->
                    <div class="col-md-6">
                        <p class="mb-3"><strong style="color: black;">N° Serie :</strong> {{ $arme->numero_serie }}</p>
                        <p class="mb-3"><strong style="color: black;">Categorie :</strong> {{ $arme->categories->nomCategorie }}</p>
                        <p class="mb-3"><strong style="color: black;">Marque :</strong> {{ $arme->marquearmes->nomMarquearme ?? '-' }}</p>
                        <p class="mb-3"><strong style="color: black;">Type :</strong> {{ $arme->typearmes->nomTypearme ?? '-' }}</p>
                        <p class="mb-3"><strong style="color: black;">Calibre :</strong> {{ $arme->calibrearmes->nomCalibrearme ?? '-' }}</p>
                        <p class="mb-3"><strong style="color: black;">État :</strong> {{ $arme->etat }}</p>
                    </div>
                    <div class="form-group">
                      <label for="photo">Photo du arme</label><br>
                      @if($arme->photo)
                          <img src="{{ asset('storage/' . $arme->photo) }}" 
                               alt="Photo du arme" 
                               style="max-width: 300px; max-height: 300px; border-radius: 5px; border: 2px solid #ddd;">
                      @else
                          <p style="font-size: 20px; text-transform: uppercase;">Aucune photo disponible</p>
                      @endif
                  </div>
                    <!-- Colonne de droite -->
                    <div class="col-md-6">
                        <p class="mb-3"><strong style="color: black;">Couleur :</strong> {{ $arme->couleur }}</p>
                        <p class="mb-3"><strong style="color: black;">Provenance :</strong> {{ $arme->provenance }}</p>
                        <p class="mb-3"><strong style="color: black;">Date de creation :</strong> {{ \Carbon\Carbon::parse($arme->date_creation)->format('d/m/Y') }}</p>
                        <p class="mb-3"><strong style="color: black;">Observation :</strong> {{ $arme->observation }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
