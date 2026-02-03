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
                            <h4 class="card-title m-0">Liste des Bâtiments</h4>
                            @can('créer batiments')
                                <a href="{{ route('utilisateur.casernement.batiments.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fa fa-plus"></i> Nouveau Bâtiment
                                </a>
                            @endcan
                        </div>
                        <hr>

                        <!-- Filtres -->
                        <form method="GET" action="{{ route('utilisateur.casernement.batiments.index') }}" class="mb-3">
                            <div class="row">
                                <div class="col-md-4">
                                    <input type="text" name="search" class="form-control" placeholder="Rechercher..." value="{{ request('search') }}">
                                </div>
                                <div class="col-md-3">
                                    <select name="etat" class="form-control">
                                        <option value="">Tous les états</option>
                                        <option value="bon" {{ request('etat') == 'bon' ? 'selected' : '' }}>Bon</option>
                                        <option value="moyen" {{ request('etat') == 'moyen' ? 'selected' : '' }}>Moyen</option>
                                        <option value="mauvais" {{ request('etat') == 'mauvais' ? 'selected' : '' }}>Mauvais</option>
                                        <option value="en_travaux" {{ request('etat') == 'en_travaux' ? 'selected' : '' }}>En Travaux</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-info btn-sm">
                                        <i class="fa fa-filter"></i> Filtrer
                                    </button>
                                    <a href="{{ route('utilisateur.casernement.batiments.index') }}" class="btn btn-secondary btn-sm">
                                        <i class="fa fa-redo"></i> Réinitialiser
                                    </a>
                                </div>
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-striped table-bordered" id="batimentsTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Code</th>
                                        <th>Nom</th>
                                        <th>Localisation</th>
                                        <th>Étages</th>
                                        <th>Capacité</th>
                                        <th>Chambres</th>
                                        <th>État</th>
                                        <th>Responsable</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($batiments as $batiment)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td><strong>{{ $batiment->code }}</strong></td>
                                            <td>{{ $batiment->nom }}</td>
                                            <td>{{ $batiment->localisation }}</td>
                                            <td>{{ $batiment->nombre_etages }}</td>
                                            <td>{{ $batiment->capacite_totale }}</td>
                                            <td>{{ $batiment->nombre_chambres }}</td>
                                            <td>
                                                <span class="badge {{ $batiment->etat_classe }}">
                                                    {{ $batiment->etat_libelle }}
                                                </span>
                                            </td>
                                            <td>{{ $batiment->responsable->name ?? 'Non défini' }}</td>
                                            <td>
                                                @can('voir batiments')
                                                    <a href="{{ route('utilisateur.casernement.batiments.show', $batiment) }}" class="btn btn-info btn-sm" title="Voir">
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                @endcan
                                                @can('modifier batiments')
                                                    <a href="{{ route('utilisateur.casernement.batiments.edit', $batiment) }}" class="btn btn-warning btn-sm" title="Modifier">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                @endcan
                                                @can('supprimer batiments')
                                                    <form action="{{ route('utilisateur.casernement.batiments.destroy', $batiment) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce bâtiment ?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm" title="Supprimer">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endcan
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="10" class="text-center">Aucun bâtiment enregistré</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            {{ $batiments->links() }}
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
