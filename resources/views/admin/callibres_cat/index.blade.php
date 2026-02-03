@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-md-6">
            <h2>
                <a href="{{ route('admin.categorie_munitions.index', $categorieMunition) }}" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                </a>
                Calibres de: {{ $categorieMunition->nom_cat_munition }}
            </h2>
        </div>
        <div class="col-md-6 text-end">
            @can('créer calibres categories munitions')
            <a href="{{ route('admin.callibres_cat.create', $categorieMunition) }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Ajouter un calibre
            </a>
            @endcan
        </div>
    </div>

    @if($message = Session::get('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> {{ $message }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="card">
        <div class="card-header">
            <form method="GET" action="{{ route('admin.callibres_cat.index', $categorieMunition) }}" class="d-flex gap-2">
                <input type="text" name="search" class="form-control" placeholder="Rechercher un calibre..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-info">
                    <i class="fas fa-search"></i>
                </button>
                <a href="{{ route('admin.callibres_cat.index', $categorieMunition) }}" class="btn btn-secondary">
                    <i class="fas fa-redo"></i>
                </a>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Calibre</th>
                        <th>Observation</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($callibres as $callibreCat)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $callibreCat->calibre_cat }}</td>
                        <td>{{ $callibreCat->obs_cat ?? '-' }}</td>
                        <td class="text-center">
                            @can('show calibres categories munitions')
                            <a href="{{ route('admin.callibres_cat.show', [$categorieMunition, $callibreCat]) }}" class="btn btn-sm btn-info" title="Détails">
                                <i class="fas fa-eye"></i>
                            </a>
                            @endcan

                            @can('modifier calibres categories munitions')
                            <a href="{{ route('admin.callibres_cat.edit', [$categorieMunition, $callibreCat]) }}" class="btn btn-sm btn-warning" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </a>
                            @endcan

                            @can('supprimer calibres categories munitions')
                            <form method="POST" action="{{ route('admin.callibres_cat.destroy', [$categorieMunition, $callibreCat]) }}" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous certain?')" title="Supprimer">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">Aucun calibre trouvé</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $callibres->appends(request()->query())->links() }}
        </div>
    </div>
</div>
@endsection
