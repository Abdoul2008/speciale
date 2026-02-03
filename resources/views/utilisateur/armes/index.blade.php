@extends('index')
@section('content')

<!-- Start wrapper-->
 <div id="wrapper">

<!--End topbar header-->

<div class="clearfix"></div>

<div class="content-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12"> <!-- Pleine largeur -->
                <div class="card">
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
                    <div class="card-body">
                        @can('créer modeles')
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Arme</div>
                        </div>
                        @endcan

                        <!-- Formulaire de filtre/recherche -->
                        <form method="GET" action="{{ route('utilisateur.armes.index') }}" class="mb-3">
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="text" name="search" class="form-control form-control-sm"
                                           placeholder="Rechercher (N° Série, Couleur, État)"
                                           value="{{ request('search') }}">
                                </div>
                                <div class="col-md-6 text-end">
                                    <button type="submit" class="btn btn-secondary btn-sm">
                                        <i class="fa fa-search"></i> Rechercher
                                    </button>
                                    <a href="{{ route('utilisateur.armes.index') }}" class="btn btn-outline-secondary btn-sm">
                                        <i class="fa fa-redo"></i> Réinitialiser
                                    </a>
                                </div>
                            </div>
                        </form>

                        <!-- Formulaire d'export -->
                        <div class="mb-3 p-3 bg-light rounded">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>Exporter les données</h6>
                                </div>
                                <div class="col-md-6 text-end">
                                    <form method="POST" action="{{ route('utilisateur.armes.export') }}" style="display: inline;">
                                        @csrf
                                        <input type="hidden" name="search" value="{{ request('search') }}">
                                        <select name="format" class="form-select form-select-sm d-inline-block w-auto">
                                            <option value="excel">Excel</option>
                                            <option value="txt">TXT</option>
                                        </select>
                                        <button type="submit" class="btn btn-primary btn-sm">
                                            <i class="fa fa-download"></i> Exporter
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table id="permissionsTable" class=" display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">Photo</th> <!-- Nouvelle colonne pour la photo -->
                                        <th scope="col">N°SERIE</th>
                                        <th scope="col">CATEGORIE</th>
                                        <th scope="col">MARQUE</th>
                                        <th scope="col">TYPE</th>
                                        <th scope="col">CALIBRE</th>
                                        <th scope="col">État</th>
                                        <th scope="col">Date de CREATION</th>
                                        <th scope="col">Créé Par</th>
                                        @can('action Armes')
                                        <th scope="col">Actions</th>
                                        @endcan
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($armes as $arme)
                                    <tr>
                                        <td>
                                            @if ($arme->photo)
                                                <img src="{{ asset('storage/' . $arme->photo) }}" alt="Photo" width="50" height="50" class="img-thumbnail">
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td>{{ $arme->numero_serie }}</td>
                                        <td>{{ $arme->categories->nomCategorie ?? 'N/A' }}</td>
                                        <td>{{ $arme->marquearmes->nomMarquearme ?? 'N/A' }}</td>
                                        <td>{{ $arme->typearmes->nomTypearme ?? 'N/A' }}</td>
                                        <td>{{ $arme->calibres->nomCalibrearme ?? 'N/A' }}</td>
                                        <td>{{ $arme->etat }}</td>
                                        <td>{{ \Carbon\Carbon::parse($arme->date_creation)->format('d/m/Y') }}</td>
                                        <td>{{ $arme->creator?->name ?? 'N/A' }}</td>
                                        <!-- Colonne photo -->
                                        <td>
                                            @can('action Armes')
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenuButton{{ $arme->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu p-1 text-center"
                                                    style="min-width:auto !important; width:auto !important;" aria-labelledby="dropdownMenuButton{{ $arme->id }}">
                                                    @can('modifier Armes')
                                                    <a class="dropdown-item px-2 py-1 text-warning" style="width:30px;" href="{{ route('utilisateur.armes.edit', $arme->id) }}">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    @endcan
                                                    @can('show Armes')
                                                    <a  class="dropdown-item px-2 py-1 text-success" style="width:30px;"
                                                        href="{{route('utilisateur.armes.show', $arme->id)}}"> <i
                                                            class="fa fa-eye"></i></a>
                                                    @endcan
                                                    @can('supprimer Armes')
                                                    <form action="{{ route('utilisateur.armes.destroy', $arme->id) }}" method="POST" onsubmit="return confirmDelete(event);" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item px-2 py-1 text-danger" style="width:30px;">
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
</div>
  </div><!--End wrapper-->

@endsection



