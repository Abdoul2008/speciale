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
                            <div class="card-title m-0">Créer une Affectation</div>
                        </div>
                        <hr>

                        <form action="{{ route('utilisateur.affectations.store') }}" method="POST" >
                            @csrf

                            <div class="row">
                                <!-- Colonne de gauche -->
                                <div class="col-md-6">
                                    <!-- Champ de sélection du véhicule -->
                                    <div class="form-group">
                                        <label for="service">Service/Unité</label>
                                        <select name="service_id" id="service" class="form-control selectpicker" data-live-search="true">
                                            <option value="">-- Choisir --</option>
                                            @forelse ($services as $serv)
                                                <option value="{{ $serv->id }}">{{ $serv->libelle }}</option>
                                            @empty
                                                <option value="">Aucune ligne</option>
                                            @endforelse
                                        </select>
                                        @error('service_id')
                                            <span class="text-sm text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="vehicule">N° Chassis <span class="text-muted">(Vous pouvez en sélectionner plusieurs)</span></label>
                                        <select name="vehicule_id[]" id="vehicule" class="form-control selectpicker" data-live-search="true" multiple>
                                            @forelse ($vehicules as $vehicul)
                                                <option value="{{ $vehicul->id }}" >{{ $vehicul->numero_chassis }} - {{ $vehicul->immatriculation }}</option>
                                            @empty
                                                <option value="">Aucune ligne</option>
                                            @endforelse
                                        </select>
                                        @error('vehicule_id')
                                            <span class="text-sm text-danger">{{ $message }}</span>
                                        @enderror
                                        @error('vehicule_id.*')
                                            <span class="text-sm text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>

                                <!-- Colonne de droite -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="date_affect">Date d'affectation</label>
                                        <input type="date" name="date_affect" id="date_affect" value="{{ old('date_affect') }}" class="form-control">
                                        @error('date_affect')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="observe_affect">Observation</label>
                                        <input type="text" name="observe_affect" id="observe_affect" value="{{ old('observe_affect') }}" class="form-control" placeholder="Entrer une observation">
                                        @error('observe_affect')<span class="text-sm text-danger">{{ $message }}</span>@enderror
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

        <!-- SECTION: Tableau des affectations -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @can('créer modeles')
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Tableau des affectations</div>
                        </div>
                        @endcan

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
                    </div> <!-- card-body -->
                </div> <!-- card -->
            </div> <!-- col -->
        </div> <!-- row -->
    </div>
</div>

@endsection



