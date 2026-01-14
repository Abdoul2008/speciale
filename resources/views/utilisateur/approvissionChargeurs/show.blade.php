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
                <h5 class="mb-0">Détails du conducteur</h5>
                <a href="{{ route('utilisateur.conducteurs.index') }}" class="btn btn-light btn-sm">← Retour</a>
            </div>

            <div class="card-body">
                <p class="mb-3 text-center" style="font-size: 25px;">
                    <strong style="color: rgb(255, 255, 255);">Service :</strong> {{ $conducteur->services->libelle }}
                </p>
                <div class="row fs-5" style="font-size: 25px;">
                    <!-- Colonne de gauche -->
                    <div class="col-md-6">
                        <p class="mb-3"><strong style="color: black;">N° Inco :</strong> {{ $conducteur->inco_conduc }}</p>
                        <p class="mb-3"><strong style="color: black;">Grade :</strong> {{ $conducteur->grades->libelleGrade }}</p>
                        <p class="mb-3"><strong style="color: black;">Nom conducteur :</strong> {{ $conducteur->nom_conduc }}</p>
                        <p class="mb-3"><strong style="color: black;">Prénom conducteur :</strong> {{ $conducteur->prenom_conduc}}</p>
                        <p class="mb-3"><strong style="color: black;">Type permis conducteur :</strong> {{ $conducteur->permis->nomPermi}}</p>
                        <p class="mb-3"><strong style="color: black;">Observation :</strong> {{ $conducteur->observe_conduc ?? 'N/B'}}</p>
                    </div>  
                    <!-- Colonne de droite -->
                    <div class="col-md-6">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
