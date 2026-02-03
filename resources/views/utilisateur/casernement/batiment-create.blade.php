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
                            <div class="card-title m-0">Créer un Bâtiment</div>
                            <a href="{{ route('utilisateur.casernement.batiments.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fa fa-arrow-left"></i> Retour
                            </a>
                        </div>
                        <hr>

                        <form action="{{ route('utilisateur.casernement.batiments.store') }}" method="POST">
                            @csrf

                            <div class="row">
                                <!-- Colonne de gauche -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="nom">Nom du Bâtiment <span class="text-danger">*</span></label>
                                        <input type="text" name="nom" id="nom" value="{{ old('nom') }}" class="form-control" placeholder="Ex: Bâtiment A" required>
                                        @error('nom')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="code">Code <span class="text-danger">*</span></label>
                                        <input type="text" name="code" id="code" value="{{ old('code') }}" class="form-control" placeholder="Ex: BAT-A" required>
                                        @error('code')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="localisation">Localisation <span class="text-danger">*</span></label>
                                        <input type="text" name="localisation" id="localisation" value="{{ old('localisation') }}" class="form-control" placeholder="Ex: Zone Nord" required>
                                        @error('localisation')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="nombre_etages">Nombre d'Étages</label>
                                        <input type="number" name="nombre_etages" id="nombre_etages" value="{{ old('nombre_etages', 1) }}" class="form-control" min="1">
                                        @error('nombre_etages')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="capacite_totale">Capacité Totale</label>
                                        <input type="number" name="capacite_totale" id="capacite_totale" value="{{ old('capacite_totale') }}" class="form-control" min="0" placeholder="Nombre de personnes">
                                        @error('capacite_totale')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="responsable_id">Responsable</label>
                                        <select name="responsable_id" id="responsable_id" class="form-control selectpicker" data-live-search="true">
                                            <option value="">-- Choisir un responsable --</option>
                                            @foreach($users as $user)
                                                <option value="{{ $user->id }}" {{ old('responsable_id') == $user->id ? 'selected' : '' }}>
                                                    {{ $user->name }} - {{ $user->email }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('responsable_id')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>

                                <!-- Colonne de droite -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="etat">État du Bâtiment <span class="text-danger">*</span></label>
                                        <select name="etat" id="etat" class="form-control" required>
                                            <option value="">-- Choisir --</option>
                                            <option value="bon" {{ old('etat') == 'bon' ? 'selected' : '' }}>Bon</option>
                                            <option value="moyen" {{ old('etat') == 'moyen' ? 'selected' : '' }}>Moyen</option>
                                            <option value="mauvais" {{ old('etat') == 'mauvais' ? 'selected' : '' }}>Mauvais</option>
                                            <option value="en_travaux" {{ old('etat') == 'en_travaux' ? 'selected' : '' }}>En Travaux</option>
                                        </select>
                                        @error('etat')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="date_construction">Date de Construction</label>
                                        <input type="date" name="date_construction" id="date_construction" value="{{ old('date_construction') }}" class="form-control">
                                        @error('date_construction')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="derniere_renovation">Dernière Rénovation</label>
                                        <input type="date" name="derniere_renovation" id="derniere_renovation" value="{{ old('derniere_renovation') }}" class="form-control">
                                        @error('derniere_renovation')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="description">Description</label>
                                        <textarea name="description" id="description" class="form-control" rows="3" placeholder="Description du bâtiment">{{ old('description') }}</textarea>
                                        @error('description')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="observations">Observations</label>
                                        <textarea name="observations" id="observations" class="form-control" rows="3" placeholder="Observations particulières">{{ old('observations') }}</textarea>
                                        @error('observations')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                            </div>

                            <hr>
                            <div class="form-group text-right">
                                <button type="reset" class="btn btn-secondary">
                                    <i class="fa fa-undo"></i> Réinitialiser
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-save"></i> Enregistrer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    setTimeout(function() {
        $('#success-message, #error-message, #custom-error-message').fadeOut('slow');
    }, 3000);
</script>

@endsection
