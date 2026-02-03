@extends('index')
@section('content')

<div class="content-wrapper">
    <div class="container-fluid">
        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Détails de l'Accessoire</div>
                            <a href="{{ route('utilisateur.accessoires.index') }}" class="btn btn-sm btn-secondary">
                                <i class="fa fa-arrow-left"></i> Retour
                            </a>
                        </div>
                        <hr>

                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Nom :</strong> {{ $accessoire->nom_access }}</p>
                                <p><strong>Quantité :</strong> {{ $accessoire->quantite_access }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Type :</strong> {{ $accessoire->type_access ?? 'N/A' }}</p>
                                <p><strong>Créé le :</strong> {{ $accessoire->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>

                        @if($accessoire->observation_access)
                            <div class="row mt-3">
                                <div class="col-12">
                                    <p><strong>Observation :</strong></p>
                                    <div class="alert alert-info">
                                        {{ $accessoire->observation_access }}
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="row mt-4">
                            <div class="col-12">
                                @can('modifier accessoires')
                                    <a href="{{ route('utilisateur.accessoires.edit', $accessoire->id) }}" class="btn btn-warning">
                                        <i class="fas fa-edit"></i> Modifier
                                    </a>
                                @endcan

                                @can('supprimer accessoires')
                                    <form action="{{ route('utilisateur.accessoires.destroy', $accessoire->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Êtes-vous sûr?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">
                                            <i class="fas fa-trash-alt"></i> Supprimer
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
