@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-plus-circle"></i> Créer une Nouvelle Mission
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('missions.store') }}" method="POST" enctype="multipart/form-data" id="missionForm">
                        @csrf

                        <!-- Informations du Chef de Mission -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="prenom_chef" class="form-label">Prénom du Chef de Mission <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('prenom_chef') is-invalid @enderror"
                                       id="prenom_chef" name="prenom_chef" value="{{ old('prenom_chef') }}" required>
                                @error('prenom_chef')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="nom_chef" class="form-label">Nom du Chef de Mission <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nom_chef') is-invalid @enderror"
                                       id="nom_chef" name="nom_chef" value="{{ old('nom_chef') }}" required>
                                @error('nom_chef')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Dates -->
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="date_debut" class="form-label">Date de Début <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('date_debut') is-invalid @enderror"
                                       id="date_debut" name="date_debut" value="{{ old('date_debut') }}" required>
                                @error('date_debut')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="nombre_mois" class="form-label">Nombre de Mois <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('nombre_mois') is-invalid @enderror"
                                       id="nombre_mois" name="nombre_mois" value="{{ old('nombre_mois', 1) }}"
                                       min="1" max="60" required>
                                @error('nombre_mois')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">La date de fin sera calculée automatiquement</small>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="date_fin_preview" class="form-label">Date de Fin (Estimée)</label>
                                <input type="text" class="form-control bg-light" id="date_fin_preview" readonly>
                            </div>
                        </div>

                        <!-- Nombre d'éléments et Ordre de mission -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nombre_elements" class="form-label">Nombre d'Éléments Concernés <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('nombre_elements') is-invalid @enderror"
                                       id="nombre_elements" name="nombre_elements" value="{{ old('nombre_elements', 1) }}"
                                       min="1" required>
                                @error('nombre_elements')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="ordre_mission" class="form-label">Ordre de Mission (Facultatif)</label>
                                <input type="file" class="form-control @error('ordre_mission') is-invalid @enderror"
                                       id="ordre_mission" name="ordre_mission" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                @error('ordre_mission')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Formats: PDF, DOC, DOCX, JPG, PNG (Max: 5MB)</small>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label for="description" class="form-label">Description de la Mission</label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                      id="description" name="description" rows="3">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Sélection des Parcs -->
                        <div class="mb-4">
                            <h5 class="mb-3">Demandes aux Parcs <span class="text-danger">*</span></h5>
                            <p class="text-muted">Cochez les parcs concernés et remplissez vos demandes</p>

                            @php
                                $parcs = [
                                    'informatique' => ['label' => 'Parc Informatique', 'icon' => 'laptop', 'color' => 'info'],
                                    'auto' => ['label' => 'Parc Automobile', 'icon' => 'car', 'color' => 'black'],
                                    'armement' => ['label' => 'Parc Armement', 'icon' => 'shield-alt', 'color' => 'secondary'],
                                    'transmission' => ['label' => 'Parc Transmission', 'icon' => 'broadcast-tower', 'color' => 'black'],
                                    'casernement' => ['label' => 'Parc Casernement', 'icon' => 'building', 'color' => 'info'],
                                ];
                            @endphp

                            @foreach($parcs as $key => $parc)
                            <div class="card mb-3">
                                <div class="card-header bg-{{ $parc['color'] }} text-white">
                                    <div class="form-check">
                                        <input class="form-check-input parc-checkbox" type="checkbox"
                                               id="parc_{{ $key }}" value="{{ $key }}" data-parc="{{ $key }}">
                                        <label class="form-check-label fw-bold" for="parc_{{ $key }}">
                                            <i class="fas fa-{{ $parc['icon'] }}"></i> {{ $parc['label'] }}
                                        </label>
                                    </div>
                                </div>

                                <!-- Zone de demandes (cachée par défaut) -->
                                <div class="card-body demandes-zone" id="demandes_{{ $key }}" style="display: none;">
                                    <div class="demandes-container" data-parc="{{ $key }}">
                                        <!-- Les lignes de demande seront ajoutées ici dynamiquement -->
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-{{ $parc['color'] }} mt-2 btn-add-demande"
                                            data-parc="{{ $key }}">
                                        <i class="fas fa-plus"></i> Ajouter une demande
                                    </button>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('missions.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Retour
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Enregistrer la Mission
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<script>
document.addEventListener('DOMContentLoaded', function () {

    const demandeCounters = {};

    /* =========================
       CALCUL DATE DE FIN
    ========================= */
    function calculateEndDate() {
        const dateDebut = document.getElementById('date_debut').value;
        const nombreMois = parseInt(document.getElementById('nombre_mois').value);

        if (!dateDebut || !nombreMois) return;

        const date = new Date(dateDebut);
        date.setMonth(date.getMonth() + nombreMois);

        const day   = String(date.getDate()).padStart(2, '0');
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const year  = date.getFullYear();

        document.getElementById('date_fin_preview').value =
            day + '/' + month + '/' + year;
    }

    calculateEndDate();
    document.getElementById('date_debut').addEventListener('change', calculateEndDate);
    document.getElementById('nombre_mois').addEventListener('change', calculateEndDate);

    /* =========================
       AJOUT DEMANDE
    ========================= */
    function addDemandeRow(parc) {

        if (!demandeCounters[parc]) demandeCounters[parc] = 0;
        const index = Date.now() + '_' + demandeCounters[parc]++;

        const container = document.querySelector(
            '.demandes-container[data-parc="' + parc + '"]'
        );

        const row = document.createElement('div');
        row.className = 'row mb-3 demande-row border-bottom pb-3';
        row.dataset.index = index;

        row.innerHTML = `
            <div class="col-md-5">
                <label class="form-label">Objet demandé <span class="text-danger">*</span></label>
                <input type="text" class="form-control"
                       name="demandes[${index}][objet_demande]" required>
                <input type="hidden"
                       name="demandes[${index}][type_parc]"
                       value="${parc}">
            </div>

            <div class="col-md-2">
                <label class="form-label">Quantité <span class="text-danger">*</span></label>
                <input type="number" class="form-control"
                       name="demandes[${index}][quantite]"
                       min="1" value="1" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Observation</label>
                <textarea class="form-control"
                          name="demandes[${index}][observation]"
                          rows="1"></textarea>
            </div>

            <div class="col-md-1 d-flex align-items-end">
                <button type="button"
                        class="btn btn-danger btn-sm btn-remove-demande">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        `;

        container.appendChild(row);
    }

    /* =========================
       CHECKBOX PARC
    ========================= */
    document.querySelectorAll('.parc-checkbox').forEach(cb => {

        cb.addEventListener('change', function () {

            const parc = this.value;
            const zone = document.getElementById('demandes_' + parc);
            const container = zone.querySelector('.demandes-container');

            if (this.checked) {
                zone.style.display = 'block';

                if (!container.querySelector('.demande-row')) {
                    addDemandeRow(parc);
                }

            } else {
                zone.style.display = 'none';
                container.innerHTML = '';
                demandeCounters[parc] = 0;
            }
        });
    });

    /* =========================
       AJOUT MANUEL DEMANDE
    ========================= */
    document.querySelectorAll('.btn-add-demande').forEach(btn => {

        btn.addEventListener('click', function () {
            addDemandeRow(this.dataset.parc);
        });
    });

    /* =========================
       SUPPRESSION DEMANDE
    ========================= */
    document.addEventListener('click', function (e) {

        if (e.target.closest('.btn-remove-demande')) {
            e.target.closest('.demande-row').remove();
        }
    });

    /* =========================
       VALIDATION FORMULAIRE
    ========================= */
    document.getElementById('missionForm').addEventListener('submit', function (e) {

        let hasParc = false;
        let hasDemande = false;

        document.querySelectorAll('.parc-checkbox').forEach(cb => {

            if (cb.checked) {
                hasParc = true;
                const parc = cb.value;

                if (
                    document.querySelectorAll(
                        '.demandes-container[data-parc="' + parc + '"] .demande-row'
                    ).length > 0
                ) {
                    hasDemande = true;
                }
            }
        });

        if (!hasParc || !hasDemande) {
            e.preventDefault();
            alert('Veuillez sélectionner au moins un parc avec une demande.');
        }
    });

});
</script>

