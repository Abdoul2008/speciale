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
                <h5 class="mb-0">Détails du Matériel de Transmission</h5>
                <a href="{{ route('utilisateur.transmissions.index') }}" class="btn btn-light btn-sm">← Retour</a>
            </div>

            <div class="card-body">
                <p class="mb-3 text-center" style="font-size: 25px;">
                    <strong style="color: rgb(0, 0, 0);">Service :</strong> {{ $transmission->services->libelle ?? 'N/A' }}
                </p>
                <div class="row fs-5" style="font-size: 20px;">
                    <!-- Colonne de gauche -->
                    <div class="col-md-6">
                        <p class="mb-3"><strong style="color: black;">N° Série :</strong> {{ $transmission->numero_serie }}</p>
                        <p class="mb-3"><strong style="color: black;">Désignation :</strong> {{ $transmission->designation ?? 'N/A' }}</p>
                        <p class="mb-3"><strong style="color: black;">Marque :</strong> {{ $transmission->marque ?? 'N/A' }}</p>
                        <p class="mb-3"><strong style="color: black;">Modèle :</strong> {{ $transmission->modele ?? 'N/A' }}</p>
                        <p class="mb-3"><strong style="color: black;">Type :</strong> {{ $transmission->typeTransmission->nomtype ?? 'N/A' }}</p>
                        <p class="mb-3"><strong style="color: black;">Date d'Acquisition :</strong> {{ \Carbon\Carbon::parse($transmission->date_acquisition)->format('d/m/Y') }}</p>
                    </div>

                    <!-- Photo du matériel -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="photo">Photo du Matériel</label><br>
                            @if($transmission->photo)
                                <img src="{{ asset('storage/' . $transmission->photo) }}"
                                     alt="Photo du matériel"
                                     style="max-width: 300px; max-height: 300px; border-radius: 5px; border: 2px solid #ddd;">
                            @else
                                <p style="font-size: 20px; text-transform: uppercase;">Aucune photo disponible</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="row fs-5" style="font-size: 20px;">
                    <div class="col-md-12">
                        <p class="mb-3"><strong style="color: black;">État :</strong>
                            @if($transmission->etat == 'BON')
                                <span class="badge badge-success">BON</span>
                            @elseif($transmission->etat == 'MOYEN')
                                <span class="badge badge-warning">MOYEN</span>
                            @else
                                <span class="badge badge-danger">MAUVAIS</span>
                            @endif
                        </p>
                        <p class="mb-3"><strong style="color: black;">Couleur :</strong> {{ $transmission->couleur ?? 'N/A' }}</p>
                        <p class="mb-3"><strong style="color: black;">Provenance :</strong> {{ $transmission->provenance ?? 'N/A' }}</p>
                        <p class="mb-3"><strong style="color: black;">Observation :</strong> {{ $transmission->observation ?? 'N/A' }}</p>
                    </div>
                </div>

                <div class="mt-4">
                    <a href="{{ route('utilisateur.transmissions.index') }}" class="btn btn-secondary">Retour</a>
                    @can('modifier Materiel Transmission')
                    <a href="{{ route('utilisateur.transmissions.edit', $transmission->id) }}" class="btn btn-warning">Modifier</a>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
