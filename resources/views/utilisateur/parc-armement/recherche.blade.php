@extends('layouts.admin')

@section('title', 'Recherche Avancée - Parc Armement')

@section('content')
<div class="pcoded-inner-content">
    <div class="main-body">
        <div class="page-wrapper">
            <div class="page-body">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-header">
                                <h5><i class="fas fa-search mr-2"></i> Recherche Avancée - Parc Armement</h5>
                                <span class="text-muted">Recherchez dans tout le parc armement : armes, munitions, chargeurs, accessoires, matériel spécifique, affectations, états de besoins et bons</span>
                            </div>
                            <div class="card-block">
                                <!-- Sélection du type d'entité -->
                                <div class="row mb-4">
                                    <div class="col-md-12">
                                        <div class="alert alert-info">
                                            <h6 class="mb-3"><strong>Type de recherche :</strong></h6>
                                            <div class="row">
                                                <div class="col-md-3 mb-2">
                                                    <div class="custom-control custom-radio">
                                                        <input type="radio" id="type_armes" name="type_entite_radio" value="armes"
                                                               class="custom-control-input" {{ (!isset($typeEntite) || $typeEntite == 'armes') ? 'checked' : '' }}>
                                                        <label class="custom-control-label" for="type_armes"><i class="fas fa-gun mr-1"></i> Armes</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 mb-2">
                                                    <div class="custom-control custom-radio">
                                                        <input type="radio" id="type_munitions" name="type_entite_radio" value="munitions"
                                                               class="custom-control-input" {{ (isset($typeEntite) && $typeEntite == 'munitions') ? 'checked' : '' }}>
                                                        <label class="custom-control-label" for="type_munitions"><i class="fas fa-bullseye mr-1"></i> Munitions</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 mb-2">
                                                    <div class="custom-control custom-radio">
                                                        <input type="radio" id="type_chargeurs" name="type_entite_radio" value="chargeurs"
                                                               class="custom-control-input" {{ (isset($typeEntite) && $typeEntite == 'chargeurs') ? 'checked' : '' }}>
                                                        <label class="custom-control-label" for="type_chargeurs"><i class="fas fa-battery-three-quarters mr-1"></i> Chargeurs</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 mb-2">
                                                    <div class="custom-control custom-radio">
                                                        <input type="radio" id="type_accessoires" name="type_entite_radio" value="accessoires"
                                                               class="custom-control-input" {{ (isset($typeEntite) && $typeEntite == 'accessoires') ? 'checked' : '' }}>
                                                        <label class="custom-control-label" for="type_accessoires"><i class="fas fa-puzzle-piece mr-1"></i> Accessoires</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 mb-2">
                                                    <div class="custom-control custom-radio">
                                                        <input type="radio" id="type_materiel" name="type_entite_radio" value="materiel_specifique"
                                                               class="custom-control-input" {{ (isset($typeEntite) && $typeEntite == 'materiel_specifique') ? 'checked' : '' }}>
                                                        <label class="custom-control-label" for="type_materiel"><i class="fas fa-binoculars mr-1"></i> Matériel Spécifique</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 mb-2">
                                                    <div class="custom-control custom-radio">
                                                        <input type="radio" id="type_affectations" name="type_entite_radio" value="affectations"
                                                               class="custom-control-input" {{ (isset($typeEntite) && $typeEntite == 'affectations') ? 'checked' : '' }}>
                                                        <label class="custom-control-label" for="type_affectations"><i class="fas fa-user-check mr-1"></i> Affectations</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 mb-2">
                                                    <div class="custom-control custom-radio">
                                                        <input type="radio" id="type_besoins" name="type_entite_radio" value="etat_besoins"
                                                               class="custom-control-input" {{ (isset($typeEntite) && $typeEntite == 'etat_besoins') ? 'checked' : '' }}>
                                                        <label class="custom-control-label" for="type_besoins"><i class="fas fa-clipboard-list mr-1"></i> États de Besoins</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 mb-2">
                                                    <div class="custom-control custom-radio">
                                                        <input type="radio" id="type_bons" name="type_entite_radio" value="bons"
                                                               class="custom-control-input" {{ (isset($typeEntite) && $typeEntite == 'bons') ? 'checked' : '' }}>
                                                        <label class="custom-control-label" for="type_bons"><i class="fas fa-file-alt mr-1"></i> Bons</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Formulaire de recherche -->
                                <form method="POST" action="{{ route('utilisateur.parc-armement.recherche.search') }}" id="searchForm">
                                    @csrf
                                    <input type="hidden" name="type_entite" id="type_entite" value="{{ $typeEntite ?? 'armes' }}">

                                    <!-- Critères de recherche pour Armes -->
                                    <div id="filtres_armes" class="filtres-section" style="display: {{ (!isset($typeEntite) || $typeEntite == 'armes') ? 'block' : 'none' }}">
                                        <h6 class="mb-3"><strong>Critères de recherche - Armes</strong></h6>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>N° de Série</label>
                                                    <input type="text" name="numero_serie" class="form-control" placeholder="Rechercher par numéro de série">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Couleur</label>
                                                    <input type="text" name="couleur" class="form-control" placeholder="Rechercher par couleur">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Provenance</label>
                                                    <input type="text" name="provenance" class="form-control" placeholder="Rechercher par provenance">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><strong>États</strong></label>
                                                    <div style="max-height: 150px; overflow-y: auto; border: 1px solid #ddd; padding: 10px; border-radius: 4px;">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="etat_bon_arme" name="etats[]" value="Bon">
                                                            <label class="custom-control-label" for="etat_bon_arme">Bon</label>
                                                        </div>
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="etat_moyen_arme" name="etats[]" value="Moyen">
                                                            <label class="custom-control-label" for="etat_moyen_arme">Moyen</label>
                                                        </div>
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="etat_mauvais_arme" name="etats[]" value="Mauvais">
                                                            <label class="custom-control-label" for="etat_mauvais_arme">Mauvais</label>
                                                        </div>
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="etat_hs_arme" name="etats[]" value="Hors Service">
                                                            <label class="custom-control-label" for="etat_hs_arme">Hors Service</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><strong>Catégories</strong></label>
                                                    <div style="max-height: 150px; overflow-y: auto; border: 1px solid #ddd; padding: 10px; border-radius: 4px;">
                                                        @foreach($categories as $categorie)
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="cat_{{ $categorie->id }}" name="categories[]" value="{{ $categorie->id }}">
                                                            <label class="custom-control-label" for="cat_{{ $categorie->id }}">{{ $categorie->nomCategorie }}</label>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><strong>Types</strong></label>
                                                    <div style="max-height: 150px; overflow-y: auto; border: 1px solid #ddd; padding: 10px; border-radius: 4px;">
                                                        @foreach($typearmes as $type)
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="type_{{ $type->id }}" name="types[]" value="{{ $type->id }}">
                                                            <label class="custom-control-label" for="type_{{ $type->id }}">{{ $type->nomTypearme }}</label>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><strong>Marques</strong></label>
                                                    <div style="max-height: 150px; overflow-y: auto; border: 1px solid #ddd; padding: 10px; border-radius: 4px;">
                                                        @foreach($marquearmes as $marque)
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="marque_{{ $marque->id }}" name="marques[]" value="{{ $marque->id }}">
                                                            <label class="custom-control-label" for="marque_{{ $marque->id }}">{{ $marque->nomMarquearme }}</label>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><strong>Calibres</strong></label>
                                                    <div style="max-height: 150px; overflow-y: auto; border: 1px solid #ddd; padding: 10px; border-radius: 4px;">
                                                        @foreach($calibres as $calibre)
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="calibre_{{ $calibre->id }}" name="calibres[]" value="{{ $calibre->id }}">
                                                            <label class="custom-control-label" for="calibre_{{ $calibre->id }}">{{ $calibre->nomCalibrearme }}</label>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label><strong>Services</strong></label>
                                                    <select name="service_ids[]" class="form-control select2-multi" multiple>
                                                        @foreach($services as $service)
                                                            <option value="{{ $service->id }}">{{ $service->nom }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Date Création (Début)</label>
                                                    <input type="date" name="date_creation_debut" class="form-control">
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Date Création (Fin)</label>
                                                    <input type="date" name="date_creation_fin" class="form-control">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Date Enregistrement (Début)</label>
                                                    <input type="date" name="created_date_debut" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Date Enregistrement (Fin)</label>
                                                    <input type="date" name="created_date_fin" class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Critères pour Munitions -->
                                    <div id="filtres_munitions" class="filtres-section" style="display: {{ (isset($typeEntite) && $typeEntite == 'munitions') ? 'block' : 'none' }}">
                                        <h6 class="mb-3"><strong>Critères de recherche - Munitions</strong></h6>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Catégorie Munition</label>
                                                    <input type="text" name="cat_munition" class="form-control" placeholder="Ex: Balle, Obus...">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Lot de Fabrication</label>
                                                    <input type="text" name="lot_fabrication" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label><strong>Services</strong></label>
                                                    <select name="service_ids[]" class="form-control select2-multi" multiple>
                                                        @foreach($services as $service)
                                                            <option value="{{ $service->id }}">{{ $service->nom }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label><strong>Calibres</strong></label>
                                                    <div style="max-height: 150px; overflow-y: auto; border: 1px solid #ddd; padding: 10px; border-radius: 4px;">
                                                        @foreach($calibres as $calibre)
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="calibre_mun_{{ $calibre->id }}" name="calibres[]" value="{{ $calibre->id }}">
                                                            <label class="custom-control-label" for="calibre_mun_{{ $calibre->id }}">{{ $calibre->nomCalibrearme }}</label>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label><strong>Marques</strong></label>
                                                    <div style="max-height: 150px; overflow-y: auto; border: 1px solid #ddd; padding: 10px; border-radius: 4px;">
                                                        @foreach($marquearmes as $marque)
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="marque_mun_{{ $marque->id }}" name="marques[]" value="{{ $marque->id }}">
                                                            <label class="custom-control-label" for="marque_mun_{{ $marque->id }}">{{ $marque->nomMarquearme }}</label>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Date Péremption (Début)</label>
                                                    <input type="date" name="date_peremption_debut" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Date Péremption (Fin)</label>
                                                    <input type="date" name="date_peremption_fin" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Date Enregistrement (Début)</label>
                                                    <input type="date" name="created_date_debut" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Date Enregistrement (Fin)</label>
                                                    <input type="date" name="created_date_fin" class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Critères pour Chargeurs -->
                                    <div id="filtres_chargeurs" class="filtres-section" style="display: {{ (isset($typeEntite) && $typeEntite == 'chargeurs') ? 'block' : 'none' }}">
                                        <h6 class="mb-3"><strong>Critères de recherche - Chargeurs</strong></h6>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Matériau</label>
                                                    <input type="text" name="materiau" class="form-control" placeholder="Ex: Métal, Polymère...">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Capacité</label>
                                                    <input type="number" name="capacite" class="form-control" placeholder="Ex: 30">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label><strong>Services</strong></label>
                                                    <select name="service_ids[]" class="form-control select2-multi" multiple>
                                                        @foreach($services as $service)
                                                            <option value="{{ $service->id }}">{{ $service->nom }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label><strong>États</strong></label>
                                                    <div style="max-height: 150px; overflow-y: auto; border: 1px solid #ddd; padding: 10px; border-radius: 4px;">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="etat_bon_charg" name="etats[]" value="Bon">
                                                            <label class="custom-control-label" for="etat_bon_charg">Bon</label>
                                                        </div>
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="etat_moyen_charg" name="etats[]" value="Moyen">
                                                            <label class="custom-control-label" for="etat_moyen_charg">Moyen</label>
                                                        </div>
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="etat_mauvais_charg" name="etats[]" value="Mauvais">
                                                            <label class="custom-control-label" for="etat_mauvais_charg">Mauvais</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <div class="form-group">
                                                    <label><strong>Calibres</strong></label>
                                                    <div style="max-height: 150px; overflow-y: auto; border: 1px solid #ddd; padding: 10px; border-radius: 4px;">
                                                        @foreach($calibres as $calibre)
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="calibre_charg_{{ $calibre->id }}" name="calibres[]" value="{{ $calibre->id }}">
                                                            <label class="custom-control-label" for="calibre_charg_{{ $calibre->id }}">{{ $calibre->nomCalibrearme }}</label>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Date Acquisition (Début)</label>
                                                    <input type="date" name="date_aqui_debut" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Date Acquisition (Fin)</label>
                                                    <input type="date" name="date_aqui_fin" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Date Enregistrement (Début)</label>
                                                    <input type="date" name="created_date_debut" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Date Enregistrement (Fin)</label>
                                                    <input type="date" name="created_date_fin" class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Critères pour Accessoires -->
                                    <div id="filtres_accessoires" class="filtres-section" style="display: {{ (isset($typeEntite) && $typeEntite == 'accessoires') ? 'block' : 'none' }}">
                                        <h6 class="mb-3"><strong>Critères de recherche - Accessoires</strong></h6>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Nom</label>
                                                    <input type="text" name="nom_access" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Type</label>
                                                    <input type="text" name="type_access" class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Date Enregistrement (Début)</label>
                                                    <input type="date" name="created_date_debut" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Date Enregistrement (Fin)</label>
                                                    <input type="date" name="created_date_fin" class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Critères pour Matériel Spécifique -->
                                    <div id="filtres_materiel" class="filtres-section" style="display: {{ (isset($typeEntite) && $typeEntite == 'materiel_specifique') ? 'block' : 'none' }}">
                                        <h6 class="mb-3"><strong>Critères de recherche - Matériel Spécifique</strong></h6>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>N° de Série</label>
                                                    <input type="text" name="num_serie" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Nom Matériel</label>
                                                    <input type="text" name="nomMat" class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Date Enregistrement (Début)</label>
                                                    <input type="date" name="created_date_debut" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Date Enregistrement (Fin)</label>
                                                    <input type="date" name="created_date_fin" class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Critères pour Affectations -->
                                    <div id="filtres_affectations" class="filtres-section" style="display: {{ (isset($typeEntite) && $typeEntite == 'affectations') ? 'block' : 'none' }}">
                                        <h6 class="mb-3"><strong>Critères de recherche - Affectations</strong></h6>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Ordre</label>
                                                    <input type="text" name="ordre" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Nom & Prénom</label>
                                                    <input type="text" name="nom_prenomaffect" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>INCO</label>
                                                    <input type="text" name="inco_affect" class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label><strong>Grades</strong></label>
                                                    <select name="grades[]" class="form-control select2-multi" multiple>
                                                        @foreach($grades as $grade)
                                                            <option value="{{ $grade->id }}">{{ $grade->nom }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Date Affectation (Début)</label>
                                                    <input type="date" name="date_affect_debut" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Date Affectation (Fin)</label>
                                                    <input type="date" name="date_affect_fin" class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Date Enregistrement (Début)</label>
                                                    <input type="date" name="created_date_debut" class="form-control">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label>Date Enregistrement (Fin)</label>
                                                <input type="date" name="created_date_fin" class="form-control">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Critères pour États de Besoins -->
                                    <div id="filtres_besoins" class="filtres-section" style="display: {{ (isset($typeEntite) && $typeEntite == 'etat_besoins') ? 'block' : 'none' }}">
                                        <h6 class="mb-3"><strong>Critères de recherche - États de Besoins</strong></h6>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Désignation</label>
                                                    <input type="text" name="designationarme" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>N° Groupe</label>
                                                    <input type="text" name="numero_groupearme" class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label><strong>États</strong></label>
                                                    <div style="max-height: 150px; overflow-y: auto; border: 1px solid #ddd; padding: 10px; border-radius: 4px;">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="etat_bon_besoin" name="etats[]" value="Bon">
                                                            <label class="custom-control-label" for="etat_bon_besoin">Bon</label>
                                                        </div>
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="etat_moyen_besoin" name="etats[]" value="Moyen">
                                                            <label class="custom-control-label" for="etat_moyen_besoin">Moyen</label>
                                                        </div>
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="etat_mauvais_besoin" name="etats[]" value="Mauvais">
                                                            <label class="custom-control-label" for="etat_mauvais_besoin">Mauvais</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Vu CDU</label>
                                                    <select name="vu_cdu" class="form-control">
                                                        <option value="">Tous</option>
                                                        <option value="1">Oui</option>
                                                        <option value="0">Non</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Paiement Validé</label>
                                                    <select name="paiement_valide" class="form-control">
                                                        <option value="">Tous</option>
                                                        <option value="1">Oui</option>
                                                        <option value="0">Non</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Date Paiement (Début)</label>
                                                    <input type="date" name="date_paiement_debut" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Date Paiement (Fin)</label>
                                                    <input type="date" name="date_paiement_fin" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Date Enregistrement (Début)</label>
                                                    <input type="date" name="created_date_debut" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Date Enregistrement (Fin)</label>
                                                    <input type="date" name="created_date_fin" class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Critères pour Bons -->
                                    <div id="filtres_bons" class="filtres-section" style="display: {{ (isset($typeEntite) && $typeEntite == 'bons') ? 'block' : 'none' }}">
                                        <h6 class="mb-3"><strong>Critères de recherche - Bons</strong></h6>
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Ordre</label>
                                                    <input type="text" name="ordre" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Nom</label>
                                                    <input type="text" name="nom" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Prénom</label>
                                                    <input type="text" name="prenom" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>INCO</label>
                                                    <input type="text" name="inco" class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label><strong>Services</strong></label>
                                                    <select name="service_ids[]" class="form-control select2-multi" multiple>
                                                        @foreach($services as $service)
                                                            <option value="{{ $service->id }}">{{ $service->nom }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label><strong>Grades</strong></label>
                                                    <select name="grades[]" class="form-control select2-multi" multiple>
                                                        @foreach($grades as $grade)
                                                            <option value="{{ $grade->id }}">{{ $grade->nom }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Date Bon (Début)</label>
                                                    <input type="date" name="date_bon_debut" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Date Bon (Fin)</label>
                                                    <input type="date" name="date_bon_fin" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Date Enregistrement (Début)</label>
                                                    <input type="date" name="created_date_debut" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Date Enregistrement (Fin)</label>
                                                    <input type="date" name="created_date_fin" class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Boutons d'action -->
                                    <div class="row mt-4">
                                        <div class="col-md-12 text-center">
                                            <button type="submit" class="btn btn-primary btn-lg">
                                                <i class="fas fa-search mr-2"></i> Rechercher
                                            </button>
                                            <button type="reset" class="btn btn-secondary btn-lg ml-2">
                                                <i class="fas fa-redo mr-2"></i> Réinitialiser
                                            </button>
                                        </div>
                                    </div>
                                </form>

                                <!-- Affichage des résultats -->
                                @if(isset($resultats) && $resultats->count() > 0)
                                <hr class="my-4">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h6><strong>Résultats de recherche : {{ $resultats->count() }} élément(s) trouvé(s)</strong></h6>

                                            <!-- Boutons d'export -->
                                            <div>
                                                <form method="POST" action="{{ route('utilisateur.parc-armement.export') }}" class="d-inline">
                                                    @csrf
                                                    <button type="submit" name="export_format" value="excel" class="btn btn-success btn-sm">
                                                        <i class="fas fa-file-excel mr-1"></i> Excel
                                                    </button>
                                                    <button type="submit" name="export_format" value="pdf" class="btn btn-danger btn-sm ml-1">
                                                        <i class="fas fa-file-pdf mr-1"></i> PDF
                                                    </button>
                                                    <button type="submit" name="export_format" value="txt" class="btn btn-info btn-sm ml-1">
                                                        <i class="fas fa-file-alt mr-1"></i> TXT
                                                    </button>
                                                </form>
                                            </div>
                                        </div>

                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered">
                                                <thead class="thead-dark">
                                                    <tr>
                                                        @if($typeEntite == 'armes')
                                                            <th>N° Série</th>
                                                            <th>Catégorie</th>
                                                            <th>Type</th>
                                                            <th>Marque</th>
                                                            <th>Calibre</th>
                                                            <th>État</th>
                                                            <th>Service</th>
                                                        @elseif($typeEntite == 'munitions')
                                                            <th>Catégorie</th>
                                                            <th>Lot Fabrication</th>
                                                            <th>Calibre</th>
                                                            <th>Marque</th>
                                                            <th>Quantité</th>
                                                            <th>Date Péremption</th>
                                                            <th>Service</th>
                                                        @elseif($typeEntite == 'chargeurs')
                                                            <th>Matériau</th>
                                                            <th>Capacité</th>
                                                            <th>État</th>
                                                            <th>Calibre</th>
                                                            <th>Quantité</th>
                                                            <th>Service</th>
                                                        @elseif($typeEntite == 'accessoires')
                                                            <th>Nom</th>
                                                            <th>Type</th>
                                                            <th>Quantité</th>
                                                            <th>Observation</th>
                                                        @elseif($typeEntite == 'materiel_specifique')
                                                            <th>N° Série</th>
                                                            <th>Nom Matériel</th>
                                                            <th>Date Création</th>
                                                        @elseif($typeEntite == 'affectations')
                                                            <th>Ordre</th>
                                                            <th>Nom & Prénom</th>
                                                            <th>INCO</th>
                                                            <th>Grade</th>
                                                            <th>Date Affectation</th>
                                                        @elseif($typeEntite == 'etat_besoins')
                                                            <th>Désignation</th>
                                                            <th>Quantité</th>
                                                            <th>État</th>
                                                            <th>Prix Unitaire</th>
                                                            <th>Prix Total</th>
                                                            <th>N° Groupe</th>
                                                        @elseif($typeEntite == 'bons')
                                                            <th>Ordre</th>
                                                            <th>Nom & Prénom</th>
                                                            <th>Grade</th>
                                                            <th>Service</th>
                                                            <th>Date Bon</th>
                                                        @endif
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($resultats as $item)
                                                    <tr>
                                                        @if($typeEntite == 'armes')
                                                            <td>{{ $item->numero_serie }}</td>
                                                            <td>{{ $item->categories->nomCategorie ?? '-' }}</td>
                                                            <td>{{ $item->typearmes->nomTypearme ?? '-' }}</td>
                                                            <td>{{ $item->marquearmes->nomMarquearme ?? '-' }}</td>
                                                            <td>{{ $item->calibres->nomCalibrearme ?? '-' }}</td>
                                                            <td>
                                                                <span class="badge badge-{{ $item->etat == 'Bon' ? 'success' : ($item->etat == 'Moyen' ? 'warning' : 'danger') }}">
                                                                    {{ $item->etat }}
                                                                </span>
                                                            </td>
                                                            <td>{{ $item->services->nom ?? '-' }}</td>
                                                        @elseif($typeEntite == 'munitions')
                                                            <td>{{ $item->cat_munition }}</td>
                                                            <td>{{ $item->lot_fabrication }}</td>
                                                            <td>{{ $item->calibre->nomCalibrearme ?? '-' }}</td>
                                                            <td>{{ $item->marquearme->nomMarquearme ?? '-' }}</td>
                                                            <td>{{ $item->quant_munition }}</td>
                                                            <td>{{ $item->date_peremption }}</td>
                                                            <td>{{ $item->service->nom ?? '-' }}</td>
                                                        @elseif($typeEntite == 'chargeurs')
                                                            <td>{{ $item->materiau }}</td>
                                                            <td>{{ $item->capacite }}</td>
                                                            <td>
                                                                <span class="badge badge-{{ $item->etat == 'Bon' ? 'success' : ($item->etat == 'Moyen' ? 'warning' : 'danger') }}">
                                                                    {{ $item->etat }}
                                                                </span>
                                                            </td>
                                                            <td>{{ $item->calibre->nomCalibrearme ?? '-' }}</td>
                                                            <td>{{ $item->quant_chargeur }}</td>
                                                            <td>{{ $item->service->nom ?? '-' }}</td>
                                                        @elseif($typeEntite == 'accessoires')
                                                            <td>{{ $item->nom_access }}</td>
                                                            <td>{{ $item->type_access }}</td>
                                                            <td>{{ $item->quantite_access }}</td>
                                                            <td>{{ $item->observation_access ?? '-' }}</td>
                                                        @elseif($typeEntite == 'materiel_specifique')
                                                            <td>{{ $item->num_serie }}</td>
                                                            <td>{{ $item->nomMat }}</td>
                                                            <td>{{ $item->created_at->format('d/m/Y') }}</td>
                                                        @elseif($typeEntite == 'affectations')
                                                            <td>{{ $item->ordre }}</td>
                                                            <td>{{ $item->nom_prenomaffect }}</td>
                                                            <td>{{ $item->inco_affect }}</td>
                                                            <td>{{ $item->grade->nom ?? '-' }}</td>
                                                            <td>{{ $item->date_affect }}</td>
                                                        @elseif($typeEntite == 'etat_besoins')
                                                            <td>{{ $item->designationarme }}</td>
                                                            <td>{{ $item->quantitearme }}</td>
                                                            <td>{{ $item->etat }}</td>
                                                            <td>{{ number_format($item->prix_unitarme, 0, ',', ' ') }}</td>
                                                            <td>{{ number_format($item->prix_totalarme, 0, ',', ' ') }}</td>
                                                            <td>{{ $item->numero_groupearme }}</td>
                                                        @elseif($typeEntite == 'bons')
                                                            <td>{{ $item->ordre }}</td>
                                                            <td>{{ $item->nom }} {{ $item->prenom }}</td>
                                                            <td>{{ $item->grade->nom ?? '-' }}</td>
                                                            <td>{{ $item->service->nom ?? '-' }}</td>
                                                            <td>{{ \Carbon\Carbon::parse($item->date_bon)->format('d/m/Y') }}</td>
                                                        @endif
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                @elseif(isset($resultats))
                                <hr class="my-4">
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle mr-2"></i> Aucun résultat trouvé pour les critères de recherche sélectionnés.
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .custom-control-label {
        font-weight: normal;
        cursor: pointer;
        padding-left: 5px;
    }
    .custom-control {
        padding-left: 1.5rem;
        margin-bottom: 0.5rem;
        position: relative;
        display: block;
        min-height: 1.5rem;
    }
    .custom-control-input {
        position: absolute;
        left: 0;
        z-index: -1;
        width: 1rem;
        height: 1.25rem;
        opacity: 0;
    }
    .custom-control-label::before {
        position: absolute;
        top: 0.25rem;
        left: -1.5rem;
        display: block;
        width: 1rem;
        height: 1rem;
        pointer-events: none;
        content: "";
        background-color: #fff;
        border: 1px solid #adb5bd;
        border-radius: 0.25rem;
    }
    .custom-control-input:checked ~ .custom-control-label::before {
        color: #fff;
        border-color: #007bff;
        background-color: #007bff;
    }
    .custom-control-input:checked ~ .custom-control-label::after {
        position: absolute;
        top: 0.25rem;
        left: -1.5rem;
        display: block;
        width: 1rem;
        height: 1rem;
        content: "";
        background: no-repeat 50% / 50% 50%;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8' viewBox='0 0 8 8'%3e%3cpath fill='%23fff' d='M6.564.75l-3.59 3.612-1.538-1.55L0 4.26l2.974 2.99L8 2.193z'/%3e%3c/svg%3e");
    }
    .custom-checkbox .custom-control-label::before {
        border-radius: 0.25rem;
    }
    .custom-control-input:focus ~ .custom-control-label::before {
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }
    .filtres-section {
        animation: fadeIn 0.3s;
    }
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
</style>

<style>
/* Correction pour rendre les radios custom-control-input cliquables */
.custom-control.custom-radio .custom-control-input {
    position: absolute;
    left: 0;
    top: 0;
    width: 1.5rem;
    height: 1.5rem;
    opacity: 0;
    z-index: 2;
    cursor: pointer;
}
.custom-control.custom-radio .custom-control-label {
    position: relative;
    padding-left: 2rem;
    cursor: pointer;
    min-height: 1.5rem;
    display: flex;
    align-items: center;
}
.custom-control.custom-radio .custom-control-label::before {
    content: "";
    display: inline-block;
    position: absolute;
    left: 0;
    top: 0.2rem;
    width: 1.2rem;
    height: 1.2rem;
    border-radius: 50%;
    border: 1.5px solid #adb5bd;
    background: #fff;
    transition: border-color 0.2s, box-shadow 0.2s;
}
.custom-control.custom-radio .custom-control-input:checked ~ .custom-control-label::before {
    border-color: #007bff;
    background: #007bff;
}
.custom-control.custom-radio .custom-control-label::after {
    content: "";
    display: inline-block;
    position: absolute;
    left: 0.35rem;
    top: 0.55rem;
    width: 0.5rem;
    height: 0.5rem;
    border-radius: 50%;
    background: #fff;
    opacity: 0;
    transition: opacity 0.2s;
}
.custom-control.custom-radio .custom-control-input:checked ~ .custom-control-label::after {
    opacity: 1;
    background: #fff;
}
</style>

<script>
    $(document).ready(function() {
        // Initialiser Select2 pour les selects multiples
        $('.select2-multi').select2({
            placeholder: "Sélectionnez...",
            allowClear: true
        });

        // Gérer le changement de type d'entité
        $('input[name="type_entite_radio"]').on('change', function() {
            var typeSelected = $(this).val();
            $('#type_entite').val(typeSelected);

            // Masquer tous les filtres
            $('.filtres-section').hide();

            // Afficher les filtres correspondants
            switch(typeSelected) {
                case 'armes':
                    $('#filtres_armes').show();
                    break;
                case 'munitions':
                    $('#filtres_munitions').show();
                    break;
                case 'chargeurs':
                    $('#filtres_chargeurs').show();
                    break;
                case 'accessoires':
                    $('#filtres_accessoires').show();
                    break;
                case 'materiel_specifique':
                    $('#filtres_materiel').show();
                    break;
                case 'affectations':
                    $('#filtres_affectations').show();
                    break;
                case 'etat_besoins':
                    $('#filtres_besoins').show();
                    break;
                case 'bons':
                    $('#filtres_bons').show();
                    break;
            }
        });

        // Réinitialisation du formulaire de recherche avancée
        $('#searchForm').on('reset', function(e) {
            setTimeout(function() {
                $('.select2-multi').val(null).trigger('change');
            }, 0);
            $('.filtres-section').hide();
            $('#filtres_armes').show();
            $('#type_entite').val('armes');
            // Masquer uniquement le bloc résultats si présent
            setTimeout(function() {
                $("h6:contains('Résultats de recherche')").closest('.row').hide();
            }, 100);
        });
    });
</script>
@endsection
