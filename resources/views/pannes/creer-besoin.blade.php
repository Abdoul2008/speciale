@extends('index')
@section('content')

<div id="wrapper">
<div class="clearfix"></div>

<div class="content-wrapper">
    <div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Créer État de Besoin pour : {{ $panne->code_panne }}</h3>
                    <div class="card-tools">
                        <a href="{{ route('pannes.show', $panne->id) }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Résumé de la panne -->
                    <div class="alert alert-info">
                        <h5><i class="fas fa-info-circle"></i> Informations de la Panne</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Code:</strong> {{ $panne->code_panne }}<br>
                                <strong>Service:</strong> {{ $panne->service->nom ?? 'N/A' }}<br>
                                <strong>Type de Panne:</strong> {{ $panne->type_panne_libelle }}<br>
                            </div>
                            <div class="col-md-6">
                                <strong>Matériel/Équipement:</strong> {{ $panne->materiel_concerne ?? 'N/A' }}<br>
                                <strong>Urgence:</strong> {!! $panne->urgence_badge !!}<br>
                                <strong>Description:</strong> {{ Str::limit($panne->description_panne, 100) }}
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('pannes.store-besoin', $panne->id) }}" method="POST">
                        @csrf

                        <div class="card">
                            <div class="card-header bg-primary">
                                <h5 class="card-title mb-0">État de Besoin</h5>
                            </div>
                            <div class="card-body">
                                <div id="besoins-container">
                                    <div class="besoin-item mb-3 p-3 border rounded">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Désignation <span class="text-danger">*</span></label>
                                                    <input type="text" name="designation" class="form-control @error('designation') is-invalid @enderror" value="{{ old('designation') }}" required placeholder="Ex: Carte mère, Disque dur, etc.">
                                                    @error('designation')
                                                        <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>Quantité <span class="text-danger">*</span></label>
                                                    <input type="number" name="quantite" class="form-control quantite @error('quantite') is-invalid @enderror" value="{{ old('quantite', 1) }}" required min="1" step="1">
                                                    @error('quantite')
                                                        <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Prix Unitaire (FCFA)</label>
                                                    <input type="number" name="prix_unit" class="form-control prix-unit @error('prix_unit') is-invalid @enderror" value="{{ old('prix_unit') }}" min="0" step="0.01" placeholder="0">
                                                    @error('prix_unit')
                                                        <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Prix Total (FCFA)</label>
                                                    <input type="text" class="form-control prix-total" readonly placeholder="0">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Observations</label>
                                                    <textarea name="observeB" rows="2" class="form-control @error('observeB') is-invalid @enderror" placeholder="Précisions supplémentaires...">{{ old('observeB') }}</textarea>
                                                    @error('observeB')
                                                        <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="alert alert-warning mt-3">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    <strong>Important:</strong> Une fois l'état de besoin créé, le statut de la panne passera automatiquement à "Besoin créé".
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-12">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save"></i> Créer l'État de Besoin
                                </button>
                                <a href="{{ route('pannes.show', $panne->id) }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Annuler
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    </div>
</div>
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Calculer le prix total automatiquement
    function calculerPrixTotal(item) {
        const quantite = parseFloat(item.find('.quantite').val()) || 0;
        const prixUnit = parseFloat(item.find('.prix-unit').val()) || 0;
        const total = quantite * prixUnit;
        item.find('.prix-total').val(total.toFixed(2));
    }

    // Écouter les changements
    $(document).on('input', '.quantite, .prix-unit', function() {
        const item = $(this).closest('.besoin-item');
        calculerPrixTotal(item);
    });

    // Calculer au chargement
    $('.besoin-item').each(function() {
        calculerPrixTotal($(this));
    });
});
</script>
@endpush
