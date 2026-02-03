@extends('index')
@section('content')

<div class="content-wrapper">
    <div class="container-fluid">
        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Détails de la Catégorie de Munition</div>
                            <a href="{{ route('admin.categorie_munitions.index') }}" class="btn btn-sm btn-secondary">
                                <i class="fa fa-arrow-left"></i> Retour
                            </a>
                        </div>
                        <hr>

                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Nom :</strong> {{ $categorieMunition->nom_cat_munition }}</p>
                                <p><strong>Créé le :</strong> {{ $categorieMunition->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Modifié le :</strong> {{ $categorieMunition->updated_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>

                        @if($categorieMunition->obs_cat_munition)
                            <div class="row mt-3">
                                <div class="col-12">
                                    <p><strong>Observation :</strong></p>
                                    <div class="alert alert-info">
                                        {{ $categorieMunition->obs_cat_munition }}
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="row mt-4">
                            <div class="col-12">
                                @can('modifier categories munitions')
                                    <a href="{{ route('admin.categorie_munitions.edit', $categorieMunition) }}" class="btn btn-warning">
                                        <i class="fas fa-edit"></i> Modifier
                                    </a>
                                @endcan

                                @can('supprimer categories munitions')
                                    <form action="{{ route('admin.categorie_munitions.destroy', $categorieMunition) }}" method="POST" style="display: inline;" onsubmit="return confirm('Êtes-vous sûr?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger" type="submit">
                                            <i class="fas fa-trash-alt"></i> Supprimer
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
