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
                            <div class="card-title m-0">Modifier l'initiale</div>
                        </div>
                        <hr>

                        <form action="{{ route('admin.initiales.update', $initiale->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <!-- Colonne de gauche -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="nom_cdt">Nom du Commandant</label>
                                        <input type="text" name="nom_cdt" id="nom_cdt" 
                                            value="{{ old('nom_cdt', $initiale->nom_cdt ?? '') }}" 
                                            class="form-control" placeholder="Entrer le nom du commandant">
                                        @error('nom_cdt')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="nom_buro">Nom du Bureau</label>
                                        <input type="text" name="nom_buro" id="nom_buro" 
                                            value="{{ old('nom_buro', $initiale->nom_buro ?? '') }}" 
                                            class="form-control" placeholder="Entrer le nom du bureau">
                                        @error('nom_buro')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="devise">Devise</label>
                                        <input type="text" name="devise" id="devise" 
                                            value="{{ old('devise', $initiale->devise ?? '') }}" 
                                            class="form-control" placeholder="Entrer la devise">
                                        @error('devise')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="minist1">Ministère 1</label>
                                        <input type="text" name="minist1" id="minist1" 
                                            value="{{ old('minist1', $initiale->minist1 ?? '') }}" 
                                            class="form-control" placeholder="Entrer le ministère 1">
                                        @error('minist1')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="minist2">Ministère 2</label>
                                        <input type="text" name="minist2" id="minist2" 
                                            value="{{ old('minist2', $initiale->minist2 ?? '') }}" 
                                            class="form-control" placeholder="Entrer le ministère 2">
                                        @error('minist2')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>

                                <!-- Colonne de droite -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="corps">Corps d'appartenance</label>
                                        <input type="text" name="corps" id="corps" 
                                            value="{{ old('corps', $initiale->corps ?? '') }}" 
                                            class="form-control" placeholder="Entrer le corps">
                                        @error('corps')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="legion">Légion/Direction</label>
                                        <input type="text" name="legion" id="legion" 
                                            value="{{ old('legion', $initiale->legion ?? '') }}" 
                                            class="form-control" placeholder="Entrer la légion">
                                        @error('legion')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="pays">Pays</label>
                                        <input type="text" name="pays" id="pays" 
                                            value="{{ old('pays', $initiale->pays ?? '') }}" 
                                            class="form-control" placeholder="Entrer le pays">
                                        @error('pays')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="decoration">Décoration</label>
                                        <input type="text" name="decoration" id="decoration" 
                                            value="{{ old('decoration', $initiale->decoration ?? '') }}" 
                                            class="form-control" placeholder="Entrer la décoration">
                                        @error('decoration')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="ville">Ville</label>
                                        <input type="text" name="ville" id="ville" 
                                            value="{{ old('ville', $initiale->ville ?? '') }}" 
                                            class="form-control" placeholder="Entrer la ville">
                                        @error('ville')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="autre">Légion</label>
                                        <input type="text" name="autre" id="autre" 
                                            value="{{ old('autre', $initiale->autre ?? '') }}" 
                                            class="form-control" placeholder="Entrer la Legion">
                                        @error('autre')<span class="text-sm text-danger">{{ $message }}</span>@enderror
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
