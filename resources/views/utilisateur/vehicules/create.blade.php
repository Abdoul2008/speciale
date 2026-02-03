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
                            <div class="card-title m-0">Créer un Véhicule</div>
                            <a href="{{ route('utilisateur.vehicules.import') }}" class="btn btn-info btn-sm">
                                <i class="fa fa-upload"></i> Importer des données
                            </a>
                        </div>
                        <hr>

                        <form action="{{ route('utilisateur.vehicules.store') }}" method="POST"  enctype="multipart/form-data">
                            @csrf


                            <div class="form-group">
                                <label for="service">Service</label>
                                <input type="text" class="form-control" value="{{ $services->libelle }}" disabled>

                                <!-- Champ réel caché -->
                                <input type="hidden" name="service_id" value="{{ $services->id }}">

                                @error('service_id')
                                    <span class="text-sm text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                                <div class="form-group">
                                    <label for="photo">Photo du véhicule</label>
                                    <input type="file" name="photo" id="photo" class="form-control-file">
                                    @error('photo')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                </div>
                            <div class="row">
                                <!-- Colonne de gauche -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="numero_chassis">N° Châssis</label>
                                        <input type="text" name="numero_chassis" id="numero_chassis" value="{{ old('numero_chassis') }}" class="form-control" placeholder="Entrer le numéro de châssis">
                                        @error('numero_chassis')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="immatriculation">Immatriculation</label>
                                        <input type="text" name="immatriculation" id="immatriculation" value="{{ old('immatriculation') }}" class="form-control" placeholder="Entrer l'immatriculation">
                                        @error('immatriculation')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="marque">Marque</label>
                                        <select name="marque_id" id="marque" class="form-control selectpicker" data-live-search="true">
                                            <option value="">-- Choisir --</option>
                                            @forelse ($marques as $marq)
                                                <option value="{{$marq->id}}">{{$marq->nomM}}</option>
                                            @empty
                                                <option value="">Aucune ligne</option>
                                            @endforelse
                                        </select>
                                        @error('marque_id')
                                            <span class="text-sm text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="date_manufacture">Date de manufacture</label>
                                        <input type="date" name="date_manufacture" id="date_manufacture" value="{{ old('date_manufacture') }}" class="form-control">
                                        @error('date_manufacture')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="etat">État</label>
                                        <select name="etat" id="etat" class="form-control">
                                            <option value="">-- Choisir --</option>
                                            <option value="BON" {{ old('etat') == 'BON' ? 'selected' : '' }}>Bon etat</option>
                                            <option value="MOYEN" {{ old('etat') == 'MOYEN' ? 'selected' : '' }}>Moyen</option>
                                            <option value="MAUVAI" {{ old('etat') == 'MAUVAI' ? 'selected' : '' }}>Mauvaise Etat</option>
                                        </select>
                                        @error('etat')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>

                                <!-- Colonne de droite -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="modele">Modèle</label>
                                        <select name="modele_id" id="modele" class="form-control selectpicker" data-live-search="true" >
                                            <option value="">-- Choisir --</option>
                                            @forelse ($modeles as $mode)
                                                <option value="{{$mode->id}}">{{$mode->nomMod}}</option>
                                            @empty
                                                <option value="">Aucune ligne</option>
                                            @endforelse
                                        </select>
                                        @error('modele_id')
                                            <span class="text-sm text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="type">Type</label>
                                        <select name="type_id" id="type" class="form-control selectpicker" data-live-search="true">
                                            <option value="">-- Choisir --</option>
                                            @forelse ($types as $typ)
                                                <option value="{{$typ->id}}">{{$typ->nomT}}</option>
                                            @empty
                                                <option value="">Aucune ligne</option>
                                            @endforelse
                                        </select>
                                        @error('type_id')
                                            <span class="text-sm text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="couleur">Couleur</label>
                                        <input type="text" name="couleur" id="couleur" value="{{ old('couleur') }}" class="form-control" placeholder="Entrer la couleur">
                                        @error('couleur')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="provenance">Provenance</label>
                                        <input type="text" name="provenance" id="provenance" value="{{ old('provenance') }}" class="form-control" placeholder="Entrer la provenance">
                                        @error('provenance')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="observation">Observation</label>
                                        <input type="text" name="observation" id="observation" value="{{ old('observation') }}" class="form-control" placeholder="Entrer une observation">
                                        @error('observation')<span class="text-sm text-danger">{{ $message }}</span>@enderror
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




