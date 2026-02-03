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
                            <div class="card-title m-0">Catégories de Munitions</div>
                            @can('créer categories munitions')
                            <div>
                                <a href="{{ route('admin.categorie_munitions.import.form') }}" class="btn btn-sm btn-success me-2">
                                    <i class="fa fa-upload"></i> Importer Excel
                                </a>
                                <a href="{{ route('admin.categorie_munitions.create') }}" class="btn btn-sm btn-primary">
                                    <i class="fa fa-plus"></i> Ajouter une Catégorie
                                </a>
                            </div>
                            @endcan
                        </div>

                        <!-- Formulaire de filtre/recherche -->
                        <form method="GET" action="{{ route('admin.categorie_munitions.index') }}" class="mb-3">
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="text" name="search" class="form-control form-control-sm"
                                           placeholder="Rechercher (Nom)"
                                           value="{{ request('search') }}">
                                </div>
                                <div class="col-md-6 text-end">
                                    <button type="submit" class="btn btn-secondary btn-sm">
                                        <i class="fa fa-search"></i> Rechercher
                                    </button>
                                    <a href="{{ route('admin.categorie_munitions.index') }}" class="btn btn-outline-secondary btn-sm">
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
                                        <th>Observation</th>
                                        <th>Date de Création</th>
                                        <th>Calibres</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($categoriesMunitions as $categorie)
                                    <tr>
                                        <td>{{ $categorie->nom_cat_munition }}</td>
                                        <td>{{ Str::limit($categorie->obs_cat_munition ?? '-', 50) }}</td>
                                        <td>{{ $categorie->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            @can('Gerer calibres categories munitions')
                                            <a href="{{ route('admin.callibres_cat.index', $categorie) }}" class="btn btn-sm btn-info">
                                                <i class="fa fa-cog"></i> Gérer
                                            </a>
                                            @endcan
                                        </td>
                                        <td>
                                            @can('action categories munitions')
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" data-toggle="dropdown">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu">
                                                    @can('show categories munitions')
                                                    <a class="dropdown-item text-success" href="{{ route('admin.categorie_munitions.show', $categorie) }}">
                                                        <i class="fa fa-eye"></i> Voir
                                                    </a>
                                                    @endcan

                                                    @can('modifier categories munitions')
                                                    <a class="dropdown-item text-warning" href="{{ route('admin.categorie_munitions.edit', $categorie) }}">
                                                        <i class="fas fa-edit"></i> Modifier
                                                    </a>
                                                    @endcan

                                                    @can('supprimer categories munitions')
                                                    <form action="{{ route('admin.categorie_munitions.destroy', $categorie) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr?');">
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
                                        <td colspan="5" class="text-center text-muted">Aucune catégorie trouvée</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-3">
                            {{ $categoriesMunitions->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    setTimeout(() => {
        const successMsg = document.getElementById('success-message');
        const errorMsg = document.getElementById('error-message');
        if (successMsg) successMsg.style.display = 'none';
        if (errorMsg) errorMsg.style.display = 'none';
    }, 5000);
</script>
@endsection
