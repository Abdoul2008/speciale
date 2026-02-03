@extends('index')
@section('content')

<!-- Start wrapper-->
<div id="wrapper">

<!--End topbar header-->

<div class="clearfix"></div>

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
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Affectation Parc Armement</div>
                            <div>
                                {{-- <a href="{{ route('utilisateur.affectarmes.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Retour
                                </a> --}}
                            </div>
                        </div>
                        <hr>
                        <form id="form-affectation" action="{{ route('utilisateur.affectarmemas.store') }}" method="POST">
                            @csrf

                        <div class="container">
                        <div class="row">
                            <!-- Ligne 1 -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="inco_affect">N° Inco</label>
                                    <input type="text" name="inco_affect" id="inco_affect"
                                        value="{{ old('inco_affect') }}" class="form-control"
                                        placeholder="Numéro Inco du demandeur">
                                    @error('inco_affect')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="nom_prenomaffect">Nom & Prénom</label>
                                    <input type="text" name="nom_prenomaffect" id="nom_prenomaffect"
                                        value="{{ old('nom_prenomaffect') }}" class="form-control"
                                        placeholder="Nom Prénom du demandeur">
                                    @error('nom_prenomaffect')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="grade_id">Grade</label>
                                    <select name="grade_id" id="grade_id" class="form-control selectpicker" data-live-search="true" required>
                                        <option value="">-- Sélectionner --</option>
                                        @foreach($grades as $grade)
                                            <option value="{{ $grade->id }}" {{ old('grade_id') == $grade->id ? 'selected' : '' }}>
                                                {{ $grade->libelleGrade }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('grade_id')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <!-- Ligne 2 -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="service_affect">Service (affect)</label>
                                    <input type="text" name="service_affect" id="service_affect"
                                        value="{{ old('service_affect') }}" class="form-control"
                                        placeholder="Service du demandeur">
                                    @error('service_affect')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="date_affect">Date d'affectation</label>
                                    <input type="date" name="date_affect" id="date_affect"
                                        value="{{ old('date_affect', date('Y-m-d')) }}" class="form-control">
                                    @error('date_affect')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="obs_affect">Observation</label>
                                    <input type="text" name="obs_affect" id="obs_affect"
                                        value="{{ old('obs_affect') }}" class="form-control"
                                        placeholder="Observation de l'affectation">
                                    @error('obs_affect')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="mb-3 d-flex justify-content-between flex-wrap gap-2 align-items-center ">
                            <button type="button" class="btn btn-outline-info" onclick="toggleSection('arme')">Affectation Arme</button>
                            <button type="button" class="btn btn-outline-success" onclick="toggleSection('affectation')">Affectation Munition</button>
                            <button type="button" class="btn btn-outline-warning" onclick="toggleSection('chargeur')">Affectation Chargeur</button>
                            <button type="button" class="btn btn-outline-gold" onclick="toggleSection('specifique')">Affectation Optiques</button>
                            <button type="button" class="btn btn-outline-secondary" onclick="toggleSection('accessoire')">Affectation Accessoires</button>
                        </div>
                    </div>


                        <div class="row">
                            <!-- Colonne de gauche -->
                            <div class="col-md-6">
                                <div class="info-box mb-3 d-none">
                                    {{-- <div class="d-flex justify-content-between align-items-center mb-2"> --}}
                                        {{-- <h5>Affectation Arme</h5> --}}
                                        <div class="d-flex align-items-center">
                                            <label for="toggleFields2" class="mb-0 mr-2">Affectation Arme</label>
                                            <input type="checkbox" id="toggleFields2">
                                        {{-- </div> --}}
                                    </div>
                                    <div class="border p-3 rounded">
                                    <fieldset id="fieldset-arme" disabled>
                                        <div class="form-group mb-2" id="vehicule_select_container">
                                            <label for="arme">N° Seri</label>
                                            <select name="armes[]" id="arme" class="form-control selectpicker" data-live-search="true" multiple>
                                                {{-- <option value=""></option> --}}
                                                @forelse ($armes as $arme)
                                                    <option value="{{ $arme->id }}">{{ $arme->numero_serie }}</option>
                                                @empty
                                                    <option value="">Aucune ligne</option>
                                                @endforelse
                                            </select>
                                            @error('arme_id')
                                                <span class="text-sm text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </fieldset>
                                    </div>
                                </div>

                                <div class="info-box mb-3 d-none">
                                    {{-- <div class="d-flex justify-content-between align-items-center mb-2"> --}}
                                        {{-- <h5 class="mb-0">Affectation Munition</h5> --}}
                                        <div class="d-flex align-items-center">
                                            <label for="toggleFields" class="mb-0 mr-2">Affectation Munition</label>
                                            <input type="checkbox" id="toggleFields">
                                        {{-- </div> --}}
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
                                                                <option value="{{ $munition->id }}" {{ old('munition_id') == $munition->id ? 'selected' : '' }}>
                                                                    {{ $munition->categorie->nom_cat_munition ?? 'N/A' }} | {{ $munition->calibrecat->calibre_cat ?? 'N/A' }} | Nbre: {{ $munition->quant_munition }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="form-group mb-2">
                                                        <label for="quant_affectmunition">Quantité</label>
                                                        <input type="number" name="quant_affectmunition" id="quant_affectmunition" value="{{ old('quant_affectmunition') }}" class="form-control">
                                                        @error('quant_affectmunition')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                                <!-- Colonne droite -->
                                                <div class="col-md-6">
                                                    <div class="form-group mb-2">
                                                        <label for="munition_compte_id">Unité de gestion</label>
                                                        <select name="munition_compte_id" id="munition_compte_id" class="form-control" required>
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
                                <div class="info-box mb-3 d-none">
                                    {{-- <div class="d-flex justify-content-between align-items-center mb-2"> --}}
                                        <div class="d-flex align-items-center">
                                            {{-- <h5>Affectation Matériels Specifique</h5> --}}
                                            <label for="toggleFields1" class="mb-0 mr-2">Affectation Optiques</label>
                                            <input type="checkbox" id="toggleFields1">
                                        </div>
                                    {{-- </div> --}}
                                    <div class="border p-3 rounded">
                                        <fieldset id="fieldset-specifique" disabled>
                                        <div class="form-group mb-2">
                                        <label for="materielspecifique">N° Seri materiel specifique</label>
                                            <select name="materielspecifiques[]" id="materielspecifique" class="form-control selectpicker" data-live-search="true" multiple>
                                                @forelse ($materielspecifiques as $materielspecifique)
                                                    <option value="{{ $materielspecifique->id }}">{{ $materielspecifique->num_serie. '('.$materielspecifique->nomMat.')' }}</option>
                                                @empty
                                                    <option value="">Aucune ligne</option>
                                                @endforelse
                                            </select>
                                            @error('materielspecifique_id')
                                                <span class="text-sm text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </fieldset>
                                    </div>
                                </div>

                                <div class="info-box mb-3 d-none">
                                    {{-- <div class="d-flex justify-content-between align-items-center mb-2"> --}}
                                        {{-- <h5>Affectation Chargeur</h5> --}}
                                        <div class="d-flex align-items-center">
                                            <label for="toggleFields3" class="mb-0 mr-2">Affectation Chargeur</label>
                                            <input type="checkbox" id="toggleFields3">
                                        {{-- </div> --}}
                                    </div>
                                    <div class="border p-3 rounded">
                                        <fieldset id="fieldset-chargeur" disabled>
                                    <div class="form-group mb-2">
                                        <label for="chargeur">Categorie Chargeur</label>
                                            <select name="chargeurs[]" id="chargeur" class="form-control selectpicker" data-live-search="true" multiple>
                                                {{-- <option value=""></option> --}}
                                                @forelse ($chargeurs as $chargeur)
                                                    <option value="{{ $chargeur->id }}">{{ $chargeur->calibre->nomCalibrearme. '(Qte:'.$chargeur->quant_chargeur. ')' }}</option>
                                                @empty
                                                    <option value="">Aucune ligne</option>
                                                @endforelse
                                            </select>
                                            @error('chargeur_id')
                                                <span class="text-sm text-danger">{{ $message }}</span>
                                            @enderror
                                    </div>
                                        <div class="form-group mb-2">
                                        <label for="quant_affectchargeur">Quantité Chargeur</label>
                                        <input type="number" name="quant_affectchargeur" id="quant_affectchargeur" value="{{ old('quant_affectchargeur') }}" class="form-control">
                                        @error('quant_affectchargeur')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    </fieldset>
                                    </div>
                                </div>

                                <div class="info-box mb-3 d-none">
                                    <div class="d-flex align-items-center">
                                        <label for="toggleFields4" class="mb-0 mr-2">Affectation Accessoires</label>
                                        <input type="checkbox" id="toggleFields4">
                                    </div>
                                    <div class="border p-3 rounded">
                                        <fieldset id="fieldset-accessoire" disabled>
                                            <div id="accessoires-container">
                                                <div class="accessoire-line mb-3 border p-2 rounded">
                                                    <div class="form-group mb-2">
                                                        <label>Accessoire</label>
                                                        <select name="accessoires[0][id]" class="form-control">
                                                            <option value="">-- Sélectionner --</option>
                                                            @foreach($accessoires as $accessoire)
                                                                <option value="{{ $accessoire->id }}">
                                                                    {{ $accessoire->nom_access }} (Stock: {{ $accessoire->quantite_access }})
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="form-group mb-2">
                                                        <label>Quantité</label>
                                                        <input type="number" name="accessoires[0][quantite]" class="form-control" min="1" placeholder="Quantité">
                                                    </div>
                                                    <button type="button" class="btn btn-sm btn-danger remove-accessoire-line">Supprimer</button>
                                                </div>
                                            </div>
                                            <button type="button" id="add-accessoire-line" class="btn btn-sm btn-primary mt-2">
                                                <i class="fa fa-plus"></i> Ajouter un accessoire
                                            </button>
                                        </fieldset>
                                    </div>
                                </div>

                                </div>
                            </div>
                            <div class="form-group py-2">
                                <div class="text-right">
                                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                                </div>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                        @can('créer Affectation armes')
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Tableaux des Affectations Arme</div>
                        </div>
                        @endcan
                        <div class="table-responsive">
                            <table id="permissionsTable" class=" display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">N° Affect</th>
                                        <th scope="col">Inco </th>
                                        <th scope="col">Nom & Prenom</th>
                                        <th scope="col">Qte Arme</th>
                                        <th scope="col">Qte Chargeur</th>
                                        <th scope="col">Qte Munition</th>
                                        <th scope="col">Qte Optiques</th>
                                        <th scope="col">Qte Accessoires</th>
                                        <th scope="col">Suivie</th>
                                        @can('imprime Affectation armes')
                                        <th scope="col">Imprimer</th>
                                        @endcan
                                        {{-- <th scope="col">Service</th>
                                        <th scope="col">Observation</th> --}}
                                        <th scope="col">Créé par</th>
                                        @can('action Affectation armes')
                                        <th scope="col">Actions</th>
                                        @endcan
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($affectarmes as $affectarme)
                                    <tr>
                                        <td>{{ $affectarme->ordre }}</td>
                                        <td>{{ $affectarme->inco_affect }}</td>
                                        <td>{{ $affectarme->nom_prenomaffect ?? 'N/A'}}</td>
                                        <td>{{ $affectarme->armes->count() }}</td>
                                        <td>{{ $affectarme->affectchargeur->sum('quant_affectchargeur') }}</td>
                                        <td>{{ $affectarme->affectmunition->sum('quant_reelmunition') }}</td>
                                        <td>{{ $affectarme->materielspecifiques->count() }}</td>
                                        <td>{{ $affectarme->affectaccessoire->sum('quant_affectaccessoire') }}</td>
                                        @php
                                            $nbArmes = $affectarme->armes->count();
                                            $nbChargeurs = $affectarme->affectchargeur->sum('quant_affectchargeur');
                                            $nbMunitions = $affectarme->affectmunition->sum('quant_reelmunition');
                                            $nbSpecifiques = $affectarme->materielspecifiques->count();
                                        @endphp

                                        <td>
                                            @if ($nbArmes == 0 && $nbChargeurs == 0 && $nbMunitions == 0 && $nbSpecifiques == 0)
                                                <span class="badge badge-success">Réintégré</span>
                                            @else
                                                <span class="badge badge-warning">En cours</span>
                                            @endif
                                        </td>
                                        @can('imprime Affectation armes')
                                        <td>
                                            <a href="{{ route('utilisateur.affectarmes.print', $affectarme->id) }}" target="_blank" class="btn btn-primary btn-sm">
                                                <i class="fas fa-print"></i>
                                            </a>
                                        </td>
                                        @endcan
                                        {{-- <td>{{ $affectarme->service_affect }}</td>
                                        <td>{{ $affectarme->obs_affect ?? 'N/A'}}</td> --}}
                                        <td>{{ $affectarme->creator?->name ?? 'N/A' }}</td>
                                        <td>
                                            @can('action Affectation armes')
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenuButton{{ $affectarme->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-sm" aria-labelledby="dropdownMenuButton{{ $affectarme->id }}">
                                                    @can('modifier Affectation armes')
                                                    <a class="dropdown-item text-warning" href="{{ route('utilisateur.affectarmemas.edit', $affectarme->id) }}">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    @endcan
                                                    @can('show Affectation armes')
                                                    <a  class="dropdown-item text-success"
                                                        href="{{route('utilisateur.affectarmemas.show', $affectarme->id)}}"> <i
                                                            class="fa fa-undo"></i></a>
                                                    @endcan
                                                    @can('show Affectation armes')
                                                    <a  class="dropdown-item text-success"
                                                        href="{{route('utilisateur.affectarmemas.show1', $affectarme->id)}}"> <i
                                                            class="fa fa-eye"></i></a>
                                                    @endcan
                                                    @can('supprimer Affectation armes')
                                                    <form action="{{ route('utilisateur.affectarmemas.destroy', $affectarme->id) }}" method="POST" onsubmit="return confirm('Confirmer la suppression ?');" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </form>
                                                    @endcan
                                                </div>
                                            </div>
                                            @endcan
                                        </td>


                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
        </div>
    </div>
</div>
</div>

<style>
.info-box h5 {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 1rem;
    color: #333;
    border-bottom: 1px solid #eee;
    padding-bottom: 0.5rem;
}
.btn-outline-gold {
    color: #daa520;
    border-color: #daa520;
}

.btn-outline-gold:hover {
    background-color: #daa520;
    color: white;
}
</style>


@endsection
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function toggleSection(type) {
    const section = document.getElementById('fieldset-' + type);
    const container = section.closest('.info-box');

    if (container.style.display === 'none' || container.classList.contains('d-none')) {
        container.classList.remove('d-none');
        section.disabled = false;
    } else {
        container.classList.add('d-none');
        section.disabled = true;
    }
}
</script>

<script>
    $(document).ready(function () {
        $('#munition_id').on('change', function () {
            let id = $(this).val();
            let $compteSelect = $('#munition_compte_id');

            $compteSelect.empty().append('<option value="">-- Veuillez patienter... --</option>');

            if (id) {
                let url = `{{ route('getmunitionscomptes', ':id') }}`.replace(':id', id);

                $.get(url, function (data) {
                    $compteSelect.empty();

                    if (Array.isArray(data) && data.length > 0) {
                        $compteSelect.append('<option value="">-- Sélectionner --</option>');
                        $.each(data, function (i, compte) {
                            $compteSelect.append(`<option value="${compte.id}">${compte.cat_nom} | Nbre: ${compte.nombre}</option>`);
                        });
                    } else {
                        $compteSelect.append('<option value="">Aucune unité trouvée</option>');
                    }
                }).fail(function () {
                    $compteSelect.empty().append('<option value="">Erreur de chargement</option>');
                });
            } else {
                $compteSelect.empty().append('<option value="">-- Sélectionner --</option>');
            }
        });
    });
</script>



<script>
    $(document).ready(function () {
        $('#toggleFields').on('change', function () {
            let isDisabled = !$(this).is(':checked');
            $('#fieldset-affectation').prop('disabled', isDisabled);
        });
    });
    $(document).ready(function () {
        $('#toggleFields1').on('change', function () {
            let isDisabled = !$(this).is(':checked');
            $('#fieldset-specifique').prop('disabled', isDisabled);
        });
    });
    $(document).ready(function () {
        $('#toggleFields2').on('change', function () {
            let isDisabled = !$(this).is(':checked');
            $('#fieldset-arme').prop('disabled', isDisabled);
        });
    });
    $(document).ready(function () {
        $('#toggleFields3').on('change', function () {
            let isDisabled = !$(this).is(':checked');
            $('#fieldset-chargeur').prop('disabled', isDisabled);
        });
    });
    $(document).ready(function () {
        $('#toggleFields4').on('change', function () {
            let isDisabled = !$(this).is(':checked');
            $('#fieldset-accessoire').prop('disabled', isDisabled);
        });
    });

    // Gestion des lignes d'accessoires
    let indexAccessoire = 1;
    $(document).on('click', '#add-accessoire-line', function() {
        const newLine = `
            <div class="accessoire-line mb-3 border p-2 rounded">
                <div class="form-group mb-2">
                    <label>Accessoire</label>
                    <select name="accessoires[${indexAccessoire}][id]" class="form-control">
                        <option value="">-- Sélectionner --</option>
                        @foreach($accessoires as $accessoire)
                            <option value="{{ $accessoire->id }}">
                                {{ $accessoire->nom_access }} (Stock: {{ $accessoire->quantite_access }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group mb-2">
                    <label>Quantité</label>
                    <input type="number" name="accessoires[${indexAccessoire}][quantite]" class="form-control" min="1" placeholder="Quantité">
                </div>
                <button type="button" class="btn btn-sm btn-danger remove-accessoire-line">Supprimer</button>
            </div>
        `;
        $('#accessoires-container').append(newLine);
        indexAccessoire++;
    });

    $(document).on('click', '.remove-accessoire-line', function() {
        if ($('.accessoire-line').length > 1) {
            $(this).closest('.accessoire-line').remove();
        } else {
            alert('Vous devez conserver au moins une ligne');
        }
    });
</script>



