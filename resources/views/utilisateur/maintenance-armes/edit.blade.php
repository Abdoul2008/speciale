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
            <div id="error-message" class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Modifier la Maintenance d'Arme</div>
                            <a href="{{ route('utilisateur.maintenance-armes.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Retour
                            </a>
                        </div>
                        <hr>

                        <form action="{{ route('utilisateur.maintenance-armes.update', $maintenance->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <!-- Colonne gauche -->
                                <div class="col-md-6">
                                    <!-- Sélection arme ou saisie manuelle -->
                                    <div class="form-group" id="arme_select_container" style="{{ $maintenance->numero_serie_arme ? 'display:none;' : '' }}">
                                        <label for="arme_id">Arme (Facultatif)</label>
                                        <select name="arme_id" id="arme_id" class="form-control selectpicker" data-live-search="true">
                                            <option value="">-- Choisir une arme --</option>
                                            @foreach ($armes as $arme)
                                                <option value="{{ $arme->id }}" {{ $maintenance->arme_id == $arme->id ? 'selected' : '' }}>
                                                    {{ $arme->numero_serie ?? 'N/A' }} - {{ $arme->calibre ?? '' }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('arme_id')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <!-- Boutons de bascule -->
                                    <div class="mb-3">
                                        <button type="button" class="btn btn-sm btn-warning {{ $maintenance->numero_serie_arme ? 'd-none' : '' }}" id="btn_manual">
                                            <i class="fas fa-keyboard"></i> Saisir N° Série Manuellement
                                        </button>
                                        <button type="button" class="btn btn-sm btn-secondary {{ !$maintenance->numero_serie_arme ? 'd-none' : '' }}" id="btn_select">
                                            <i class="fas fa-list"></i> Choisir depuis la liste
                                        </button>
                                    </div>

                                    <!-- Champ manuel -->
                                    <div id="manual_field" style="{{ !$maintenance->numero_serie_arme ? 'display:none;' : '' }}">
                                        <div class="form-group">
                                            <label for="numero_serie_arme">N° Série Arme (Manuel)</label>
                                            <input type="text" name="numero_serie_arme" id="numero_serie_arme"
                                                   value="{{ old('numero_serie_arme', $maintenance->numero_serie_arme) }}"
                                                   class="form-control" placeholder="Ex: AR-2024-001">
                                            @error('numero_serie_arme')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="numero_maintenance">N° Maintenance <span class="text-danger">*</span></label>
                                        <input type="text" name="numero_maintenance" id="numero_maintenance"
                                               value="{{ old('numero_maintenance', $maintenance->numero_maintenance) }}"
                                               class="form-control" placeholder="Ex: MAINT-ARM-2024-001" required>
                                        @error('numero_maintenance')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="probleme_signale">Problème Signalé <span class="text-danger">*</span></label>
                                        <textarea name="probleme_signale" id="probleme_signale" rows="3"
                                                  class="form-control" placeholder="Décrivez le problème constaté" required>{{ old('probleme_signale', $maintenance->probleme_signale) }}</textarea>
                                        @error('probleme_signale')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="diagnostic">Diagnostic</label>
                                        <textarea name="diagnostic" id="diagnostic" rows="3"
                                                  class="form-control" placeholder="Diagnostic technique">{{ old('diagnostic', $maintenance->diagnostic) }}</textarea>
                                        @error('diagnostic')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="actions_effectuees">Actions Effectuées</label>
                                        <textarea name="actions_effectuees" id="actions_effectuees" rows="3"
                                                  class="form-control" placeholder="Actions de réparation/maintenance">{{ old('actions_effectuees', $maintenance->actions_effectuees) }}</textarea>
                                        @error('actions_effectuees')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>

                                <!-- Colonne droite -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="statut">Statut <span class="text-danger">*</span></label>
                                        <select name="statut" id="statut" class="form-control" required>
                                            <option value="en_attente" {{ $maintenance->statut == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                            <option value="en_cours" {{ $maintenance->statut == 'en_cours' ? 'selected' : '' }}>En cours</option>
                                            <option value="terminee" {{ $maintenance->statut == 'terminee' ? 'selected' : '' }}>Terminée</option>
                                            <option value="annulee" {{ $maintenance->statut == 'annulee' ? 'selected' : '' }}>Annulée</option>
                                        </select>
                                        @error('statut')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="date_debut">Date Début <span class="text-danger">*</span></label>
                                        <input type="date" name="date_debut" id="date_debut"
                                               value="{{ old('date_debut', $maintenance->date_debut ? $maintenance->date_debut->format('Y-m-d') : '') }}"
                                               class="form-control" required>
                                        @error('date_debut')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="date_fin">Date Fin</label>
                                        <input type="date" name="date_fin" id="date_fin"
                                               value="{{ old('date_fin', $maintenance->date_fin ? $maintenance->date_fin->format('Y-m-d') : '') }}"
                                               class="form-control">
                                        @error('date_fin')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="cout_total">Coût Total (FCFA)</label>
                                        <input type="number" name="cout_total" id="cout_total"
                                               value="{{ old('cout_total', $maintenance->cout_total) }}"
                                               class="form-control" min="0" step="0.01" placeholder="0">
                                        @error('cout_total')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="technicien">Technicien</label>
                                        <input type="text" name="technicien" id="technicien"
                                               value="{{ old('technicien', $maintenance->technicien) }}"
                                               class="form-control" placeholder="Nom du technicien">
                                        @error('technicien')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="observation">Observation</label>
                                        <textarea name="observation" id="observation" rows="3"
                                                  class="form-control" placeholder="Observations supplémentaires">{{ old('observation', $maintenance->observation) }}</textarea>
                                        @error('observation')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="piece_jointe">
                                            <i class="fas fa-paperclip"></i> Pièce Jointe (Facultatif)
                                        </label>
                                        @if($maintenance->piece_jointe)
                                            <div class="mb-2">
                                                <span class="badge badge-success">
                                                    <i class="fas fa-file"></i> Fichier actuel: {{ basename($maintenance->piece_jointe) }}
                                                </span>
                                                <a href="{{ asset('storage/' . $maintenance->piece_jointe) }}"
                                                   target="_blank"
                                                   class="btn btn-sm btn-info">
                                                    <i class="fas fa-download"></i> Télécharger
                                                </a>
                                            </div>
                                        @endif
                                        <input type="file" name="piece_jointe" id="piece_jointe" class="form-control"
                                               accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                        <small class="form-text text-muted">
                                            Formats acceptés: PDF, DOC, DOCX, JPG, PNG (Max: 5MB)
                                            @if($maintenance->piece_jointe)
                                                <br><strong>Note:</strong> Choisir un nouveau fichier remplacera l'actuel.
                                            @endif
                                        </small>
                                        @error('piece_jointe')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                            </div>

                            <hr>
                            <div class="text-center">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save"></i> Mettre à jour
                                </button>
                                <a href="{{ route('utilisateur.maintenance-armes.index') }}" class="btn btn-secondary">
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

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    'use strict';

    console.log('Script de maintenance armes (edit) chargé');

    // Attendre que le DOM soit prêt
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initScript);
    } else {
        initScript();
    }

    function initScript() {
        console.log('Initialisation du script edit...');

        // Récupérer les éléments
        const btnManual = document.getElementById('btn_manual');
        const btnSelect = document.getElementById('btn_select');
        const armeSelectContainer = document.getElementById('arme_select_container');
        const manualField = document.getElementById('manual_field');
        const armeIdSelect = document.getElementById('arme_id');
        const numeroSerieInput = document.getElementById('numero_serie_arme');

        console.log('Éléments trouvés:', {
            btnManual: !!btnManual,
            btnSelect: !!btnSelect,
            armeSelectContainer: !!armeSelectContainer,
            manualField: !!manualField
        });

        if (!btnManual || !btnSelect || !armeSelectContainer || !manualField) {
            console.error('Certains éléments sont introuvables');
            return;
        }

        // Gestion du bouton "Saisir manuellement"
        btnManual.addEventListener('click', function(e) {
            e.preventDefault();
            console.log('Clic sur btn_manual');

            armeSelectContainer.style.display = 'none';
            manualField.style.display = 'block';

            if (armeIdSelect) {
                armeIdSelect.value = '';
                // Rafraîchir selectpicker si disponible
                if (window.jQuery && typeof $(armeIdSelect).selectpicker === 'function') {
                    $(armeIdSelect).selectpicker('refresh');
                }
            }

            btnManual.classList.add('d-none');
            btnSelect.classList.remove('d-none');
        });

        // Gestion du bouton "Choisir depuis la liste"
        btnSelect.addEventListener('click', function(e) {
            e.preventDefault();
            console.log('Clic sur btn_select');

            manualField.style.display = 'none';
            armeSelectContainer.style.display = 'block';

            if (numeroSerieInput) {
                numeroSerieInput.value = '';
            }

            btnSelect.classList.add('d-none');
            btnManual.classList.remove('d-none');
        });

        // Initialiser selectpicker si disponible
        if (window.jQuery && typeof $('.selectpicker').selectpicker === 'function') {
            $('.selectpicker').selectpicker();
        }

        // Auto-hide messages
        setTimeout(function() {
            const successMsg = document.getElementById('success-message');
            const errorMsg = document.getElementById('error-message');
            if (successMsg) successMsg.style.display = 'none';
            if (errorMsg) errorMsg.style.display = 'none';
        }, 5000);
    }
})();
</script>

@endsection
