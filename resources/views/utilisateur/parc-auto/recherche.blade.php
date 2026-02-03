@extends('layouts.admin')

@section('content')
<style>
    /* Classe personnalisée pour texte noir */
.text-black-select,
.text-black-select option {
    color: #000 !important;
    background-color: #fcfcfc !important;
}

/* Focus */
.text-black-select:focus {
    color: #000 !important;
}

/* SI Select2 est utilisé */
.select2-container--bootstrap4 .select2-selection__rendered {
    color: #000 !important;
}

.select2-container--bootstrap4 .select2-results__option {
    color: #000 !important;
}

.checkbox-group {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 10px;
}

.checkbox-group.scrollable {
    max-height: 250px;
    overflow-y: auto;
    padding: 10px;
    border: 1px solid #dee2e6;
    border-radius: 5px;
    background-color: #ffffff;
}

.checkbox-item {
    display: flex;
    align-items: center;
    padding: 8px 12px;
    background-color: #f8f9fa;
    border-radius: 5px;
    border: 1px solid #dee2e6;
    transition: all 0.3s;
}

.checkbox-item:hover {
    background-color: #e9ecef;
    border-color: #007bff;
}

.checkbox-item input[type="checkbox"] {
    width: 18px;
    height: 18px;
    margin-right: 8px;
    cursor: pointer;
}

.checkbox-item label {
    margin-bottom: 0;
    cursor: pointer;
    user-select: none;
}

.date-range-group {
    border: 1px solid #dee2e6;
    padding: 15px;
    border-radius: 5px;
    background-color: #f8f9fa;
}

.badge-filter {
    font-size: 0.9rem;
    padding: 6px 12px;
}

/* Amélioration des select multiples */
select[multiple] {
    border: 1px solid #dee2e6;
    border-radius: 5px;
    padding: 5px;
}

select[multiple] option {
    padding: 8px;
    border-radius: 3px;
    margin-bottom: 2px;
}

select[multiple] option:checked {
    background: linear-gradient(#007bff, #007bff);
    color: white;
}

/* Stats summary */
.search-stats {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 15px;
}

.search-stats .stat-item {
    text-align: center;
}

.search-stats .stat-number {
    font-size: 2rem;
    font-weight: bold;
}

.search-stats .stat-label {
    font-size: 0.9rem;
    opacity: 0.9;
}
</style>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-search"></i> Recherche Avancée - Parc Automobile
                    </h5>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                        </div>
                    @endif

                    <form action="{{ route('utilisateur.parc-auto.recherche.search') }}" method="POST">
                        @csrf

                        <!-- Section: Critères de base -->
                        <div class="row">
                            <div class="col-12">
                                <h6 class="text-primary font-weight-bold mb-3">
                                    <i class="fas fa-car"></i> Informations Véhicule
                                </h6>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="numero_chassis">N° Chassis</label>
                                <input type="text" class="form-control" id="numero_chassis" name="numero_chassis"
                                       value="{{ old('numero_chassis', request('numero_chassis')) }}"
                                       placeholder="Rechercher par chassis">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="immatriculation">Immatriculation</label>
                                <input type="text" class="form-control" id="immatriculation" name="immatriculation"
                                       value="{{ old('immatriculation', request('immatriculation')) }}"
                                       placeholder="Rechercher par immatriculation">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="couleur">Couleur</label>
                                <input type="text" class="form-control" id="couleur" name="couleur"
                                       value="{{ old('couleur', request('couleur')) }}"
                                       placeholder="Couleur du véhicule">
                            </div>
                        </div>

                        <!-- État du véhicule - Checkboxes -->
                        <div class="row mt-3">
                            <div class="col-12">
                                <label class="font-weight-bold">
                                    <i class="fas fa-check-circle"></i> État du véhicule (cocher pour filtrer)
                                </label>
                                <div class="checkbox-group">
                                    <div class="checkbox-item">
                                        <input type="checkbox" id="etat_bon" name="etats[]" value="Bon"
                                               {{ is_array(request('etats')) && in_array('Bon', request('etats')) ? 'checked' : '' }}>
                                        <label for="etat_bon">
                                            <span class="badge badge-success badge-filter">Bon</span>
                                        </label>
                                    </div>
                                    <div class="checkbox-item">
                                        <input type="checkbox" id="etat_moyen" name="etats[]" value="Moyen"
                                               {{ is_array(request('etats')) && in_array('Moyen', request('etats')) ? 'checked' : '' }}>
                                        <label for="etat_moyen">
                                            <span class="badge badge-warning badge-filter">Moyen</span>
                                        </label>
                                    </div>
                                    <div class="checkbox-item">
                                        <input type="checkbox" id="etat_mauvais" name="etats[]" value="Mauvais"
                                               {{ is_array(request('etats')) && in_array('Mauvais', request('etats')) ? 'checked' : '' }}>
                                        <label for="etat_mauvais">
                                            <span class="badge badge-danger badge-filter">Mauvais</span>
                                        </label>
                                    </div>
                                    <div class="checkbox-item">
                                        <input type="checkbox" id="etat_panne" name="etats[]" value="En panne"
                                               {{ is_array(request('etats')) && in_array('En panne', request('etats')) ? 'checked' : '' }}>
                                        <label for="etat_panne">
                                            <span class="badge badge-dark badge-filter">En panne</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Type, Marque, Modèle - Checkboxes multiples -->
                        <div class="row mt-4">
                            <div class="col-md-4">
                                <label class="font-weight-bold">
                                    <i class="fas fa-list"></i> Types de véhicules
                                </label>
                                <div class="checkbox-group scrollable flex-column align-items-start">
                                    @foreach($types as $type)
                                    <div class="checkbox-item w-100">
                                        <input type="checkbox" id="type_{{ $type->id }}" name="types[]" value="{{ $type->id }}"
                                               {{ is_array(request('types')) && in_array($type->id, request('types')) ? 'checked' : '' }}>
                                        <label for="type_{{ $type->id }}">{{ $type->nomT }}</label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="font-weight-bold">
                                    <i class="fas fa-tag"></i> Marques
                                </label>
                                <div class="checkbox-group scrollable flex-column align-items-start">
                                    @foreach($marques as $marque)
                                    <div class="checkbox-item w-100">
                                        <input type="checkbox" id="marque_{{ $marque->id }}" name="marques[]" value="{{ $marque->id }}"
                                               {{ is_array(request('marques')) && in_array($marque->id, request('marques')) ? 'checked' : '' }}>
                                        <label for="marque_{{ $marque->id }}">{{ $marque->nomM }}</label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="font-weight-bold">
                                    <i class="fas fa-cog"></i> Modèles
                                </label>
                                <div class="checkbox-group scrollable flex-column align-items-start">
                                    @foreach($modeles as $modele)
                                    <div class="checkbox-item w-100">
                                        <input type="checkbox" id="modele_{{ $modele->id }}" name="modeles[]" value="{{ $modele->id }}"
                                               {{ is_array(request('modeles')) && in_array($modele->id, request('modeles')) ? 'checked' : '' }}>
                                        <label for="modele_{{ $modele->id }}">{{ $modele->nomMod }}</label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Intervalle de dates - Date de fabrication -->
                        <div class="row">
                            <div class="col-12">
                                <h6 class="text-primary font-weight-bold mb-3">
                                    <i class="fas fa-calendar-alt"></i> Intervalles de Dates
                                </h6>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="date-range-group">
                                    <label class="font-weight-bold mb-2">
                                        <i class="fas fa-industry"></i> Date de Fabrication
                                    </label>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="date_manufacture_debut">De</label>
                                            <input type="date" class="form-control" id="date_manufacture_debut" name="date_manufacture_debut"
                                                   value="{{ old('date_manufacture_debut', request('date_manufacture_debut')) }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="date_manufacture_fin">À</label>
                                            <input type="date" class="form-control" id="date_manufacture_fin" name="date_manufacture_fin"
                                                   value="{{ old('date_manufacture_fin', request('date_manufacture_fin')) }}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="date-range-group">
                                    <label class="font-weight-bold mb-2">
                                        <i class="fas fa-calendar-check"></i> Date d'Affectation
                                    </label>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="affectation_date_debut">De</label>
                                            <input type="date" class="form-control" id="affectation_date_debut" name="affectation_date_debut"
                                                   value="{{ old('affectation_date_debut', request('affectation_date_debut')) }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="affectation_date_fin">À</label>
                                            <input type="date" class="form-control" id="affectation_date_fin" name="affectation_date_fin"
                                                   value="{{ old('affectation_date_fin', request('affectation_date_fin')) }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6 mb-3">
                                <div class="date-range-group">
                                    <label class="font-weight-bold mb-2">
                                        <i class="fas fa-tools"></i> Date de Maintenance
                                    </label>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="maintenance_date_debut">De</label>
                                            <input type="date" class="form-control" id="maintenance_date_debut" name="maintenance_date_debut"
                                                   value="{{ old('maintenance_date_debut', request('maintenance_date_debut')) }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="maintenance_date_fin">À</label>
                                            <input type="date" class="form-control" id="maintenance_date_fin" name="maintenance_date_fin"
                                                   value="{{ old('maintenance_date_fin', request('maintenance_date_fin')) }}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="date-range-group">
                                    <label class="font-weight-bold mb-2">
                                        <i class="fas fa-box"></i> Date de Création
                                    </label>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="created_date_debut">De</label>
                                            <input type="date" class="form-control" id="created_date_debut" name="created_date_debut"
                                                   value="{{ old('created_date_debut', request('created_date_debut')) }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="created_date_fin">À</label>
                                            <input type="date" class="form-control" id="created_date_fin" name="created_date_fin"
                                                   value="{{ old('created_date_fin', request('created_date_fin')) }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Affectation & Conducteur -->
                        <div class="row">
                            <div class="col-12">
                                <h6 class="text-primary font-weight-bold mb-3">
                                    <i class="fas fa-user-tie"></i> Affectation & Conducteur
                                </h6>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="font-weight-bold">
                                    <i class="fas fa-clipboard-check"></i> Statut d'Affectation
                                </label>
                                <div class="checkbox-group">
                                    <div class="checkbox-item">
                                        <input type="checkbox" id="affectation_affecte" name="statut_affectations[]" value="affecte"
                                               {{ is_array(request('statut_affectations')) && in_array('affecte', request('statut_affectations')) ? 'checked' : '' }}>
                                        <label for="affectation_affecte">
                                            <span class="badge badge-primary badge-filter">Véhicules Affectés</span>
                                        </label>
                                    </div>
                                    <div class="checkbox-item">
                                        <input type="checkbox" id="affectation_non_affecte" name="statut_affectations[]" value="non_affecte"
                                               {{ is_array(request('statut_affectations')) && in_array('non_affecte', request('statut_affectations')) ? 'checked' : '' }}>
                                        <label for="affectation_non_affecte">
                                            <span class="badge badge-secondary badge-filter">Véhicules Non Affectés</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">
                                    <i class="fas fa-users"></i> Conducteurs (Sélectionner plusieurs)
                                </label>
                                <select class="form-control" id="conducteur_ids" name="conducteur_ids[]" multiple size="6">
                                    @foreach($conducteurs as $conducteur)
                                        <option value="{{ $conducteur->id }}"
                                                {{ is_array(request('conducteur_ids')) && in_array($conducteur->id, request('conducteur_ids')) ? 'selected' : '' }}>
                                            {{ $conducteur->nom_conduc }} {{ $conducteur->prenom_conduc }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Maintenez Ctrl pour sélectionner plusieurs conducteurs</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">
                                    <i class="fas fa-building"></i> Services (Sélectionner plusieurs)
                                </label>
                                <select class="form-control" id="service_ids" name="service_ids[]" multiple size="6">
                                    @foreach($services as $service)
                                        <option value="{{ $service->id }}"
                                                {{ is_array(request('service_ids')) && in_array($service->id, request('service_ids')) ? 'selected' : '' }}>
                                            {{ $service->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Maintenez Ctrl pour sélectionner plusieurs services</small>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Maintenance -->
                        <div class="row">
                            <div class="col-12">
                                <h6 class="text-primary font-weight-bold mb-3">
                                    <i class="fas fa-tools"></i> Maintenance
                                </h6>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="font-weight-bold">
                                    <i class="fas fa-wrench"></i> Statut de Maintenance
                                </label>
                                <div class="checkbox-group">
                                    <div class="checkbox-item">
                                        <input type="checkbox" id="maint_en_attente" name="statut_maintenances[]" value="en_attente"
                                               {{ is_array(request('statut_maintenances')) && in_array('en_attente', request('statut_maintenances')) ? 'checked' : '' }}>
                                        <label for="maint_en_attente">
                                            <span class="badge badge-warning badge-filter">En attente</span>
                                        </label>
                                    </div>
                                    <div class="checkbox-item">
                                        <input type="checkbox" id="maint_en_cours" name="statut_maintenances[]" value="en_cours"
                                               {{ is_array(request('statut_maintenances')) && in_array('en_cours', request('statut_maintenances')) ? 'checked' : '' }}>
                                        <label for="maint_en_cours">
                                            <span class="badge badge-info badge-filter">En cours</span>
                                        </label>
                                    </div>
                                    <div class="checkbox-item">
                                        <input type="checkbox" id="maint_termine" name="statut_maintenances[]" value="termine"
                                               {{ is_array(request('statut_maintenances')) && in_array('termine', request('statut_maintenances')) ? 'checked' : '' }}>
                                        <label for="maint_termine">
                                            <span class="badge badge-success badge-filter">Terminé</span>
                                        </label>
                                    </div>
                                    <div class="checkbox-item">
                                        <input type="checkbox" id="maint_aucune" name="statut_maintenances[]" value="aucune"
                                               {{ is_array(request('statut_maintenances')) && in_array('aucune', request('statut_maintenances')) ? 'checked' : '' }}>
                                        <label for="maint_aucune">
                                            <span class="badge badge-secondary badge-filter">Aucune maintenance</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="type_panne">Type de Panne</label>
                                <input type="text" class="form-control" id="type_panne" name="type_panne"
                                       value="{{ old('type_panne', request('type_panne')) }}"
                                       placeholder="Rechercher par type de panne">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="provenance">Provenance</label>
                                <input type="text" class="form-control" id="provenance" name="provenance"
                                       value="{{ old('provenance', request('provenance')) }}"
                                       placeholder="Provenance du véhicule">
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="row">
                            <div class="col-12">
                                <h6 class="text-primary font-weight-bold mb-3">
                                    <i class="fas fa-sort"></i> Tri & Options
                                </h6>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="sort_by">Trier par</label>
                                <select class="form-control" id="sort_by" name="sort_by">
                                    <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Date de création</option>
                                    <option value="numero_chassis" {{ request('sort_by') == 'numero_chassis' ? 'selected' : '' }}>N° Chassis</option>
                                    <option value="immatriculation" {{ request('sort_by') == 'immatriculation' ? 'selected' : '' }}>Immatriculation</option>
                                    <option value="date_manufacture" {{ request('sort_by') == 'date_manufacture' ? 'selected' : '' }}>Date de fabrication</option>
                                    <option value="etat" {{ request('sort_by') == 'etat' ? 'selected' : '' }}>État</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="sort_order">Ordre</label>
                                <select class="form-control" id="sort_order" name="sort_order">
                                    <option value="asc" {{ request('sort_order') == 'asc' ? 'selected' : '' }}>Croissant</option>
                                    <option value="desc" {{ request('sort_order') == 'desc' ? 'selected' : '' }}>Décroissant</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-search"></i> Lancer la Recherche
                                </button>
                                <a href="{{ route('utilisateur.parc-auto.recherche') }}" class="btn btn-secondary btn-lg">
                                    <i class="fas fa-redo"></i> Réinitialiser
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            @if(isset($vehicules) && $vehicules->count() > 0)

            <!-- Résumé des critères de recherche actifs -->
            @if(request()->hasAny(['numero_chassis', 'immatriculation', 'etats', 'types', 'marques', 'modeles', 'statut_affectations', 'conducteur_ids', 'service_ids', 'statut_maintenances', 'date_manufacture_debut', 'date_manufacture_fin', 'affectation_date_debut', 'affectation_date_fin', 'maintenance_date_debut', 'maintenance_date_fin']))
            <div class="card mt-4">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-filter"></i> Critères de recherche actifs
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2">
                        @if(request('numero_chassis'))
                            <span class="badge badge-primary badge-lg">Chassis: {{ request('numero_chassis') }}</span>
                        @endif
                        @if(request('immatriculation'))
                            <span class="badge badge-primary badge-lg">Immatriculation: {{ request('immatriculation') }}</span>
                        @endif
                        @if(is_array(request('etats')) && count(request('etats')) > 0)
                            <span class="badge badge-success badge-lg">États: {{ implode(', ', request('etats')) }}</span>
                        @endif
                        @if(is_array(request('types')) && count(request('types')) > 0)
                            <span class="badge badge-info badge-lg">Types sélectionnés: {{ count(request('types')) }}</span>
                        @endif
                        @if(is_array(request('marques')) && count(request('marques')) > 0)
                            <span class="badge badge-info badge-lg">Marques sélectionnées: {{ count(request('marques')) }}</span>
                        @endif
                        @if(is_array(request('modeles')) && count(request('modeles')) > 0)
                            <span class="badge badge-info badge-lg">Modèles sélectionnés: {{ count(request('modeles')) }}</span>
                        @endif
                        @if(request('date_manufacture_debut') || request('date_manufacture_fin'))
                            <span class="badge badge-warning badge-lg">
                                Fabrication: {{ request('date_manufacture_debut') ?? '...' }} → {{ request('date_manufacture_fin') ?? '...' }}
                            </span>
                        @endif
                        @if(request('affectation_date_debut') || request('affectation_date_fin'))
                            <span class="badge badge-warning badge-lg">
                                Affectation: {{ request('affectation_date_debut') ?? '...' }} → {{ request('affectation_date_fin') ?? '...' }}
                            </span>
                        @endif
                        @if(is_array(request('statut_affectations')) && count(request('statut_affectations')) > 0)
                            <span class="badge badge-secondary badge-lg">Statut: {{ implode(', ', request('statut_affectations')) }}</span>
                        @endif
                        @if(is_array(request('conducteur_ids')) && count(request('conducteur_ids')) > 0)
                            <span class="badge badge-dark badge-lg">Conducteurs sélectionnés: {{ count(request('conducteur_ids')) }}</span>
                        @endif
                        @if(is_array(request('statut_maintenances')) && count(request('statut_maintenances')) > 0)
                            <span class="badge badge-danger badge-lg">Maintenance: {{ implode(', ', request('statut_maintenances')) }}</span>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <div class="card mt-4">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-list"></i> Résultats de la recherche ({{ $vehicules->total() }} véhicule(s))
                    </h5>
                    <div>
                        <form action="{{ route('utilisateur.parc-auto.export') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" name="export_format" value="pdf" class="btn btn-sm btn-danger">
                                <i class="fas fa-file-pdf"></i> PDF
                            </button>
                            <button type="submit" name="export_format" value="excel" class="btn btn-sm btn-success">
                                <i class="fas fa-file-excel"></i> Excel
                            </button>
                            <button type="submit" name="export_format" value="txt" class="btn btn-sm btn-secondary">
                                <i class="fas fa-file-alt"></i> TXT
                            </button>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead class="thead-dark">
                                <tr>
                                    <th>#</th>
                                    <th>N° Chassis</th>
                                    <th>Immatriculation</th>
                                    <th>Type</th>
                                    <th>Marque</th>
                                    <th>Modèle</th>
                                    <th>Couleur</th>
                                    <th>État</th>
                                    <th>Affectation</th>
                                    <th>Conducteur</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($vehicules as $vehicule)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $vehicule->numero_chassis }}</td>
                                    <td><strong>{{ $vehicule->immatriculation }}</strong></td>
                                    <td>{{ $vehicule->types->libelle ?? '-' }}</td>
                                    <td>{{ $vehicule->marques->libelle ?? '-' }}</td>
                                    <td>{{ $vehicule->modeles->libelle ?? '-' }}</td>
                                    <td>{{ $vehicule->couleur }}</td>
                                    <td>
                                        @if($vehicule->etat == 'Bon')
                                            <span class="badge badge-success">{{ $vehicule->etat }}</span>
                                        @elseif($vehicule->etat == 'Moyen')
                                            <span class="badge badge-warning">{{ $vehicule->etat }}</span>
                                        @else
                                            <span class="badge badge-danger">{{ $vehicule->etat }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($vehicule->affectationActive->count() > 0)
                                            <span class="badge badge-primary">Affecté</span>
                                        @else
                                            <span class="badge badge-secondary">Non affecté</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $affectation = $vehicule->affectationActive->first();
                                        @endphp
                                        @if($affectation && $affectation->conducteur)
                                            {{ $affectation->conducteur->nom }} {{ $affectation->conducteur->prenom }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('utilisateur.vehicules.show', $vehicule->id) }}"
                                           class="btn btn-sm btn-info" title="Voir détails">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $vehicules->links() }}
                    </div>
                </div>
            </div>
            @elseif(isset($vehicules))
            <div class="card mt-4">
                <div class="card-body text-center">
                    <i class="fas fa-search fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Aucun véhicule trouvé avec ces critères de recherche.</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialiser les select avec Select2 si disponible
        if ($.fn.select2) {
            $('select').select2({
                theme: 'bootstrap4',
                width: '100%'
            });
        }
    });
</script>
@endpush
