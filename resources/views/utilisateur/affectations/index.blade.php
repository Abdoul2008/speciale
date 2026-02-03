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
                            <div class="card-title m-0">Tableaux des affectations</div>
                        </div>
                        @endcan

                        <!-- Formulaire de filtre/recherche -->
                        <form method="GET" action="{{ route('utilisateur.affectations.index') }}" class="mb-3">
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="text" name="search" class="form-control form-control-sm"
                                           placeholder="Rechercher (Service, Date d'affectation)"
                                           value="{{ request('search') }}">
                                </div>
                                <div class="col-md-6 text-end">
                                    <button type="submit" class="btn btn-secondary btn-sm">
                                        <i class="fa fa-search"></i> Rechercher
                                    </button>
                                    <a href="{{ route('utilisateur.affectations.index') }}" class="btn btn-outline-secondary btn-sm">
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
                                    <form method="POST" action="{{ route('utilisateur.affectations.export') }}" style="display: inline;">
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
                            <table id="permissionsTable" class="display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Service</th>
                                        <th>N° Chassis</th>
                                        <th>Immatriculation</th>
                                        <th>Marques</th>
                                        <th>Date D'affectation</th>
                                        <th>Observation</th>
                                        <th>Suivie</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($affectations as $affect)
                                    <tr>
                                        <td>{{ $affect->services->libelle }}</td>
                                        <td>
                                            @foreach($affect->vehicules as $vehicule)
                                                <span class="badge badge-info">{{ $vehicule->numero_chassis }}</span>
                                            @endforeach
                                        </td>
                                        <td>
                                            @foreach($affect->vehicules as $vehicule)
                                                <span class="badge badge-secondary">{{ $vehicule->immatriculation }}</span>
                                            @endforeach
                                        </td>
                                        <td>
                                            @foreach($affect->vehicules as $vehicule)
                                                <span class="badge badge-light">{{ $vehicule->marques->nomM ?? 'N/A' }}</span>
                                            @endforeach
                                        </td>
                                        <td>{{ $affect->date_affect }}</td>
                                        <td>{{ $affect->observe_affect }}</td>
                                        <td>
                                            @if ($affect->is_active)
                                                <span class="badge badge-success">Affecté</span>
                                            @else
                                                <span class="badge badge-secondary">Réintégré</span>
                                            @endif
                                        </td>
                                        <td>
                                            @can('action affectations')
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" data-toggle="dropdown">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu">
                                                    @can('show affectations')
                                                    <a class="dropdown-item text-success" href="{{ route('utilisateur.affectations.show', $affect->id) }}">
                                                        <i class="fa fa-eye"></i> Voir
                                                    </a>
                                                    @endcan

                                                    @if ($affect->is_active)
                                                        @can('reintegration')
                                                        <form action="{{ route('utilisateur.affectations.reintegration', $affect->id) }}" method="POST" onsubmit="return confirm('Réintégrer cette affectation ?');">
                                                            @csrf
                                                            <button class="dropdown-item text-info" type="submit">
                                                                <i class="fas fa-undo"></i> Réintégrer
                                                            </button>
                                                        </form>
                                                        @endcan

                                                        @can('modifier affectations')
                                                        <a class="dropdown-item text-warning" href="{{ route('utilisateur.affectations.edit', $affect->id) }}">
                                                            <i class="fas fa-edit"></i> Modifier
                                                        </a>
                                                        @endcan

                                                        @can('supprimer affectations')
                                                        <form action="{{ route('utilisateur.affectations.destroy', $affect->id) }}" method="POST" onsubmit="return confirmDelete(event);">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button class="dropdown-item text-danger" type="submit">
                                                                <i class="fas fa-trash-alt"></i> Supprimer
                                                            </button>
                                                        </form>
                                                        @endcan
                                                    @endif
                                                </div>
                                            </div>
                                            @endcan
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div> <!-- table-responsive -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
  </div><!--End wrapper-->

@endsection



