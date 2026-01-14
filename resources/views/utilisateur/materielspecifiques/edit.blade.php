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
                            <div class="card-title m-0">Modifier le matériel </div>
                            <a class="btn btn-primary btn-round" href="{{ route('utilisateur.materielspecifiques.index') }}">
                                <i class="fa fa-list"></i> Liste des matériaux spécifiques
                            </a>
                        </div>
                        <hr>

                        <form action="{{ route('utilisateur.materielspecifiques.update', $materielspecifique->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="nomMat">Libelle matériel </label>
                                        <input type="text" name="nomMat" id="nomMat" value="{{ old('nomMat', $materielspecifique->nomMat) }}" class="form-control" placeholder="Entrer le nom du materiel">
                                        @error('nomMat')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                        
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="num_serie">Observation</label>
                                        <input type="text" name="num_serie" id="num_serie" value="{{ old('num_serie', $materielspecifique->num_serie) }}" class="form-control" placeholder="Entrer le numero de serie">
                                        @error('num_serie')<span class="text-sm text-danger">{{ $message }}</span>@enderror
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
