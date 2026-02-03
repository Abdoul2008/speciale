@extends('index')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h4 class="mb-0"><i class="fas fa-lock"></i> Clôture de l'Année {{ $anneeACloturer }}</h4>
                <div class="page-title-right">
                    <a href="{{ route('cloture-annee.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card border-warning">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="fas fa-exclamation-triangle"></i> Attention</h5>
                </div>
                <div class="card-body">
                    <p class="mb-0">
                        Vous êtes sur le point de clôturer l'année <strong>{{ $anneeACloturer }}</strong>.
                        Cette action va archiver toutes les statistiques et le dashboard affichera uniquement les données de l'année en cours.
                        <strong>Cette action est irréversible.</strong>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Prévisualisation des statistiques -->
    <div class="row mt-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-chart-pie"></i> Récapitulatif de l'Année {{ $anneeACloturer }}</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3 mb-3">
                            <div class="border rounded p-3">
                                <h6 class="text-primary">Véhicules</h6>
                                <h3>{{ $statsPreview['vehicules']['total_nombre'] }}</h3>
                                <p class="mb-0 small">besoins validés</p>
                                <p class="text-primary mb-0">
                                    <strong>{{ number_format($statsPreview['vehicules']['total_montant'], 0, ',', ' ') }} FCFA</strong>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="border rounded p-3">
                                <h6 class="text-danger">Armement</h6>
                                <h3>{{ $statsPreview['armement']['total_nombre'] }}</h3>
                                <p class="mb-0 small">besoins validés</p>
                                <p class="text-danger mb-0">
                                    <strong>{{ number_format($statsPreview['armement']['total_montant'], 0, ',', ' ') }} FCFA</strong>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="border rounded p-3">
                                <h6 class="text-info">Informatique</h6>
                                <h3>{{ $statsPreview['informatique']['total_nombre'] }}</h3>
                                <p class="mb-0 small">besoins validés</p>
                                <p class="text-info mb-0">
                                    <strong>{{ number_format($statsPreview['informatique']['total_montant'], 0, ',', ' ') }} FCFA</strong>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="border rounded p-3">
                                <h6 class="text-success">Transmission</h6>
                                <h3>{{ $statsPreview['transmission']['total_nombre'] }}</h3>
                                <p class="mb-0 small">besoins validés</p>
                                <p class="text-success mb-0">
                                    <strong>{{ number_format($statsPreview['transmission']['total_montant'], 0, ',', ' ') }} FCFA</strong>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="alert alert-info">
                                <strong>Total Général : </strong>
                                {{ number_format(
                                    $statsPreview['vehicules']['total_montant'] +
                                    $statsPreview['armement']['total_montant'] +
                                    $statsPreview['informatique']['total_montant'] +
                                    $statsPreview['transmission']['total_montant'],
                                    0, ',', ' '
                                ) }} FCFA
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Formulaire de clôture -->
    <div class="row mt-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-edit"></i> Confirmer la Clôture</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('cloture-annee.store') }}" method="POST" id="formCloture">
                        @csrf
                        <input type="hidden" name="annee" value="{{ $anneeACloturer }}">

                        <div class="form-group">
                            <label for="commentaire">Commentaire (optionnel)</label>
                            <textarea name="commentaire"
                                      id="commentaire"
                                      class="form-control @error('commentaire') is-invalid @enderror"
                                      rows="4"
                                      placeholder="Ajoutez un commentaire sur cette clôture...">{{ old('commentaire') }}</textarea>
                            @error('commentaire')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="confirmation" required>
                                <label class="custom-control-label" for="confirmation">
                                    Je confirme vouloir clôturer l'année {{ $anneeACloturer }} et j'ai bien compris que cette action est irréversible
                                </label>
                            </div>
                        </div>

                        <div class="text-right">
                            <a href="{{ route('cloture-annee.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Annuler
                            </a>
                            <button type="submit" class="btn btn-primary" id="btnCloture" disabled>
                                <i class="fas fa-lock"></i> Clôturer l'Année {{ $anneeACloturer }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Activer le bouton uniquement si la case est cochée
    document.getElementById('confirmation').addEventListener('change', function() {
        document.getElementById('btnCloture').disabled = !this.checked;
    });

    // Confirmation avant envoi
    document.getElementById('formCloture').addEventListener('submit', function(e) {
        if (!confirm('Êtes-vous absolument sûr de vouloir clôturer cette année ? Cette action est irréversible.')) {
            e.preventDefault();
        }
    });
</script>
@endpush
@endsection
