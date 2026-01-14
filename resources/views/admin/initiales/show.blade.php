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
                <h5 class="mb-0">Détails des Initiales</h5>
                <a href="{{ route('admin.initiales.index') }}" class="btn btn-light btn-sm">← Retour</a>
            </div>

            <div class="card-body">
                <p class="mb-3 text-center" style="font-size: 25px;">
                </p>
                <div class="row fs-5" style="font-size: 25px;">
                    <!-- Colonne de gauche -->
                    <div class="col-md-6">
                        <p class="mb-3"><strong style="color: black;">Nom du commandant :</strong> {{ $initiale->nom_cdt }}</p>
                        <p class="mb-3"><strong style="color: black;">Nom du bureau :</strong> {{ $initiale->nom_buro }}</p>
                        <p class="mb-3"><strong style="color: black;">Devise :</strong> {{ $initiale->devise }}</p>
                        <p class="mb-3"><strong style="color: black;">Ministère 1 :</strong> {{ $initiale->minist1 }}</p>
                        <p class="mb-3"><strong style="color: black;">Ministère 2 :</strong> {{ $initiale->minist2 }}</p>
                        <p class="mb-3"><strong style="color: black;">Corps :</strong> {{ $initiale->corps }}</p>
                        <p class="mb-3"><strong style="color: black;">Légion :</strong> {{ $initiale->legion }}</p>
                        <p class="mb-3"><strong style="color: black;">Pays :</strong> {{ $initiale->pays }}</p>
                        <p class="mb-3"><strong style="color: black;">Décoration :</strong> {{ $initiale->decoration }}</p>
                        <p class="mb-3"><strong style="color: black;">Ville :</strong> {{ $initiale->ville }}</p>
                        <p class="mb-3"><strong style="color: black;">Autre :</strong> {{ $initiale->autre ?? '—' }}</p>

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
