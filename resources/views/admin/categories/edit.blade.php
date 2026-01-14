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
                            <div class="card-title m-0">Modifier le categorie</div>
                            <a class="btn btn-primary btn-round" href="{{ route('admin.categories.index') }}">
                                <i class="fa fa-list"></i> Liste des categories
                            </a>
                        </div>
                        <hr>

                        <form action="{{ route('admin.categories.update', $categorie->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="libelleCategorie">Libelle categorie </label>
                                        <input type="text" name="libelleCategorie" id="libelleCategorie" value="{{ old('libelleCategorie', $categorie->libelleCategorie) }}" class="form-control" placeholder="Entrer le libelle du categorie">
                                        @error('libelleCategorie')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                        
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="nomCategorie">Nom categorie</label>
                                        <input type="text" name="nomCategorie" id="nomCategorie" value="{{ old('nomCategorie', $categorie->nomCategorie) }}" class="form-control" placeholder="Entrer le nom du categorie">
                                        @error('nomCategorie')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group py-2">
                                <div class="text-right">
                                    <button type="submit" class="btn btn-warning">Mettre à jour</button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
