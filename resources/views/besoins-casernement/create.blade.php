@extends('index')

@section('title', 'Créer un État de Besoin Casernement')

@section('content')
<div class="pcoded-inner-content">
    <div class="main-body">
        <div class="page-wrapper">
            <div class="page-body">
                <div class="card">
                    <div class="card-header">
                        <h5>Créer un État de Besoin Casernement</h5>
                        <div class="card-header-right">
                            <a href="{{ route('utilisateur.besoins-casernement.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> Retour
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show">
                                {{ session('error') }}
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                            </div>
                        @endif

                        <form action="{{ route('utilisateur.besoins-casernement.store') }}" method="POST">
                            @csrf

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Service <span class="text-danger">*</span></label>
                                        <select name="service_id" class="form-control @error('service_id') is-invalid @enderror" required>
                                            <option value="">-- Sélectionner --</option>
                                            @foreach($services as $service)
                                                <option value="{{ $service->id }}" {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                                    {{ $service->nom }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('service_id')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Libellé de l'État <span class="text-danger">*</span></label>
                                        <input type="text" name="libelle_etat" class="form-control @error('libelle_etat') is-invalid @enderror"
                                               value="{{ old('libelle_etat') }}" required placeholder="Ex: Réparation Sanitaires Bloc A">
                                        @error('libelle_etat')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Panne Associée (optionnel)</label>
                                        <select name="panne_id" class="form-control @error('panne_id') is-invalid @enderror">
                                            <option value="">-- Aucune --</option>
                                            @foreach($pannes as $panne)
                                                <option value="{{ $panne->id }}" {{ old('panne_id') == $panne->id ? 'selected' : '' }}>
                                                    {{ $panne->code_panne }} - {{ $panne->materiel_concerne }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @if($pannes->isEmpty())
                                            <small class="text-warning">
                                                <i class="fas fa-info-circle"></i> Toutes les pannes disponibles sont déjà liées à d'autres besoins.
                                            </small>
                                        @else
                                            <small class="text-muted">
                                                <i class="fas fa-info-circle"></i> Une panne ne peut être liée qu'à un seul état de besoin.
                                            </small>
                                        @endif
                                        @error('panne_id')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Observations</label>
                                        <textarea name="observeB" class="form-control @error('observeB') is-invalid @enderror"
                                                  rows="2" placeholder="Observations ou remarques...">{{ old('observeB') }}</textarea>
                                        @error('observeB')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <hr>
                            <h5>Articles Demandés <span class="text-danger">*</span></h5>

                            <div id="articles-container">
                                <div class="article-row card mb-2 p-3">
                                    <div class="row">
                                        <div class="col-md-5">
                                            <div class="form-group">
                                                <label>Désignation</label>
                                                <input type="text" name="articles[0][designation]" class="form-control" required
                                                       placeholder="Ex: Ciment 50kg">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label>Quantité</label>
                                                <input type="number" name="articles[0][quantite]" class="form-control quantite"
                                                       min="1" required value="1">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Prix Unitaire (F)</label>
                                                <input type="number" name="articles[0][prix_unit]" class="form-control prix-unit"
                                                       min="0" step="0.01" required value="0">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <label>&nbsp;</label>
                                            <button type="button" class="btn btn-danger btn-block remove-article" style="display:none;">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button type="button" id="add-article" class="btn btn-success mb-3">
                                <i class="fas fa-plus"></i> Ajouter un article
                            </button>

                            <div class="alert alert-info">
                                <strong>Total estimé :</strong> <span id="total-estimate">0</span> F
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Enregistrer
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
let articleIndex = 1;

// Ajouter un article
document.getElementById('add-article').addEventListener('click', function() {
    const container = document.getElementById('articles-container');
    const newArticle = document.createElement('div');
    newArticle.className = 'article-row card mb-2 p-3';
    newArticle.innerHTML = `
        <div class="row">
            <div class="col-md-5">
                <div class="form-group">
                    <label>Désignation</label>
                    <input type="text" name="articles[${articleIndex}][designation]" class="form-control" required
                           placeholder="Ex: Ciment 50kg">
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <label>Quantité</label>
                    <input type="number" name="articles[${articleIndex}][quantite]" class="form-control quantite"
                           min="1" required value="1">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label>Prix Unitaire (F)</label>
                    <input type="number" name="articles[${articleIndex}][prix_unit]" class="form-control prix-unit"
                           min="0" step="0.01" required value="0">
                </div>
            </div>
            <div class="col-md-2">
                <label>&nbsp;</label>
                <button type="button" class="btn btn-danger btn-block remove-article">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;
    container.appendChild(newArticle);
    articleIndex++;
    updateRemoveButtons();
    attachCalculationListeners();
});

// Supprimer un article
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-article') || e.target.closest('.remove-article')) {
        const btn = e.target.closest('.remove-article');
        btn.closest('.article-row').remove();
        updateRemoveButtons();
        calculateTotal();
    }
});

// Mettre à jour les boutons supprimer
function updateRemoveButtons() {
    const articles = document.querySelectorAll('.article-row');
    articles.forEach((article, index) => {
        const removeBtn = article.querySelector('.remove-article');
        if (articles.length > 1) {
            removeBtn.style.display = 'block';
        } else {
            removeBtn.style.display = 'none';
        }
    });
}

// Calculer le total
function calculateTotal() {
    let total = 0;
    document.querySelectorAll('.article-row').forEach(row => {
        const quantite = parseFloat(row.querySelector('.quantite').value) || 0;
        const prixUnit = parseFloat(row.querySelector('.prix-unit').value) || 0;
        total += quantite * prixUnit;
    });
    document.getElementById('total-estimate').textContent = total.toLocaleString('fr-FR');
}

// Attacher les événements de calcul
function attachCalculationListeners() {
    document.querySelectorAll('.quantite, .prix-unit').forEach(input => {
        input.removeEventListener('input', calculateTotal);
        input.addEventListener('input', calculateTotal);
    });
}

// Initialiser
attachCalculationListeners();
calculateTotal();
</script>
@endsection
