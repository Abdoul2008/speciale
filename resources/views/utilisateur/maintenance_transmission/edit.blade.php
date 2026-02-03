@extends('index')
@section('content')

<!-- Start wrapper-->
 <div id="wrapper">

<div class="clearfix"></div>

<div class="content-wrapper">
    <div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Modifier Maintenance Transmission</h3>
                </div>
                <form action="{{ route('utilisateur.maintenance-transmission.update', $maintenance->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('error') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="numero_maintenance">N° Maintenance <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('numero_maintenance') is-invalid @enderror"
                                           id="numero_maintenance" name="numero_maintenance"
                                           value="{{ old('numero_maintenance', $maintenance->numero_maintenance) }}" readonly>
                                    @error('numero_maintenance')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Type de Matériel <span class="text-danger">*</span></label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="type_materiel" id="type_stock" value="stock"
                                                {{ old('type_materiel', $maintenance->Transmission_id ? 'stock' : 'non_stock') == 'stock' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="type_stock">
                                                Matériel en stock
                                            </label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="type_materiel" id="type_non_stock" value="non_stock"
                                                {{ old('type_materiel', $maintenance->Transmission_id ? 'stock' : 'non_stock') == 'non_stock' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="type_non_stock">
                                                Matériel hors stock
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12" id="materiel_stock_div">
                                <div class="form-group">
                                    <label for="transmission_id">Matériel Transmission <span class="text-danger">*</span></label>
                                    <select class="form-control @error('transmission_id') is-invalid @enderror"
                                            id="transmission_id" name="transmission_id">
                                        <option value="">Sélectionner un matériel</option>
                                        @foreach($transmissions as $info)
                                            <option value="{{ $info->id }}"
                                                {{ old('transmission_id', $maintenance->transmission_id) == $info->id ? 'selected' : '' }}>
                                                {{ $info->designation }} - {{ $info->numero_serie }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('transmission_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-12" id="materiel_non_stock_div" style="display: none;">
                                <div class="form-group">
                                    <label for="materiel_non_stocke">Description du Matériel <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('materiel_non_stocke') is-invalid @enderror"
                                              id="materiel_non_stocke" name="materiel_non_stocke" rows="2">{{ old('materiel_non_stocke', $maintenance->materiel_non_stocke) }}</textarea>
                                    @error('materiel_non_stocke')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="probleme_signale">Problème Signalé <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('probleme_signale') is-invalid @enderror"
                                              id="probleme_signale" name="probleme_signale" rows="3" required>{{ old('probleme_signale', $maintenance->probleme_signale) }}</textarea>
                                    @error('probleme_signale')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="diagnostic">Diagnostic</label>
                                    <textarea class="form-control @error('diagnostic') is-invalid @enderror"
                                              id="diagnostic" name="diagnostic" rows="2">{{ old('diagnostic', $maintenance->diagnostic) }}</textarea>
                                    @error('diagnostic')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="actions_effectuees">Actions Effectuées</label>
                                    <textarea class="form-control @error('actions_effectuees') is-invalid @enderror"
                                              id="actions_effectuees" name="actions_effectuees" rows="2">{{ old('actions_effectuees', $maintenance->actions_effectuees) }}</textarea>
                                    @error('actions_effectuees')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="statut">Statut <span class="text-danger">*</span></label>
                                    <select class="form-control @error('statut') is-invalid @enderror"
                                            id="statut" name="statut" required>
                                        <option value="en_cours" {{ old('statut', $maintenance->statut) == 'en_cours' ? 'selected' : '' }}>En cours</option>
                                        <option value="repare" {{ old('statut', $maintenance->statut) == 'repare' ? 'selected' : '' }}>Réparé</option>
                                        <option value="declasse" {{ old('statut', $maintenance->statut) == 'declasse' ? 'selected' : '' }}>Déclassé</option>
                                    </select>
                                    @error('statut')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="date_debut">Date Début <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('date_debut') is-invalid @enderror"
                                           id="date_debut" name="date_debut" value="{{ old('date_debut', $maintenance->date_debut) }}" required>
                                    @error('date_debut')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="date_fin">Date Fin</label>
                                    <input type="date" class="form-control @error('date_fin') is-invalid @enderror"
                                           id="date_fin" name="date_fin" value="{{ old('date_fin', $maintenance->date_fin) }}">
                                    @error('date_fin')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="technicien">Technicien</label>
                                    <input type="text" class="form-control @error('technicien') is-invalid @enderror"
                                           id="technicien" name="technicien" value="{{ old('technicien', $maintenance->technicien) }}">
                                    @error('technicien')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="observation">Observation</label>
                                    <input type="text" class="form-control @error('observation') is-invalid @enderror"
                                           id="observation" name="observation" value="{{ old('observation', $maintenance->observation) }}">
                                    @error('observation')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <hr>

                        <h5>Pièces Utilisées (Optionnel)</h5>
                        <div id="pieces-container">
                            <!-- Les lignes de pièces existantes et nouvelles seront ajoutées ici -->
                        </div>

                        <button type="button" class="btn btn-sm btn-secondary" id="add-piece-btn">
                            <i class="fas fa-plus"></i> Ajouter une pièce
                        </button>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Enregistrer les modifications
                        </button>
                        <a href="{{ route('utilisateur.maintenance-transmission.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Gestion du type de matériel
    $('input[name="type_materiel"]').on('change', function() {
        if ($(this).val() === 'stock') {
            $('#materiel_stock_div').show();
            $('#materiel_non_stock_div').hide();
            $('#Transmission_id').prop('required', true);
            $('#materiel_non_stocke').prop('required', false);
        } else {
            $('#materiel_stock_div').hide();
            $('#materiel_non_stock_div').show();
            $('#Transmission_id').prop('required', false);
            $('#materiel_non_stocke').prop('required', true);
        }
    });

    // Initialiser l'affichage
    $('input[name="type_materiel"]:checked').trigger('change');

    // Gestion des pièces
    let pieceIndex = 0;

    // Charger les pièces existantes
    @if(isset($maintenance->pieces) && $maintenance->pieces->count() > 0)
        @foreach($maintenance->pieces as $piece)
            addPieceLine(
                {{ $piece->id }},
                "{{ old('pieces.' . $loop->index . '.designation_piece', $piece->designation_piece) }}",
                "{{ old('pieces.' . $loop->index . '.reference', $piece->reference) }}",
                {{ old('pieces.' . $loop->index . '.quantite', $piece->quantite) }},
                {{ old('pieces.' . $loop->index . '.prix_unitaire', $piece->prix_unitaire) }},
                "{{ old('pieces.' . $loop->index . '.fournisseur', $piece->fournisseur) }}",
                "{{ old('pieces.' . $loop->index . '.observation', $piece->observation) }}"
            );
            pieceIndex++;
        @endforeach
    @endif

    $('#add-piece-btn').on('click', function() {
        addPieceLine();
    });

    function addPieceLine(id = null, designation = '', reference = '', quantite = 1, prix = 0, fournisseur = '', observation = '') {
        const idField = id ? `<input type="hidden" name="pieces[${pieceIndex}][id]" value="${id}">` : '';

        const html = `
            <div class="card mb-2 piece-item" data-index="${pieceIndex}">
                <div class="card-body">
                    ${idField}
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Désignation <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="pieces[${pieceIndex}][designation_piece]" value="${designation}" required>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Référence</label>
                                <input type="text" class="form-control" name="pieces[${pieceIndex}][reference]" value="${reference}">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Quantité <span class="text-danger">*</span></label>
                                <input type="number" class="form-control piece-quantite" name="pieces[${pieceIndex}][quantite]" min="1" value="${quantite}" required>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Prix Unitaire <span class="text-danger">*</span></label>
                                <input type="number" class="form-control piece-prix" name="pieces[${pieceIndex}][prix_unitaire]" min="0" step="0.01" value="${prix}" required>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Fournisseur</label>
                                <input type="text" class="form-control" name="pieces[${pieceIndex}][fournisseur]" value="${fournisseur}">
                            </div>
                        </div>
                        <div class="col-md-1">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <button type="button" class="btn btn-danger btn-block remove-piece-btn">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Observation</label>
                                <input type="text" class="form-control" name="pieces[${pieceIndex}][observation]" value="${observation}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;

        $('#pieces-container').append(html);
        pieceIndex++;
    }

    $(document).on('click', '.remove-piece-btn', function() {
        $(this).closest('.piece-item').remove();
    });
});
</script>
</div>
</div>
</div>
  </div><!--End wrapper-->

@endsection

