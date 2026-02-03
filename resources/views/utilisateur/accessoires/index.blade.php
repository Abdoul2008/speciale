@extends('index')
@section('content')

<div class="content-wrapper">
    <div class="container-fluid">
        @if(session('success'))
            <div id="success-message" style="background-color: green; color: white; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div id="error-message" class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Gestion des Accessoires</div>
                            @can('créer accessoires')
                            <a href="{{ route('utilisateur.accessoires.create') }}" class="btn btn-sm btn-primary">
                                <i class="fa fa-plus"></i> Ajouter un Accessoire
                            </a>
                            @endcan
                        </div>

                        <!-- Formulaire de filtre/recherche -->
                        <form method="GET" action="{{ route('utilisateur.accessoires.index') }}" class="mb-3">
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="text" name="search" class="form-control form-control-sm"
                                           placeholder="Rechercher (Nom, Type)"
                                           value="{{ request('search') }}">
                                </div>
                                <div class="col-md-6 text-end">
                                    <button type="submit" class="btn btn-secondary btn-sm">
                                        <i class="fa fa-search"></i> Rechercher
                                    </button>
                                    <a href="{{ route('utilisateur.accessoires.index') }}" class="btn btn-outline-secondary btn-sm">
                                        <i class="fa fa-redo"></i> Réinitialiser
                                    </a>
                                </div>
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table class="display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Nom</th>
                                        <th>Quantité</th>
                                        <th>Type</th>
                                        <th>Observation</th>
                                        <th>Date de Création</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($accessoires as $accessoire)
                                    <tr>
                                        <td>{{ $accessoire->nom_access }}</td>
                                        <td>
                                            <span class="badge badge-primary">{{ $accessoire->quantite_access }}</span>
                                        </td>
                                        <td>{{ $accessoire->type_access ?? '-' }}</td>
                                        <td>{{ Str::limit($accessoire->observation_access ?? '-', 30) }}</td>
                                        <td>{{ $accessoire->created_at->format('d/m/Y') }}</td>
                                        <td>
                                            @can('action accessoires')
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" data-toggle="dropdown">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu">
                                                    @can('show accessoires')
                                                    <a class="dropdown-item text-success" href="{{ route('utilisateur.accessoires.show', $accessoire->id) }}">
                                                        <i class="fa fa-eye"></i> Voir
                                                    </a>
                                                    @endcan

                                                    @can('modifier accessoires')
                                                    <a class="dropdown-item text-warning" href="{{ route('utilisateur.accessoires.edit', $accessoire->id) }}">
                                                        <i class="fas fa-edit"></i> Modifier
                                                    </a>
                                                    @endcan

                                                    @can('supprimer accessoires')
                                                    <form action="{{ route('utilisateur.accessoires.destroy', $accessoire->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="dropdown-item text-danger" type="submit">
                                                            <i class="fas fa-trash-alt"></i> Supprimer
                                                        </button>
                                                    </form>
                                                    @endcan
                                                </div>
                                            </div>
                                            @endcan
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">Aucun accessoire trouvé</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
