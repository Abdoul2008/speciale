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
                            <div class="card-title m-0">Créer les Initaiales</div>
                        </div>
                        <hr>

                        <form action="{{ route('admin.initiale.store') }}" method="POST" >
                            @csrf
                            
                            <div class="row">
                                <!-- Colonne de gauche -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="nom_cdt">Nom du Commandant</label>
                                        <input type="text" name="nom_cdt" id="nom_cdt" value="{{ old('nom_cdt') }}" class="form-control" placeholder="Entrer le nom du commandant">
                                        @error('nom_cdt')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="nom_buro">Nom du Bureau concerner</label>
                                        <input type="text" name="nom_buro" id="nom_buro" value="{{ old('nom_buro') }}" class="form-control" placeholder="Entrer le nom du bureau">
                                        @error('nom_buro')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="devise">Devise du pays</label>
                                        <input type="text" name="devise" id="devise" value="{{ old('devise') }}" class="form-control" placeholder="Entrer la devise">
                                        @error('devise')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="minist1">Ministère 1</label>
                                        <input type="text" name="minist1" id="minist1" value="{{ old('minist1') }}" class="form-control" placeholder="Entrer le ministère 1">
                                        @error('minist1')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="minist2">Ministère 2</label>
                                        <input type="text" name="minist2" id="minist2" value="{{ old('minist2') }}" class="form-control" placeholder="Entrer le ministère 2">
                                        @error('minist2')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>

                                <!-- Colonne de droite -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="corps">Corps d'appartenance</label>
                                        <input type="text" name="corps" id="corps" value="{{ old('corps') }}" class="form-control" placeholder="Entrer le corps">
                                        @error('corps')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="legion">Légion/Direction</label>
                                        <input type="text" name="legion" id="legion" value="{{ old('legion') }}" class="form-control" placeholder="Entrer la légion/direction">
                                        @error('legion')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="pays">Pays</label>
                                        <input type="text" name="pays" id="pays" value="{{ old('pays') }}" class="form-control" placeholder="Entrer le pays">
                                        @error('pays')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="decoration">Décoration</label>
                                        <input type="text" name="decoration" id="decoration" value="{{ old('decoration') }}" class="form-control" placeholder="Entrer la décoration">
                                        @error('decoration')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="ville">Ville</label>
                                        <input type="text" name="ville" id="ville" value="{{ old('ville') }}" class="form-control" placeholder="Entrer la ville">
                                        @error('ville')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="autre">Legion</label>
                                        <input type="text" name="autre" id="autre" value="{{ old('autre') }}" class="form-control" placeholder="Entrer la Legion">
                                        @error('autre')<span class="text-sm text-danger">{{ $message }}</span>@enderror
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



