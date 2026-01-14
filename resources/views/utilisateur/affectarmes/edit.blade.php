@extends('index')
@section('content')

<!-- Start wrapper -->
<div id="wrapper">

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
                <div id="custom-error-message" class="alert alert-danger" style="background-color: rgb(230, 15, 122); color: white; padding: 10px; border-radius: 5px;">
                    {{ session('error') }}
                </div>
            @endif
            
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <form id="form-affectation" action="{{ route('utilisateur.affectarmemas.update', $affectation->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="container">
                                    <div class="row">
                                        <!-- Ligne 1 -->
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="inco_affect">N° Inco</label>
                                                <input type="text" name="inco_affect" id="inco_affect" 
                                                    value="{{ old('inco_affect', $affectation->inco_affect) }}" class="form-control" 
                                                    placeholder="Numéro Inco du demandeur">
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="nom_prenomaffect">Nom & Prénom</label>
                                                <input type="text" name="nom_prenomaffect" id="nom_prenomaffect" 
                                                    value="{{ old('nom_prenomaffect', $affectation->nom_prenomaffect) }}" class="form-control" 
                                                    placeholder="Nom Prénom du demandeur">
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="grade_id">Grade</label>
                                                <select name="grade_id" id="grade_id" class="form-control selectpicker" data-live-search="true" required>
                                                    <option value="">-- Sélectionner --</option>
                                                    @foreach($grades as $grade)
                                                        <option value="{{ $grade->id }}" {{ old('grade_id', $affectation->grade_id) == $grade->id ? 'selected' : '' }}>
                                                            {{ $grade->libelleGrade }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mt-3">
                                        <!-- Ligne 2 -->
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="service_affect">Service (affect)</label>
                                                <input type="text" name="service_affect" id="service_affect" 
                                                    value="{{ old('service_affect', $affectation->service_affect) }}" class="form-control" 
                                                    placeholder="Service du demandeur">
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="date_affect">Date d'affectation</label>
                                                <input type="date" name="date_affect" id="date_affect" 
                                                    value="{{ old('date_affect', $affectation->date_affect) }}" class="form-control">
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="obs_affect">Observation</label>
                                                <input type="text" name="obs_affect" id="obs_affect" 
                                                    value="{{ old('obs_affect', $affectation->obs_affect) }}" class="form-control" 
                                                    placeholder="Observation de l'affectation">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <!-- Colonne de gauche -->
                                    <div class="col-md-6">
                                        <div class="info-box mb-3">
                                            <div class="d-flex align-items-center">
                                                <label for="toggleFields2" class="mb-0 mr-2">Affectation Arme</label>
                                                <input type="checkbox" id="toggleFields2">
                                            </div>
                                            <div class="border p-3 rounded">
                                                <fieldset id="fieldset-arme" disabled>
                                                    <div class="form-group mb-2" id="vehicule_select_container">
                                                        <label for="arme">N° Seri</label>
                                                        <select name="armes[]" id="arme" class="form-control selectpicker" data-live-search="true" multiple>
                                                            @foreach ($affectation->armes as $arme)
                                                                <option value="{{ $arme->id }}" selected>{{ $arme->numero_serie }}</option>
                                                            @endforeach
                                                            @forelse ($armes as $arme)
                                                                <option value="{{ $arme->id }}">{{ $arme->numero_serie }}</option>
                                                            @empty
                                                                <option value="">Aucune ligne</option>
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                </fieldset>
                                            </div>
                                        </div>

                                        <div class="info-box mb-3">
                                            <div class="d-flex align-items-center">
                                                <label for="toggleFields" class="mb-0 mr-2">Affectation Munition</label>
                                                <input type="checkbox" id="toggleFields">
                                            </div>
                                            <div class="border p-3 rounded">
                                                <fieldset id="fieldset-affectation" disabled>
                                                    <div class="row">
                                                        <!-- Colonne gauche -->
                                                        <div class="col-md-6">
                                                            <div class="form-group mb-2">
                                                                <label for="munition_id">Catégorie munition</label>
                                                                <select name="munition_id" id="munition_id" class="form-control selectpicker" data-live-search="true" required>
                                                                    <option value="">-- Sélectionner --</option>
                                                                    @foreach($munitions as $munition)
                                                                        <option value="{{ $munition->id }}" {{ old('munition_id', $affectation->munition_id) == $munition->id ? 'selected' : '' }}>
                                                                            {{ $munition->cat_munition }} | Nbre: {{ $munition->quant_munition }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="form-group mb-2">
                                                                <label for="quant_affectmunition">Quantité</label>
                                                                <input type="number" name="quant_affectmunition" id="quant_affectmunition" value="{{ old('quant_affectmunition', $affectation->quant_affectmunition) }}" class="form-control">
                                                            </div>
                                                        </div>
                                                        <!-- Colonne droite -->
                                                        <div class="col-md-6">
                                                            <div class="form-group mb-2">
                                                                <label for="munition_compte_id">Unité de gestion</label>
                                                                <select name="munition_compte_id" id="munition_compte_id" class="form-control" required>
                                                                    <!-- Options à remplir dynamiquement -->
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </fieldset>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Colonne de droite -->
                                    <div class="col-md-6">
                                        <div class="info-box mb-3">
                                            <div class="d-flex align-items-center">
                                                <label for="toggleFields1" class="mb-0 mr-2">Affectation Matériels Spécifiques</label>
                                                <input type="checkbox" id="toggleFields1">
                                            </div>
                                            <div class="border p-3 rounded">
                                                <fieldset id="fieldset-specifique" disabled>
                                                    <div class="form-group mb-2">
                                                        <label for="materielspecifique">N° Seri matériel spécifique</label>
                                                        <select name="materielspecifiques[]" id="materielspecifique" class="form-control selectpicker" data-live-search="true" multiple>
                                                            @foreach ($affectation->materielspecifiques as $materielspecifique)
                                                                <option value="{{ $materielspecifique->id }}" selected>{{ $materielspecifique->num_serie . ' (' . $materielspecifique->nomMat . ')' }}</option>
                                                            @endforeach
                                                            @forelse ($materielspecifiques as $materielspecifique)
                                                                <option value="{{ $materielspecifique->id }}">{{ $materielspecifique->num_serie . ' (' . $materielspecifique->nomMat . ')' }}</option>
                                                            @empty
                                                                <option value="">Aucune ligne</option>
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                </fieldset>
                                            </div>
                                        </div>

                                        <div class="info-box mb-3">
                                            <div class="d-flex align-items-center">
                                                <label for="toggleFields3" class="mb-0 mr-2">Affectation Chargeur</label>
                                                <input type="checkbox" id="toggleFields3">
                                            </div>
                                            <div class="border p-3 rounded">
                                                <fieldset id="fieldset-chargeur" disabled>
                                                    <div class="form-group mb-2">
                                                        <label for="chargeur">Catégorie Chargeur</label>
                                                        <select name="chargeurs[]" id="chargeur" class="form-control selectpicker" data-live-search="true" multiple>
                                                            @foreach ($affectation->chargeurs as $chargeur)
                                                                <option value="{{ $chargeur->id }}" selected>{{ $chargeur->calibre->nomCalibrearme . ' (Qte:' . $chargeur->quant_chargeur . ')' }}</option>
                                                            @endforeach
                                                            @forelse ($chargeurs as $chargeur)
                                                                <option value="{{ $chargeur->id }}">{{ $chargeur->calibre->nomCalibrearme . ' (Qte:' . $chargeur->quant_chargeur . ')' }}</option>
                                                            @empty
                                                                <option value="">Aucune ligne</option>
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group mb-2">
                                                        <label for="quant_affectchargeur">Quantité Chargeur</label>
                                                        <input type="number" name="quant_affectchargeur" id="quant_affectchargeur" value="{{ old('quant_affectchargeur', $affectation->quant_affectchargeur) }}" class="form-control">
                                                    </div>
                                                </fieldset>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group py-2">
                                    <div class="text-right">
                                        <button type="submit" class="btn btn-primary">Mis à jours</button>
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
<!-- End wrapper -->

<style>
.info-box h5 {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 1rem;
    color: #333;
    border-bottom: 1px solid #eee;
    padding-bottom: 0.5rem;
}
</style>

@endsection

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function () {
        // Initialiser les fieldsets selon les valeurs existantes
        if ($('select[name="munition_id"]').val()) {
            $('#toggleFields').prop('checked', true);
            $('#fieldset-affectation').prop('disabled', false);
        }

        if ($('select[name="armes[]"] option:selected').length > 0) {
            $('#toggleFields2').prop('checked', true);
            $('#fieldset-arme').prop('disabled', false);
        }

        if ($('select[name="materielspecifiques[]"] option:selected').length > 0) {
            $('#toggleFields1').prop('checked', true);
            $('#fieldset-specifique').prop('disabled', false);
        }

        if ($('select[name="chargeurs[]"] option:selected').length > 0) {
            $('#toggleFields3').prop('checked', true);
            $('#fieldset-chargeur').prop('disabled', false);
        }

        // Gestion des toggles
        $('#toggleFields').on('change', function () {
            $('#fieldset-affectation').prop('disabled', !this.checked);
        });

        $('#toggleFields1').on('change', function () {
            $('#fieldset-specifique').prop('disabled', !this.checked);
        });

        $('#toggleFields2').on('change', function () {
            $('#fieldset-arme').prop('disabled', !this.checked);
        });

        $('#toggleFields3').on('change', function () {
            $('#fieldset-chargeur').prop('disabled', !this.checked);
        });

        // Chargement dynamique des unités de gestion
        $('#munition_id').on('change', function () {
            let id = $(this).val();
            let $compteSelect = $('#munition_compte_id');

            $compteSelect.empty().append('<option value="">-- Chargement... --</option>');

            if (id) {
                let url = `{{ route('getmunitionscomptes', ':id') }}`.replace(':id', id);

                $.get(url, function (data) {
                    $compteSelect.empty().append('<option value="">-- Sélectionner --</option>');

                    if (Array.isArray(data)) {
                        data.forEach(compte => {
                            $compteSelect.append(`<option value="${compte.id}">${compte.cat_nom} | Nbre: ${compte.nombre}</option>`);
                        });
                    } else {
                        $compteSelect.append('<option value="">Aucune unité trouvée</option>');
                    }
                }).fail(function () {
                    $compteSelect.empty().append('<option value="">Erreur lors du chargement</option>');
                });
            } else {
                $compteSelect.empty().append('<option value="">-- Sélectionner --</option>');
            }
        });
    });
</script>