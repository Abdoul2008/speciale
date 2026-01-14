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
                <h5 class="mb-0">Détails de la maintenance</h5>
                <a href="{{ route('utilisateur.maintenances.index') }}" class="btn btn-light btn-sm">← Retour</a>
            </div>

            <div class="card-body">
                <p class="mb-3 text-center" style="font-size: 25px;">
                    <strong style="color: rgb(255, 255, 255);">Service :</strong> {{ $maintenance->services->libelle }}
                </p>
                <div class="row fs-5" style="font-size: 25px;">
                    <!-- Colonne de gauche -->
                    <div class="col-md-6">
                        <p class="mb-3"><strong style="color: black;">N° Inco :</strong> {{ $maintenance->inco }}</p>
                        <p class="mb-3"><strong style="color: black;">N° Châssis :</strong> {{ $maintenance->vehicules->numero_chassis?? 'N/#' }}</p>
                        <p class="mb-3"><strong style="color: black;">Immatriculation :</strong> {{ $maintenance->immat_maint }}</p>
                        <p class="mb-3"><strong style="color: black;">Panne declarer :</strong> {{ $maintenance->panne ?? '-' }}</p>
                        <p class="mb-3"><strong style="color: black;">Date de Maintenance :</strong> {{ \Carbon\Carbon::parse($maintenance->date_maint)->format('d/m/Y') }}</p>
                        <p class="mb-3"><strong style="color: black;">Observation :</strong> {{ $maintenance->observe_maint }}</p>
                    </div>  
                    <!-- Colonne de droite -->
                    <!-- Colonne de droite -->
                        <div class="col-md-6">
                            <h5 class="mb-3"><strong style="color: black;">Suivi de maintenance</strong></h5>

                            @forelse($maintenance->suivies as $suivi)
                                <p class="mb-2"><strong style="color: black;">Statut :</strong>
                                    @if($suivi->suivie === 'réparé')
                                        <span class="badge bg-success">Validé</span>
                                    @elseif($suivi->suivie === 'non réparé')
                                        <span class="badge bg-warning text-dark">Non réparé</span>
                                    @else
                                        <span class="badge bg-danger">En cours</span>
                                    @endif
                                </p>
                                <p class="mb-2"><strong style="color: black;">Date fin de réparation :</strong> {{ \Carbon\Carbon::parse($suivi->date_reparation)->format('d/m/Y') }}</p>
                                <p class="mb-2"><strong style="color: black;">Coût :</strong> {{ number_format($suivi->cout_reparation, 0, ',', ' ') }} F CFA</p>
                                <p class="mb-2"><strong style="color: black;">Pièce échangée :</strong> {{ $suivi->piece_echangee ?? '-' }}</p>
                                <p class="mb-3"><strong style="color: black;">Observation :</strong> {{ $suivi->observation ?? '-' }}</p>
                                <hr>
                            @empty
                                <p class="text-danger">Aucun suivi enregistré</p>
                            @endforelse
                        </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
