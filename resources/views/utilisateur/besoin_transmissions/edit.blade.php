@extends('index')
@section('content')

<div class="content-wrapper">
    <div class="container-fluid">
        @if(session('success'))
            <div id="success-message" style="background-color: green; color: white; padding: 10px; border-radius: 5px;">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div id="error-message" class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        @if(session('error'))
            <div id="custom-error-message" class="alert alert-danger"
                 style="background-color: rgb(230, 15, 122); color: white; padding: 10px; border-radius: 5px;">
                {{ session('error') }}
            </div>
        @endif

        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Créer un etat de besoins</div>
                        </div>
                        <hr>

            <form action="{{ route('utilisateur.besoins-transmissions.update', $libelle_etat_id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="form-group row justify-content-center">
                    <label for="libelle_etat">Libellé Etat de besoins</label>
                    <input type="text" name="libelle_etat" id="libelle_etat" 
                        value="{{ old('libelle_etat', $libelle_etat) }}" 
                        class="form-control" placeholder="Entrer le libellé" required>
                    @error('libelle_etat')
                        <span class="text-sm text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="row">
                    <div id="designations-container">
                        @foreach($groupedBesoins->first() as $index => $besoin)
                        <div class="form-row align-items-end designation-row" data-row-id="{{ $besoin->id }}">
                            <div class="form-group col-md-4">
                                <input type="text" name="designations[{{ $index }}][designation]" 
                                    value="{{ old("designations.$index.designation", $besoin->designation) }}"
                                    class="form-control" placeholder="Désignation" required>
                                <input type="hidden" name="designations[{{ $index }}][id]" value="{{ $besoin->id }}">
                                @error("designations.$index.designation")
                                    <span class="text-sm text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group col-md-2">
                                <input type="number" name="designations[{{ $index }}][quantite]" 
                                    value="{{ old("designations.$index.quantite", $besoin->quantite) }}"
                                    class="form-control" placeholder="Quantité" min="1" step="1" required>
                                @error("designations.$index.quantite")
                                    <span class="text-sm text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group col-md-2">
                                <input type="number" name="designations[{{ $index }}][prix_unit]" 
                                    value="{{ old("designations.$index.prix_unit", $besoin->prix_unit) }}"
                                    class="form-control" placeholder="Prix unitaire" min="0" step="0.01" required>
                                @error("designations.$index.prix_unit")
                                    <span class="text-sm text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group col-md-2">
                                <input type="text" class="form-control bg-light" 
                                    value="{{ number_format($besoin->quantite * $besoin->prix_unit, 2) }}" 
                                    placeholder="Total" readonly>
                            </div>
                            <div class="form-group col-md-2">
                                @if($loop->first)
                                    <button type="button" class="btn btn-success btn-add">+</button>
                                @else
                                    <button type="button" class="btn btn-danger btn-remove">-</button>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="form-group row mt-4">
                    <div class="col-md-8">
                        <div class="alert alert-primary">
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Nombre d'articles :</strong> {{ $total_items }}
                                </div>
                                <div class="col-md-6 text-right">
                                    <strong>Montant total :</strong> {{ number_format($total_amount, 2) }} €
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 text-right">
                        <button type="submit" class="btn btn-primary mr-2">
                            <i class="fas fa-save"></i> Enregistrer
                        </button>
                        <a href="{{ route('utilisateur.besoins-transmissions.index') }}" class="btn btn-secondary">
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

@endsection


<!-- JavaScript pour gérer les lignes dynamiques -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('designations-container');
    
    // Ajouter une ligne
    container.addEventListener('click', function(e) {
        if (e.target.classList.contains('btn-add')) {
            const rows = container.querySelectorAll('.designation-row');
            const newIndex = rows.length;
            const newRow = rows[0].cloneNode(true);
            
            // Réinitialiser les valeurs
            newRow.querySelectorAll('input').forEach(input => {
                if (!input.name.includes('[id]')) {
                    input.value = '';
                    input.classList.remove('is-invalid');
                }
            });
            
            // Mettre à jour les noms des champs
            newRow.innerHTML = newRow.innerHTML.replaceAll(/\[0\]/g, `[${newIndex}]`);
            
            // Changer le bouton + en -
            const btn = newRow.querySelector('.btn-add');
            if (btn) {
                btn.classList.replace('btn-success', 'btn-danger');
                btn.classList.replace('btn-add', 'btn-remove');
                btn.textContent = '-';
            }
            
            container.appendChild(newRow);
        }
        
        // Supprimer une ligne
        if (e.target.classList.contains('btn-remove')) {
            const row = e.target.closest('.designation-row');
            const rowId = row.dataset.rowId;
            
            if (rowId) {
                // Si ligne existante, créer un champ caché pour suppression
                const deleteInput = document.createElement('input');
                deleteInput.type = 'hidden';
                deleteInput.name = 'deleted_items[]';
                deleteInput.value = rowId;
                container.appendChild(deleteInput);
            }
            
            row.remove();
            updateIndexes();
        }
    });
    
    // Mise à jour des index après suppression
    function updateIndexes() {
        container.querySelectorAll('.designation-row').forEach((row, index) => {
            row.querySelectorAll('input').forEach(input => {
                const name = input.name.replace(/\[\d+\]/, `[${index}]`);
                input.name = name;
            });
        });
    }
});
</script>


