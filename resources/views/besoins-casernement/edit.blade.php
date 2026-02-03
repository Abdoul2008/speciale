@extends('index')

@section('title', 'Créer un État de Besoin - Casernement')

@section('content')
<div class="pcoded-inner-content">
    <div class="main-body">
        <div class="page-wrapper">
            <div class="page-body">
                <div class="card">
                    <div class="card-header">
                        <h5>Créer un État de Besoin - Parc Casernement</h5>
                        <div class="card-header-right">
                            <a href="{{ route('utilisateur.besoins-casernement.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> Retour
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('error') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('utilisateur.besoins-casernement.store') }}" method="POST">
                            @csrf

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="service_id">Service <span class="text-danger">*</span></label>
                                        <select name="service_id" id="service_id" class="form-control @error('service_id') is-invalid @enderror" required>
                                            <option value="">-- Sélectionner un service --</option>
                                            @foreach($services as $service)
                                                <option value="{{ $service->id }}" {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                                    {{ $service->nom_service }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('service_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="panne_id">Panne Liée (Optionnel)</label>
                                        <select name="panne_id" id="panne_id" class="form-control @error('panne_id') is-invalid @enderror">
                                            <option value="">-- Aucune panne liée --</option>
                                            @foreach($pannes as $panne)
                                                <option value="{{ $panne->id }}"
                                                    {{ old('panne_id', $besoinGroupe->panne_id ?? null) == $panne->id ? 'selected' : '' }}>
                                                    {{ $panne->code_panne }} - {{ $panne->materiel_concerne }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle"></i> Une panne ne peut être liée qu'à un seul état de besoin.
                                        </small>
                                        @error('panne_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                        @error('panne_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="form-text text-muted">
                                            Vous pouvez laisser vide si le besoin n'est pas lié à une panne déclarée
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="libelle_etat">Libellé de l'État de Besoin <span class="text-danger">*</span></label>
                                <input type="text"
                                       name="libelle_etat"
                                       id="libelle_etat"
                                       class="form-control @error('libelle_etat') is-invalid @enderror"
                                       value="{{ old('libelle_etat') }}"
                                       required
                                       placeholder="Ex: Réparation système électrique bâtiment A">
                                @error('libelle_etat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <hr>
                            <h5>Articles/Fournitures Demandées</h5>

                            <div id="designations-container">
                                <div class="designation-item card mb-3">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <div class="form-group">
                                                    <label>Désignation <span class="text-danger">*</span></label>
                                                    <input type="text"
                                                           name="designations[0][designation]"
                                                           class="form-control"
                                                           required
                                                           placeholder="Ex: Disjoncteur 20A">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>Quantité <span class="text-danger">*</span></label>
                                                    <input type="number"
                                                           name="designations[0][quantite]"
                                                           class="form-control quantite-input"
                                                           min="1"
                                                           step="1"
                                                           required
                                                           value="1">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Prix Unitaire (FCFA) <span class="text-danger">*</span></label>
                                                    <input type="number"
                                                           name="designations[0][prix_unit]"
                                                           class="form-control prix-input"
                                                           min="0"
                                                           step="0.01"
                                                           required
                                                           value="0">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <label>Action</label>
                                                <button type="button" class="btn btn-danger btn-block remove-designation" disabled>
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button type="button" id="add-designation" class="btn btn-success mb-3">
                                <i class="fas fa-plus"></i> Ajouter un article
                            </button>

                            <div class="alert alert-info">
                                <strong>Montant Total Estimé:</strong> <span id="total-amount">0</span> FCFA
                            </div>

                            <div class="form-group">
                                <label for="observeB">Observations</label>
                                <textarea name="observeB"
                                          id="observeB"
                                          class="form-control"
                                          rows="3"
                                          placeholder="Observations ou remarques complémentaires">{{ old('observeB') }}</textarea>
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Enregistrer l'État de Besoin
                                </button>
                                <a href="{{ route('utilisateur.besoins-casernement.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Annuler
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let designationIndex = 1;

    // Ajouter une nouvelle ligne de désignation
    document.getElementById('add-designation').addEventListener('click', function() {
        const container = document.getElementById('designations-container');
        const newItem = document.createElement('div');
        newItem.className = 'designation-item card mb-3';
        newItem.innerHTML = `
            <div class="card-body">
                <div class="row">
                    <div class="col-md-5">
                        <div class="form-group">
                            <label>Désignation <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="designations[${designationIndex}][designation]"
                                   class="form-control"
                                   required
                                   placeholder="Ex: Câble électrique 2.5mm²">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Quantité <span class="text-danger">*</span></label>
                            <input type="number"
                                   name="designations[${designationIndex}][quantite]"
                                   class="form-control quantite-input"
                                   min="1"
                                   step="1"
                                   required
                                   value="1">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Prix Unitaire (FCFA) <span class="text-danger">*</span></label>
                            <input type="number"
                                   name="designations[${designationIndex}][prix_unit]"
                                   class="form-control prix-input"
                                   min="0"
                                   step="0.01"
                                   required
                                   value="0">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label>Action</label>
                        <button type="button" class="btn btn-danger btn-block remove-designation">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
        container.appendChild(newItem);
        designationIndex++;
        updateRemoveButtons();
        calculateTotal();
    });

    // Supprimer une ligne de désignation
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-designation')) {
            e.target.closest('.designation-item').remove();
            updateRemoveButtons();
            calculateTotal();
        }
    });

    // Mettre à jour l'état des boutons de suppression
    function updateRemoveButtons() {
        const items = document.querySelectorAll('.designation-item');
        items.forEach((item, index) => {
            const btn = item.querySelector('.remove-designation');
            btn.disabled = items.length === 1;
        });
    }

    // Calculer le total
    function calculateTotal() {
        let total = 0;
        document.querySelectorAll('.designation-item').forEach(item => {
            const quantite = parseFloat(item.querySelector('.quantite-input').value) || 0;
            const prix = parseFloat(item.querySelector('.prix-input').value) || 0;
            total += quantite * prix;
        });
        document.getElementById('total-amount').textContent = total.toLocaleString('fr-FR', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        });
    }

    // Écouter les changements de quantité et prix
    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('quantite-input') || e.target.classList.contains('prix-input')) {
            calculateTotal();
        }
    });

    // Calculer le total initial
    calculateTotal();
});
</script>
@endsection
