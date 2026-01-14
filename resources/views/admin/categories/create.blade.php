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
                            <div class="card-title m-0">Créer une categorie</div>
                            <a class="btn btn-primary btn-round" href="{{ route('admin.categories.index') }}">
                                <i class="fa fa-list"></i> Liste des categories
                            </a>
                        </div>
                        <hr>

                        <form action="{{ route('admin.categories.store') }}" method="POST">
                            @csrf
                            <div class="row">
                                <!-- Colonne de gauche -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="libelleCategorie">Libelle Categorie </label>
                                        <input type="text" name="libelleCategorie" id="libelleCategorie" value="{{ old('libelleCategorie') }}" class="form-control" placeholder="Entrer le libelle Categorie">
                                        @error('libelleCategorie')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                        
                                <!-- Colonne de droite -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="nomCategorie">Nom Categorie</label>
                                        <input type="text" name="nomCategorie" id="nomCategorie" value="{{ old('nomCategorie') }}" class="form-control" placeholder="Entrer le nom du grade">
                                        @error('nomCategorie')<span class="text-sm text-danger">{{ $message }}</span>@enderror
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
    </div>
</div>

@endsection




