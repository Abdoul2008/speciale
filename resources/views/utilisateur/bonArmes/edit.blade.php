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

                            <!-- Matériel spécifique -->
                            <button type="button" class="btn btn-warning mx-1" data-toggle="modal" data-target="#materielModal">
                                Matériel Spécifique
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

                    </div>
                    <div id="dynamic-hidden-fields"></div>

                    <div class="form-group text-right">
                        <button type="submit" class="btn btn-primary">Mettre à jour</button>
                    </div>
                        @include('utilisateur.bonArmes.modal_edit_armema')

                </form>
            </div>
        </div>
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
  function loadUnites($line, calibreId) {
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
            $compteSelect.append(`<option value="${compte.id}">${compte.cat_nom} | Nbre: ${compte.nombre}</option>`);
          });
        } else {
          $compteSelect.append('<option value="">Aucune unité trouvée</option>');
        }
      })
      .fail(function () {
        $compteSelect.empty().append('<option value="">Erreur de chargement</option>');
      });
  }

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
    $newLine.find('.munition-compte-select').empty().append('<option value="">-- Sélectionnez d\'abord un calibre --</option>');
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
    let index = 0;

    // Ajouter une nouvelle ligne
    $('#addChargeurBtn').click(function() {
        index++;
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
    });

    // Supprimer une ligne
    $('#chargeurContainer').on('click', '.btn-remove-line', function() {
        $(this).closest('.chargeurLine').remove();
    });
});
</script>
@endsection
