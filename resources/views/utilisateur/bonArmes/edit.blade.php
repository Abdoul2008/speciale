@extends('index')
@section('content')

<div class="content-wrapper">
    <div class="container-fluid">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <div class="card mt-3">
            <div class="card-body">
                <h4 class="mb-3">Modifier un Bon</h4>
                <form action="{{ route('utilisateur.bonarmements.update', $bon->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="redirect_url" value="{{ url()->previous() }}">

                    <div class="row">
                        <!-- Colonne gauche -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="service">Service/Unité</label>
                                <select name="service_id" id="service" class="form-control selectpicker" data-live-search="true">
                                    <option value="">-- Choisir --</option>
                                    @foreach ($services as $serv)
                                        <option value="{{ $serv->id }}" {{ $bon->service_id == $serv->id ? 'selected' : '' }}>
                                            {{ $serv->libelle }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Nom</label>
                                <input type="text" name="nom" value="{{ old('nom', $bon->nom) }}" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Prénom</label>
                                <input type="text" name="prenom" value="{{ old('prenom', $bon->prenom) }}" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Inco</label>
                                <input type="text" name="inco" value="{{ old('inco', $bon->inco) }}" class="form-control">
                            </div>
                        </div>

                        <!-- Colonne droite -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Grade</label>
                                <select name="grade_id" class="form-control selectpicker" data-live-search="true">
                                    <option value="">-- Choisir --</option>
                                    @foreach ($grades as $grad)
                                        <option value="{{ $grad->id }}" {{ $bon->grade_id == $grad->id ? 'selected' : '' }}>
                                            {{ $grad->libelleGrade }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Motif</label>
                                <input type="text" name="motif" value="{{ old('motif', $bon->motif) }}" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Date du bon</label>
                                <input type="date" name="date_bon" value="{{ old('date_bon', $bon->date_bon->format('Y-m-d')) }}" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Observation</label>
                                <input type="text" name="observation" value="{{ old('observation', $bon->observation) }}" class="form-control">
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- Boutons Matériel -->
                    <div class="form-group text-center">
                        <label class="d-block mb-3">Type de matériel</label>

                            <!-- Arme -->
                            <button type="button" class="btn btn-danger mx-1" data-toggle="modal" data-target="#armeModal">
                                Arme
                                @if($bon->armes->count() > 0)
                                    ✅
                                @endif
                            </button>

                            <!-- Optique -->
                            <button type="button" class="btn btn-warning mx-1" data-toggle="modal" data-target="#materielModal">
                                Optiques
                                @if($bon->materielspecifiques->count() > 0)
                                    ✅
                                @endif
                            </button>

                            <!-- Chargeur -->
                            <button type="button" class="btn btn-success mx-1" data-toggle="modal" data-target="#chargeurModal">
                                Chargeur
                                @if($bon->chargeurs->count() > 0)
                                    ✅
                                @endif
                            </button>

                            <!-- Munition -->
                            <button type="button" class="btn btn-info mx-1" data-toggle="modal" data-target="#munitionModal">
                                Munition
                                @if($bon->munitions->count() > 0)
                                    ✅
                                @endif
                            </button>

                            <!-- Accessoires -->
                            <button type="button" class="btn btn-primary mx-1" data-toggle="modal" data-target="#accessoireModal">
                                Accessoires
                                @if($bon->bonAccessoires->count() > 0)
                                    ✅
                                @endif
                            </button>

                    </div>
                    <div id="dynamic-hidden-fields"></div>

                    <div class="form-group text-right">
                        <button type="submit" class="btn btn-primary">Mettre à jour</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Arme -->
<div class="modal fade" id="armeModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Bon Arme</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="form-group border border-dark p-3">
                    <label for="arme" class="text-dark">N° Série</label>
                    <select id="arme" name="armes[]" class="form-control selectpicker" data-live-search="true" multiple>
                        @foreach ($armes as $arme)
                            <option value="{{ $arme->id }}"
                                {{ $bon->armes->contains($arme->id) ? 'selected' : '' }}>
                                {{ $arme->numero_serie }} - {{ $arme->etat }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Optique -->
<div class="modal fade" id="materielModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title">Bon des Optiques</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="form-group border border-dark p-3">
                    <label for="mat" class="text-dark font-weight-bold">N° Série</label>
                    <select id="mat" name="materielspecifiques[]" class="form-control selectpicker" data-live-search="true" multiple>
                        @foreach ($materielspecifiques as $mat)
                            <option value="{{ $mat->id }}"
                                {{ $bon->materielspecifiques->contains($mat->id) ? 'selected' : '' }}>
                                {{ $mat->num_serie }} - {{ $mat->nomMat }}
                            </option>
                        @endforeach
                    </select>
                    @error('materielspecifiques')
                        <span class="text-danger text-sm">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Chargeur -->
<div class="modal fade" id="chargeurModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form id="chargeurForm">
      <div class="modal-content">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title">Bon des Chargeurs</h5>
          <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
        </div>
        <div class="modal-body">
          <div id="chargeurContainer">
            @if($bon->chargeurs->count() > 0)
              @foreach($bon->chargeurs as $index => $chargeurExistant)
                <div class="chargeurLine form-group p-3 d-flex gap-2 align-items-center" style="border: 3px solid black; background-color: white;">
                  <select name="chargeurs[{{ $index }}][chargeur_id]" class="form-control text-success" data-live-search="true" required
                          style="border: 3px solid black; outline: none;">
                    <option value="">-- Sélectionner un chargeur --</option>
                    @foreach ($chargeurs as $chargeur)
                      <option value="{{ $chargeur->id }}" {{ $chargeurExistant->id == $chargeur->id ? 'selected' : '' }}>
                        {{ $chargeur->calibre->nomCalibrearme }} (Qte:{{ $chargeur->quant_chargeur }})
                      </option>
                    @endforeach
                  </select>
                  <input type="number" name="chargeurs[{{ $index }}][quant_bonchargeur]" class="form-control" min="1"
                         value="{{ $chargeurExistant->pivot->quant_bonchargeur }}" placeholder="Quantité" required
                         style="border: 3px solid rgb(40, 74, 187); outline: none; background-color: rgb(0, 0, 0); color: white;">
                  <button type="button" class="btn btn-danger btn-sm btn-remove-line">-</button>
                </div>
              @endforeach
            @else
              <div class="chargeurLine form-group p-3 d-flex gap-2 align-items-center" style="border: 3px solid black; background-color: white;">
                <select name="chargeurs[0][chargeur_id]" class="form-control text-success" data-live-search="true" required
                        style="border: 3px solid black; outline: none;">
                  <option value="">-- Sélectionner un chargeur --</option>
                  @foreach ($chargeurs as $chargeur)
                    <option value="{{ $chargeur->id }}">{{ $chargeur->calibre->nomCalibrearme }} (Qte:{{ $chargeur->quant_chargeur }})</option>
                  @endforeach
                </select>
                <input type="number" name="chargeurs[0][quant_bonchargeur]" class="form-control" min="1" placeholder="Quantité" required
                       style="border: 3px solid rgb(40, 74, 187); outline: none; background-color: rgb(0, 0, 0); color: white;">
                <button type="button" class="btn btn-danger btn-sm btn-remove-line">-</button>
              </div>
            @endif
          </div>
          <button type="button" id="addChargeurBtn" class="btn btn-primary btn-sm mt-2">+ Ajouter</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Modal Munitions -->
<div class="modal fade" id="munitionModal" tabindex="-1" role="dialog" aria-labelledby="munitionModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document" style="max-width: 700px;">
    <form id="munitionForm">
      <div class="modal-content">
        <div class="modal-header bg-info text-white">
          <h5 class="modal-title" id="munitionModalLabel">Bon des Munitions</h5>
          <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fermer">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div id="munitionContainer">
            @if($bon->munitions->count() > 0)
              @foreach($bon->munitions as $index => $munitionExistante)
                <div class="munitionLine form-group border border-dark p-2 mb-2 d-flex align-items-center gap-2" style="border: 3px solid black;">
                  <select name="munitions[{{ $index }}][munition_id]" class="form-control munition-select text-blue-light" required
                          style="background-color: white; border: 3px solid black; outline: none; color: black; width: 40%;">
                    <option value="">-- Sélectionner --</option>
                    @foreach($munitions as $munition)
                      <option value="{{ $munition->id }}" {{ $munitionExistante->id == $munition->id ? 'selected' : '' }}>
                        {{ $munition->categorie->nom_cat_munition }} | {{ $munition->calibrecat->calibre_cat }} | Nbre: {{ $munition->quant_munition }}
                      </option>
                    @endforeach
                  </select>
                  <select name="munitions[{{ $index }}][munition_compte_id]" class="form-control border border-dark text-blue-light munition-compte-select" required
                          style="background-color: white; border: 3px solid black; outline: none; color: black; width: 30%;"
                          data-selected="{{ $munitionExistante->pivot->munition_compte_id }}">
                    <option value="">-- Chargement... --</option>
                  </select>
                  <input type="number" name="munitions[{{ $index }}][quant_bonmunition]" min="1" required
                         value="{{ $munitionExistante->pivot->quant_bonmunition }}"
                         class="form-control border border-dark"
                         style="border: 3px solid black; outline: none; color: black; width: 15%; background-color: rgb(0, 0, 0);" placeholder="Quantité">
                  <button type="button" class="btn btn-danger btn-sm btn-remove-line" style="flex-shrink: 0;">-</button>
                </div>
              @endforeach
            @else
              <div class="munitionLine form-group border border-dark p-2 mb-2 d-flex align-items-center gap-2" style="border: 3px solid black;">
                <select name="munitions[0][munition_id]" class="form-control munition-select text-blue-light" required
                        style="background-color: white; border: 3px solid black; outline: none; color: black; width: 40%;">
                  <option value="">-- Sélectionner --</option>
                  @foreach($munitions as $munition)
                    <option value="{{ $munition->id }}">{{ $munition->categorie->nom_cat_munition }} | {{ $munition->calibrecat->calibre_cat }} | Nbre: {{ $munition->quant_munition }}</option>
                  @endforeach
                </select>
                <select name="munitions[0][munition_compte_id]" class="form-control border border-dark text-blue-light munition-compte-select" required
                        style="background-color: white; border: 3px solid black; outline: none; color: black; width: 30%;">
                  <option value="">-- Sélectionnez d'abord un calibre --</option>
                </select>
                <input type="number" name="munitions[0][quant_bonmunition]" min="1" required
                       class="form-control border border-dark"
                       style="border: 3px solid black; outline: none; color: black; width: 15%; background-color: rgb(0, 0, 0);" placeholder="Quantité">
                <button type="button" class="btn btn-danger btn-sm btn-remove-line" style="flex-shrink: 0;">-</button>
              </div>
            @endif
          </div>
          <button type="button" id="addMunitionBtn" class="btn btn-primary btn-sm">+ Ajouter</button>
        </div>
      </div>
    </form>
  </div>
</div>


<!-- Modal Accessoires -->
<div class="modal fade" id="accessoireModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form id="accessoireForm">
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title">Bon des Accessoires</h5>
          <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
        </div>
        <div class="modal-body">
          <div id="accessoireContainer">
            @if($bon->bonAccessoires->count() > 0)
              @foreach($bon->bonAccessoires as $index => $bonAccessoire)
              <div class="accessoireLine form-group p-3 d-flex gap-2 align-items-center" style="border: 3px solid black; background-color: white;">
                <select name="accessoires[{{$index}}][accessoire_id]" class="form-control text-primary" required
                        style="border: 3px solid black; outline: none;">
                  <option value="">-- Sélectionner un accessoire --</option>
                  @if(isset($accessoires))
                    @foreach ($accessoires as $accessoire)
                      <option value="{{ $accessoire->id }}" {{ $bonAccessoire->accessoire_id == $accessoire->id ? 'selected' : '' }}>
                        {{ $accessoire->nom_access }} (Qte:{{ $accessoire->quantite_access }})
                      </option>
                    @endforeach
                  @endif
                </select>
                <input type="number" name="accessoires[{{$index}}][quant_bonaccessoire]" value="{{ $bonAccessoire->quant_bonaccessoire }}" class="form-control" min="1" placeholder="Quantité" required
                       style="border: 3px solid rgb(40, 74, 187); outline: none; background-color: rgb(0, 0, 0); color: white;">
                <button type="button" class="btn btn-danger btn-sm btn-remove-line">-</button>
              </div>
              @endforeach
            @else
              <div class="accessoireLine form-group p-3 d-flex gap-2 align-items-center" style="border: 3px solid black; background-color: white;">
                <select name="accessoires[0][accessoire_id]" class="form-control text-primary" required
                        style="border: 3px solid black; outline: none;">
                  <option value="">-- Sélectionner un accessoire --</option>
                  @if(isset($accessoires))
                    @foreach ($accessoires as $accessoire)
                      <option value="{{ $accessoire->id }}">{{ $accessoire->nom_access }} (Qte:{{ $accessoire->quantite_access }})</option>
                    @endforeach
                  @endif
                </select>
                <input type="number" name="accessoires[0][quant_bonaccessoire]" class="form-control" min="1" placeholder="Quantité" required
                       style="border: 3px solid rgb(40, 74, 187); outline: none; background-color: rgb(0, 0, 0); color: white;">
                <button type="button" class="btn btn-danger btn-sm btn-remove-line">-</button>
              </div>
            @endif
          </div>
          <button type="button" id="addAccessoireBtn" class="btn btn-primary btn-sm mt-2">+ Ajouter</button>
        </div>
      </div>
    </form>
  </div>
</div>



<style>

    .btn {
  color: inherit; /* conserve la couleur du texte */
  border: 2px solid currentColor; /* bordure de la même couleur que le texte */
  transition: background-color 0.3s ease, color 0.3s ease;
}

.btn-danger:hover {
  background-color: #dc3545 !important; /* rouge Bootstrap */
  color: white !important;
}

.btn-warning:hover {
  background-color: #ffc107 !important; /* jaune Bootstrap */
  color: black !important;
}

.btn-success:hover {
  background-color: #28a745 !important; /* vert Bootstrap */
  color: white !important;
}

.btn-info:hover {
  background-color: #17a2b8 !important; /* bleu Bootstrap */
  color: white !important;
}

</style>
<script>
$(document).ready(function () {
  const container = $('#munitionContainer');
  const addBtn = $('#addMunitionBtn');

  // Fonction pour charger les unités selon calibre choisi (AJAX)
  function loadUnites($line, calibreId, selectedCompteId = null) {
    const $compteSelect = $line.find('.munition-compte-select');
    $compteSelect.empty().append('<option>-- Veuillez patienter... --</option>');

    if (!calibreId) {
      $compteSelect.empty().append('<option value="">-- Sélectionnez d\'abord un calibre --</option>');
      return;
    }

    const urlTemplate = "{{ route('getmunitionscomptes', ':id') }}";
    const url = urlTemplate.replace(':id', calibreId);

    $.get(url)
      .done(function (data) {
        $compteSelect.empty();
        if (Array.isArray(data) && data.length > 0) {
          $compteSelect.append('<option value="">-- Sélectionner --</option>');
          $.each(data, function (i, compte) {
            const isSelected = selectedCompteId && compte.id == selectedCompteId ? 'selected' : '';
            $compteSelect.append(`<option value="${compte.id}" ${isSelected}>${compte.cat_nom} | Nbre: ${compte.nombre}</option>`);
          });
        } else {
          $compteSelect.append('<option value="">Aucune unité trouvée</option>');
        }
      })
      .fail(function () {
        $compteSelect.empty().append('<option value="">Erreur de chargement</option>');
      });
  }

  // Charger les unités pour les munitions existantes au chargement de la page
  container.find('.munitionLine').each(function() {
    const $line = $(this);
    const calibreId = $line.find('.munition-select').val();
    const selectedCompteId = $line.find('.munition-compte-select').data('selected');

    if (calibreId) {
      loadUnites($line, calibreId, selectedCompteId);
    }
  });

  // Met à jour les indices dans les attributs name (pour envoi correct en tableau associatif)
  function updateIndices() {
    container.find('.munitionLine').each(function(index) {
      $(this).find('.munition-select').attr('name', `munitions[${index}][munition_id]`);
      $(this).find('.munition-compte-select').attr('name', `munitions[${index}][munition_compte_id]`);
      $(this).find('input[type=number]').attr('name', `munitions[${index}][quant_bonmunition]`);
    });
  }

  // Au changement du calibre dans une ligne donnée, charge les unités correspondantes
  container.on('change', '.munition-select', function () {
    const $line = $(this).closest('.munitionLine');
    const calibreId = $(this).val();
    loadUnites($line, calibreId);
  });

  // Ajouter une nouvelle ligne
  addBtn.on('click', function () {
    const $firstLine = container.find('.munitionLine').first();
    const $newLine = $firstLine.clone();

    // Reset valeurs du clone
    $newLine.find('select').val('');
    $newLine.find('.munition-compte-select').empty().append('<option value="">-- Sélectionnez d\'abord un calibre --</option>').removeAttr('data-selected');
    $newLine.find('input[type=number]').val('');

    container.append($newLine);

    // Met à jour les indices pour tous les champs
    updateIndices();
  });

  // Supprimer une ligne (au moins une doit rester)
  container.on('click', '.btn-remove-line', function () {
    if (container.find('.munitionLine').length > 1) {
      $(this).closest('.munitionLine').remove();
      updateIndices();
    } else {
      alert('Vous devez avoir au moins un groupe de munition.');
    }
  });

  // Optionnel : Validation ou soumission du formulaire
  $('#munitionForm').on('submit', function (e) {
    // Tu peux ajouter une validation ici si nécessaire
  });
});
</script>

<script>
$(document).ready(function() {
    // Obtenir le nombre initial de chargeurs existants
    let index = $('#chargeurContainer .chargeurLine').length;

    // Ajouter une nouvelle ligne
    $('#addChargeurBtn').click(function() {
        let newLine = `
            <div class="chargeurLine form-group p-3 d-flex gap-2 align-items-center" style="border: 3px solid black; background-color: white;">
                <select name="chargeurs[${index}][chargeur_id]" class="form-control text-success" data-live-search="true" required
                        style="border: 3px solid black; outline: none;">
                    <option value="">-- Sélectionner un chargeur --</option>
                    @foreach ($chargeurs as $chargeur)
                      <option value="{{ $chargeur->id }}">{{ $chargeur->calibre->nomCalibrearme }} (Qte:{{ $chargeur->quant_chargeur }})</option>
                    @endforeach
                </select>
                <input type="number" name="chargeurs[${index}][quant_bonchargeur]" class="form-control" min="1" placeholder="Quantité" required
                       style="border: 3px solid rgb(40, 74, 187); outline: none; background-color: rgb(0, 0, 0); color: white;">
                <button type="button" class="btn btn-danger btn-sm btn-remove-line">-</button>
            </div>
        `;
        $('#chargeurContainer').append(newLine);
        index++;
    });
    });

    // Supprimer une ligne
    $('#chargeurContainer').on('click', '.btn-remove-line', function() {
        $(this).closest('.chargeurLine').remove();
    });
});
</script>

<script>
$(document).ready(function() {
    // Obtenir le nombre initial d'accessoires existants
    let indexAccessoire = $('#accessoireContainer .accessoireLine').length;

    // Ajouter une nouvelle ligne
    $('#addAccessoireBtn').click(function() {
        let newLine = `
            <div class="accessoireLine form-group p-3 d-flex gap-2 align-items-center" style="border: 3px solid black; background-color: white;">
                <select name="accessoires[${indexAccessoire}][accessoire_id]" class="form-control text-primary" required
                        style="border: 3px solid black; outline: none;">
                    <option value="">-- Sélectionner un accessoire --</option>
                    @if(isset($accessoires))
                      @foreach ($accessoires as $accessoire)
                        <option value="{{ $accessoire->id }}">{{ $accessoire->nom_access }} (Qte:{{ $accessoire->quantite_access }})</option>
                      @endforeach
                    @endif
                </select>
                <input type="number" name="accessoires[${indexAccessoire}][quant_bonaccessoire]" class="form-control" min="1" placeholder="Quantité" required
                       style="border: 3px solid rgb(40, 74, 187); outline: none; background-color: rgb(0, 0, 0); color: white;">
                <button type="button" class="btn btn-danger btn-sm btn-remove-line">-</button>
            </div>
        `;
        $('#accessoireContainer').append(newLine);
        indexAccessoire++;
    });

    // Supprimer une ligne
    $('#accessoireContainer').on('click', '.btn-remove-line', function() {
        $(this).closest('.accessoireLine').remove();
    });
});
</script>

<script>
    $('form').on('submit', function (e) {
        $('#dynamic-hidden-fields').empty();

        // Armes
        $('#arme option:selected').each(function () {
            $('#dynamic-hidden-fields').append(
                `<input type="hidden" name="armes[]" value="${$(this).val()}">`
            );
        });

        // Matériels spécifiques
        $('#mat option:selected').each(function () {
            $('#dynamic-hidden-fields').append(
                `<input type="hidden" name="materielspecifiques[]" value="${$(this).val()}">`
            );
        });

        // Chargeurs
        $('#chargeurContainer .chargeurLine').each(function (index) {
            const chargeurId = $(this).find('select[name^="chargeurs"]').val();
            const quantite = $(this).find('input[name^="chargeurs"]').val();

            if (chargeurId && quantite) {
                $('#dynamic-hidden-fields').append(`
                    <input type="hidden" name="chargeurs[${index}][chargeur_id]" value="${chargeurId}">
                    <input type="hidden" name="chargeurs[${index}][quant_bonchargeur]" value="${quantite}">
                `);
            }
        });

        // Munitions
        $('#munitionContainer .munitionLine').each(function (index) {
            const munitionId = $(this).find(`select[name="munitions[${index}][munition_id]"]`).val();
            const compteId = $(this).find(`select[name="munitions[${index}][munition_compte_id]"]`).val();
            const quantite = $(this).find(`input[name="munitions[${index}][quant_bonmunition]"]`).val();

            if (munitionId && compteId && quantite) {
                $('#dynamic-hidden-fields').append(`
                    <input type="hidden" name="munitions[${index}][munition_id]" value="${munitionId}">
                    <input type="hidden" name="munitions[${index}][munition_compte_id]" value="${compteId}">
                    <input type="hidden" name="munitions[${index}][quant_bonmunition]" value="${quantite}">
                `);
            }
        });

        // Accessoires
        $('#accessoireContainer .accessoireLine').each(function (index) {
            const accessoireId = $(this).find('select[name^="accessoires"]').val();
            const quantite = $(this).find('input[name^="accessoires"]').val();

            if (accessoireId && quantite) {
                $('#dynamic-hidden-fields').append(`
                    <input type="hidden" name="accessoires[${index}][accessoire_id]" value="${accessoireId}">
                    <input type="hidden" name="accessoires[${index}][quant_bonaccessoire]" value="${quantite}">
                `);
            }
        });
    });
</script>

<style>
    .text-blue-light {
      color: #0c9aecea !important;
    }
</style>
@endsection
