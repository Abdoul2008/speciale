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
                            <div class="card-title m-0">Créer un Bon</div>
                        </div>
                        <hr>

                        <form action="{{ route('utilisateur.bonarmements.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="draft_id" value="{{ $draft->id ?? old('draft_id') }}">

                            <div class="row">
                                <!-- Colonne gauche -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="service">Service/Unité</label>
                                        <select name="service_id" id="service" class="form-control selectpicker" data-live-search="true">
                                            <option value="">-- Choisir --</option>
                                            @foreach ($services as $serv)
                                                <option value="{{ $serv->id }}">{{ $serv->libelle }}</option>
                                            @endforeach
                                        </select>
                                        @error('service_id')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="nom">Nom</label>
                                        <input type="text" name="nom" value="{{ old('nom') }}" class="form-control" placeholder="Nom">
                                        @error('nom')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="prenom">Prénom</label>
                                        <input type="text" name="prenom" value="{{ old('prenom') }}" class="form-control" placeholder="Prénom">
                                        @error('prenom')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="inco">Inco</label>
                                        <input type="text" name="inco" value="{{ old('inco') }}" class="form-control" placeholder="Inco">
                                        @error('inco')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>

                                <!-- Colonne droite -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="grade">Grade</label>
                                        <select name="grade_id" id="grade" class="form-control selectpicker" data-live-search="true">
                                            <option value="">-- Choisir --</option>
                                            @foreach ($grades as $grad)
                                                <option value="{{ $grad->id }}">{{ $grad->libelleGrade }}</option>
                                            @endforeach
                                        </select>
                                        @error('grade_id')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="motif">Motif</label>
                                        <input type="text" name="motif" value="{{ old('motif') }}" class="form-control" placeholder="Motif">
                                        @error('motif')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="date_bon">Date du bon</label>
                                        <input type="date" name="date_bon" id="date_bon"
                                               value="{{ old('date_bon', date('Y-m-d')) }}" class="form-control">
                                        @error('date_bon')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="observation">Observation</label>
                                        <input type="text" name="observation" value="{{ old('observation') }}" class="form-control" placeholder="Observation">
                                        @error('observation')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                        </div>
                                    </div>

                                <!-- Boutons Matériel placés en bas et centrés -->
                                        <div class="form-group text-center mt-4">
                                            <label class="d-block mb-3">Type de matériel Qui fait objet de bon</label>
                                            <div class="justify-content-between flex-wrap gap-2 align-items-center " role="group" aria-label="Boutons matériel">
                                                <button type="button" class="btn btn-outline-info" data-toggle="modal" data-target="#armeModal">Arme</button>
                                                <button type="button" class="btn btn-outline-gold" data-toggle="modal" data-target="#materielModal">Optiques</button>
                                                <button type="button" class="btn btn-outline-warning" data-toggle="modal" data-target="#chargeurModal">Chargeur</button>
                                                <button type="button" class="btn btn-outline-success" data-toggle="modal" data-target="#munitionModal">Munition</button>
                                                <button type="button" class="btn btn-outline-primary" data-toggle="modal" data-target="#accessoireModal">Accessoires</button>
                                            </div>
                                        </div>
                                <!-- Champs cachés remplis dynamiquement -->
                            <div id="dynamic-hidden-fields"></div>

                            <div class="form-group py-2 text-right">
                                <button type="submit" class="btn btn-primary">Enregistrer</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card-body">

                        @can('créer Bon armes')
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title m-0">Liste des Bons Armemas</h5>
                        </div>
                        @endcan

                        <hr>

                        <div class="table-responsive">
                            <table id="permissionsTable" class=" display table table-striped table-hover">
                                <thead class="thead-dark">
                                    <tr>
                                        <th style="font-size: 9px;color: black;">N° Bon</th>
                                        <th style="font-size: 9px;color: black;">Demandeur</th>
                                        <th style="font-size: 9px;color: black;">Date</th>
                                        <th style="font-size: 9px;color: black;">Armes</th>
                                        <th style="font-size: 9px;color: black;">Chargeurs</th>
                                        <th style="font-size: 9px;color: black;">Munitions</th>
                                        <th style="font-size: 9px;color: black;">Optiques</th>
                                        <th style="font-size: 9px;color: black;">Accessoires</th>
                                        <th style="font-size: 9px;color: black;">Observation</th>
                                            @can('imprime Bon armes')
                                        <th style="font-size: 9px;color: black;">Imprime</th>
                                            @endcan
                                            @can('reintegrer Bon armes')
                                        <th style="font-size: 9px;color: black;">Réintègre</th>
                                            @endcan
                                            @can('action Bon armes')
                                        <th style="font-size: 9px;color: black;">Actions</th>
                                            @endcan
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($bonarmemas as $bon)
                                        <tr>
                                            <td style="font-size: 10px;">{{ $bon->ordre }}</td>
                                            <td style="font-size: 10px;">{{ $bon->nom }} {{ $bon->prenom }} ({{ $bon->inco }})</td>
                                            <td style="font-size: 10px;">{{ $bon->date_bon->format('d/m/Y') }}</td>
                                            <!-- Armes -->
                                            <td class="text-center">
                                                @php
                                                    $countArmes = $bon->bonArmes->count();
                                                @endphp

                                                @if($countArmes > 0)
                                                    <button class="btn btn-sm" style="font-size: 5px;" data-toggle="modal" data-target="#armesModal{{ $bon->id }}">
                                                        <i style="font-size: 10px;" class="fa fa-eye"></i>
                                                        <span style="font-size: 10px; font-weight: bold; color: rgb(218, 13, 57);">
                                                            {{ $countArmes }}
                                                        </span>
                                                    </button>
                                                @else
                                                    -
                                                @endif
                                            </td>

                                            <!-- Chargeurs -->
                                            <td class="text-center">
                                                @php
                                                    $countChargeurs = $bon->bonChargeurs->count();
                                                @endphp

                                                @if($countChargeurs > 0)
                                                    <button class="btn btn-sm" style="font-size: 5px;" data-toggle="modal" data-target="#chargeursModal{{ $bon->id }}">
                                                        <i style="font-size: 10px;" class="fa fa-eye"></i>
                                                        <span style="font-size: 10px; font-weight: bold; color: rgb(218, 13, 57);">
                                                            {{ $countChargeurs }}
                                                        </span>
                                                    </button>
                                                @else
                                                    -
                                                @endif
                                            </td>


                                            <!-- Munitions -->
                                            <td class="text-center">
                                                @php
                                                    $countMunitions = $bon->bonMunitions->count();
                                                @endphp

                                                @if($countMunitions > 0)
                                                    <button class="btn btn-sm" style="font-size: 5px;" data-toggle="modal" data-target="#munitionsModal{{ $bon->id }}">
                                                        <i style="font-size: 10px;" class="fa fa-eye"></i>
                                                        <span style="font-size: 10px; font-weight: bold; color: rgb(218, 13, 57);">
                                                            {{ $countMunitions }}
                                                        </span>
                                                    </button>
                                                @else
                                                    -
                                                @endif
                                            </td>

                                            <!-- Matériels spécifiques -->
                                            <td class="text-center">
                                                @php
                                                    $countSpecifiques = $bon->bonSpecifiques->count();
                                                @endphp

                                                @if($countSpecifiques > 0)
                                                    <button class="btn btn-sm" style="font-size: 5px;" data-toggle="modal" data-target="#specifiquesModal{{ $bon->id }}">
                                                        <i style="font-size: 10px;" class="fa fa-eye"></i> <span style="font-size: 10px; font-weight: bold; color: rgb(218, 13, 57);">{{ $countSpecifiques }}</span>
                                                    </button>
                                                @else
                                                    -
                                                @endif
                                            </td>

                                            <!-- Accessoires -->
                                            <td class="text-center">
                                                @php
                                                    $countAccessoires = $bon->bonAccessoires->count();
                                                @endphp

                                                @if($countAccessoires > 0)
                                                    <button class="btn btn-sm" style="font-size: 5px;" data-toggle="modal" data-target="#accessoiresModal{{ $bon->id }}">
                                                        <i style="font-size: 10px;" class="fa fa-eye"></i> <span style="font-size: 10px; font-weight: bold; color: rgb(218, 13, 57);">{{ $countAccessoires }}</span>
                                                    </button>
                                                @else
                                                    -
                                                @endif
                                            </td>

                                            <td>{{ $bon->observation ?? '-' }}</td>
                                            @can('imprime Bon armes')
                                            <td>
                                                <a href="{{ route('utilisateur.bonarmements.print', $bon->id) }}" target="_blank" class="btn btn-success btn-sm">
                                                    <i class="fas fa-print"></i>
                                                </a>
                                            </td>
                                            @endcan
                                            @can('reintegrer Bon armes')
                                            <td style="font-size: 9px;">
                                                @if (isset($bon))
                                                    @if ($bon->isActive())
                                                        <form method="POST" action="{{ route('utilisateur.bonarmements.reintegrer', $bon->id) }}" onsubmit="return confirm('Confirmez-vous la réintégration de tout le matériel ?');">
                                                            @csrf
                                                            @method('PUT')
                                                            <button type="submit" class="btn btn-sm btn-success"><i class="fa fa-undo"></i></a></button>
                                                        </form>
                                                    @else
                                                        <button type="button" class="btn btn-sm btn-danger" disabled><i class="fa fa-undo"></i></a></button>
                                                    @endif
                                                @else
                                                    <button type="button" class="btn btn-sm btn-secondary" disabled>Aucun bon disponible</button>
                                                @endif
                                            </td>
                                            @endcan
                                            <td>
                                                @can('action Bon armes')
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenu{{ $bon->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        Actions
                                                    </button>
                                                    <div class="dropdown-menu dropdown-menu-sm" aria-labelledby="dropdownMenu{{ $bon->id }}">
                                                        @can('show Bon armes')
                                                        <a class="dropdown-item text-success" href="{{ route('utilisateur.bonarmements.show', $bon->id) }}">
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                        @endcan

                                                        @can('modifier Bon armes')
                                                        @if ($bon->isActive()) <!-- Utiliser la méthode isActive -->
                                                        <a class="dropdown-item text-warning" href="{{ route('utilisateur.bonarmements.edit', $bon->id) }}">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                        @else
                                                        <span class="dropdown-item text-warning" style="pointer-events: none; opacity: 0.5;">
                                                            <i class="fa fa-edit"></i>
                                                        </span>
                                                        @endif
                                                        @endcan

                                                        @can('supprimer Bon armes')
                                                        @if ($bon->isActive()) <!-- Utiliser la méthode isActive -->
                                                        <form action="{{ route('utilisateur.bonarmements.destroy', $bon->id) }}"
                                                            method="POST"
                                                            class="d-inline"
                                                            onsubmit="return confirm('Voulez-vous vraiment supprimer ce bon ?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item text-danger">
                                                                <i class="fa fa-trash-alt"></i>
                                                            </button>
                                                        </form>
                                                        @else
                                                        <span class="dropdown-item text-danger" style="pointer-events: none; opacity: 0.5;">
                                                            <i class="fa fa-trash-alt"></i>
                                                        </span>
                                                        @endif
                                                        @endcan
                                                    </div>
                                                </div>
                                                @endcan
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center">Aucun bon armema trouvé</td>
                                        </tr>

                                    @endforelse
                                    @foreach($bonarmemas as $bon)
                                    {{-- Modal Armes --}}
                                    <div class="modal fade" id="armesModal{{ $bon->id }}" tabindex="-1" role="dialog">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header bg-info text-dark">
                                                    <h5 class="modal-title">Armes du bon {{ $bon->ordre }}</h5>
                                                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                                </div>
                                                <div class="modal-body text-dark">
                                                    <ul>
                                                        @foreach($bon->bonArmes as $item)
                                                            <li>N° Série : {{ $item->arme->numero_serie ?? 'N/A' }}  , Marque: {{ $item->arme->marquearmes->nomMarquearme }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Modal Chargeurs --}}
                                    <div class="modal fade" id="chargeursModal{{ $bon->id }}" tabindex="-1" role="dialog">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header bg-success text-white">
                                                    <h5 class="modal-title">Chargeurs du bon {{ $bon->ordre }}</h5>
                                                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                                </div>
                                                <div class="modal-body text-dark">
                                                    <ul>
                                                        @foreach($bon->bonChargeurs as $item)
                                                            <li>Calibre : {{ $item->chargeur->calibre->nomCalibrearme ?? 'N/A' }} , Qte: {{ $item->quant_bonchargeur }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Modal Munitions --}}
                                    <div class="modal fade" id="munitionsModal{{ $bon->id }}" tabindex="-1" role="dialog">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header bg-warning text-dark">
                                                    <h5 class="modal-title">Munitions du bon {{ $bon->ordre }}</h5>
                                                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                                </div>
                                                <div class="modal-body text-dark">
                                                    <ul>
                                                        @foreach($bon->bonMunitions as $item)
                                                            <li>Calibre : {{ $item->munition->calibre->nomCalibrearme ?? 'N/A' }} , Qte: {{ $item->quant_reelmunition }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Modal Optique --}}
                                    <div class="modal fade" id="specifiquesModal{{ $bon->id }}" tabindex="-1" role="dialog">

                                    {{-- Modal Accessoires --}}
                                    <div class="modal fade" id="accessoiresModal{{ $bon->id }}" tabindex="-1" role="dialog">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header bg-primary text-white">
                                                    <h5 class="modal-title">Accessoires du bon {{ $bon->ordre }}</h5>
                                                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                                </div>
                                                <div class="modal-body text-dark">
                                                    <ul>
                                                        @foreach($bon->bonAccessoires as $item)
                                                            <li>{{ $item->accessoire->nom_access ?? 'N/A' }} - Quantité : {{ $item->quant_bonaccessoire }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header bg-danger text-white">
                                                    <h5 class="modal-title">Optique du bon {{ $bon->ordre }}</h5>
                                                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                                </div>
                                                <div class="modal-body text-dark">
                                                    <ul>
                                                        @foreach($bon->bonSpecifiques as $item)
                                                            <li>N° Série : {{ $item->materielSpecifique->num_serie ?? 'N/A' }} , Nom : {{ $item->materielSpecifique->nomMat ?? 'N/A' }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                                </tbody>
                            </table>
                        </div>

                        @if($bonarmemas->hasPages())
                            <div class="d-flex justify-content-center mt-3">
                                {{ $bonarmemas->links() }}
                            </div>
                        @endif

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
                            <option value="{{ $arme->id }}">{{ $arme->numero_serie }} - {{ $arme->etat }}</option>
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
                                <option value="{{ $mat->id }}">{{ $mat->num_serie }} - {{ $mat->nomMat }}</option>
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
    <form id="chargeurForm"> <!-- Form pour récupérer les données -->
      <div class="modal-content">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title">Bon des Chargeurs</h5>
          <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
        </div>
        <div class="modal-body">

          <div id="chargeurContainer">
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
        <div class="munitionLine form-group border border-dark p-2 mb-2 d-flex align-items-center gap-2" style="border: 3px solid black;">
            <!-- Calibre -->
            <select name="munitions[0][munition_id]" class="form-control munition-select text-blue-light" required
                    style="background-color: white; border: 3px solid black; outline: none; color: black; width: 40%;">
            <option value="">-- Sélectionner --</option>
            @foreach($munitions as $munition)
                <option value="{{ $munition->id }}">{{ $munition->categorie->nom_cat_munition }} | {{ $munition->calibrecat->calibre_cat }} | Nbre: {{ $munition->quant_munition }}</option>
            @endforeach
            </select>

            <!-- Unité de gestion -->
            <select name="munitions[0][munition_compte_id]" class="form-control border border-dark text-blue-light munition-compte-select" required
                    style="background-color: white; border: 3px solid black; outline: none; color: black; width: 30%;">
            <option value="">-- Sélectionnez d'abord un calibre --</option>
            </select>

            <!-- Quantité -->
            <input type="number" name="munitions[0][quant_bonmunition]" min="1" required
                class="form-control border border-dark"
                style="border: 3px solid black; outline: none; color: black; width: 15%; background-color: rgb(0, 0, 0);" placeholder="Quantité">

            <!-- Bouton supprimer -->
            <button type="button" class="btn btn-danger btn-sm btn-remove-line" style="flex-shrink: 0;">-</button>
        </div>
        </div>
              <!-- Bouton ajouter -->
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
          </div>

          <button type="button" id="addAccessoireBtn" class="btn btn-primary btn-sm mt-2">+ Ajouter</button>

        </div>
      </div>
    </form>
  </div>
</div>





<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
    let indexAccessoire = 0;

    // Ajouter une nouvelle ligne accessoire
    $('#addAccessoireBtn').click(function() {
        indexAccessoire++;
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
    });

    // Supprimer une ligne accessoire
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

        // Chargeurs : Parcours chaque ligne du container chargeurs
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

        // Munitions : Parcours chaque ligne du container munitions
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

        // Accessoires : Parcours chaque ligne du container accessoires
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
  color: #0c9aecea !important; /* un bleu clair Bootstrap classique */
}
</style>
@endsection
