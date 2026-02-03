@extends('index')
@section('content')

<div class="content-wrapper">
    <div class="container-fluid">
        @if(session('success'))
            <div id="success-message" style="background-color: green; color: white; padding: 10px; border-radius: 5px;">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div id="custom-error-message" class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="card-title m-0">Liste des Chambres</h4>
                            @can('créer chambres')
                                <a href="{{ route('utilisateur.casernement.chambres.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fa fa-plus"></i> Nouvelle Chambre
                                </a>
                            @endcan
                        </div>
                        <hr>

                        <!-- Filtres -->
                        <form method="GET" action="{{ route('utilisateur.casernement.chambres.index') }}" class="mb-3">
                            <div class="row">
                                <div class="col-md-3">
                                    <select name="batiment_id" class="form-control">
                                        <option value="">Tous les bâtiments</option>
                                        @foreach($batiments as $bat)
                                            <option value="{{ $bat->id }}" {{ request('batiment_id') == $bat->id ? 'selected' : '' }}>
                                                {{ $bat->code }} - {{ $bat->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <select name="etat" class="form-control">
                                        <option value="">Tous les états</option>
                                        <option value="disponible" {{ request('etat') == 'disponible' ? 'selected' : '' }}>Disponible</option>
                                        <option value="occupee" {{ request('etat') == 'occupee' ? 'selected' : '' }}>Occupée</option>
                                        <option value="maintenance" {{ request('etat') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                        <option value="hors_service" {{ request('etat') == 'hors_service' ? 'selected' : '' }}>Hors Service</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <select name="type" class="form-control">
                                        <option value="">Tous les types</option>
                                        <option value="simple" {{ request('type') == 'simple' ? 'selected' : '' }}>Simple</option>
                                        <option value="double" {{ request('type') == 'double' ? 'selected' : '' }}>Double</option>
                                        <option value="triple" {{ request('type') == 'triple' ? 'selected' : '' }}>Triple</option>
                                        <option value="dortoir" {{ request('type') == 'dortoir' ? 'selected' : '' }}>Dortoir</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-info btn-sm">
                                        <i class="fa fa-filter"></i> Filtrer
                                    </button>
                                    <a href="{{ route('utilisateur.casernement.chambres.index') }}" class="btn btn-secondary btn-sm">
                                        <i class="fa fa-redo"></i> Réinitialiser
                                    </a>
                                </div>
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Numéro Complet</th>
                                        <th>Bâtiment</th>
                                        <th>Étage</th>
                                        <th>Type</th>
                                        <th>Capacité</th>
                                        <th>Occupants</th>
                                        <th>État</th>
                                        <th>Équipements</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($chambres as $chambre)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td><strong>{{ $chambre->numero_complet }}</strong></td>
                                            <td>{{ $chambre->batiment->code }}</td>
                                            <td>{{ $chambre->etage }}</td>
                                            <td>{{ ucfirst(str_replace('_', ' ', $chambre->type)) }}</td>
                                            <td>{{ $chambre->capacite }}</td>
                                            <td>{{ $chambre->occupants_actuels }}/{{ $chambre->capacite }}</td>
                                            <td>
                                                <span class="badge badge-{{ $chambre->etat == 'disponible' ? 'success' : ($chambre->etat == 'occupee' ? 'warning' : 'danger') }}">
                                                    {{ ucfirst($chambre->etat) }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($chambre->avec_sanitaire) <i class="fa fa-check text-success" title="Sanitaire"></i> @endif
                                                @if($chambre->avec_climatisation) <i class="fa fa-snowflake text-info" title="Climatisation"></i> @endif
                                            </td>
                                            <td>
                                                @can('voir chambres')
                                                    <a href="{{ route('utilisateur.casernement.chambres.show', $chambre) }}" class="btn btn-info btn-sm">
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                @endcan
                                                @can('modifier chambres')
                                                    <a href="{{ route('utilisateur.casernement.chambres.edit', $chambre) }}" class="btn btn-warning btn-sm">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                @endcan
                                                @can('supprimer chambres')
                                                    <form action="{{ route('utilisateur.casernement.chambres.destroy', $chambre) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr ?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endcan
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="10" class="text-center">Aucune chambre enregistrée</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            {{ $chambres->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    setTimeout(function() {
        $('#success-message, #custom-error-message').fadeOut('slow');
    }, 3000);
</script>

@endsection
