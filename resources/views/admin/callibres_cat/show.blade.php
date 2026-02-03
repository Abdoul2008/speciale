@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h2>
                <a href="{{ route('admin.callibres_cat.index', $categorieMunition) }}" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                </a>
                Détails: {{ $callibreCat->calibre_cat }}
            </h2>

            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p>
                                <strong>Calibre:</strong><br>
                                {{ $callibreCat->calibre_cat }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p>
                                <strong>Catégorie de munition:</strong><br>
                                {{ $categorieMunition->nom_cat_munition }}
                            </p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <p>
                                <strong>Observation:</strong><br>
                                {{ $callibreCat->obs_cat ?? 'Aucune' }}
                            </p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <p>
                                <strong>Créé le:</strong><br>
                                {{ $callibreCat->created_at->format('d/m/Y H:i') }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p>
                                <strong>Dernière modification:</strong><br>
                                {{ $callibreCat->updated_at->format('d/m/Y H:i') }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    @can('modifier calibres categories munitions')
                    <a href="{{ route('admin.callibres_cat.edit', [$categorieMunition, $callibreCat]) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Modifier
                    </a>
                    @endcan

                    @can('supprimer calibres categories munitions')
                    <form method="POST" action="{{ route('admin.callibres_cat.destroy', [$categorieMunition, $callibreCat]) }}" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous certain?')">
                            <i class="fas fa-trash"></i> Supprimer
                        </button>
                    </form>
                    @endcan

                    <a href="{{ route('admin.callibres_cat.index', $categorieMunition) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
