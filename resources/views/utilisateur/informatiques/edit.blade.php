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
                            <div class="card-title m-0">Modifier le modele</div>
                        </div>
                        <hr>

                        <form action="{{ route('utilisateur.vehicules.update', $vehicule->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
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
                                    <label for="photo">Photo actuelle du véhicule</label><br>
                                    @if ($vehicule->photo)
                                        <img src="{{ asset('storage/' . $vehicule->photo) }}" alt="Photo du véhicule" width="150" class="img-thumbnail mb-2">
                                    @else
                                        <p>Aucune photo disponible</p>
                                    @endif
                                </div>

                                <div class="form-group">
                                    <label for="photo">Changer la photo du véhicule</label>
                                    <input type="file" name="photo" id="photo" class="form-control-file">
                                    @error('photo')
                                        <span class="text-sm text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                            <div class="row">
                                  <!-- Colonne de gauche -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="numero_chassis">N° Châssis</label>
                                            <input type="text" name="numero_chassis" id="numero_chassis"
                                                value="{{ old('numero_chassis', $vehicule->numero_chassis) }}"
                                                class="form-control" placeholder="Entrer le numéro de châssis">
                                            @error('numero_chassis')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="immatriculation">Immatriculation</label>
                                            <input type="text" name="immatriculation" id="immatriculation"
                                                value="{{ old('immatriculation', $vehicule->immatriculation) }}"
                                                class="form-control" placeholder="Entrer l'immatriculation">
                                            @error('immatriculation')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="marque">Marque</label>
                                            <select name="marque_id" id="marque" class="form-control selectpicker" data-live-search="true">
                                                <option value="">-- Choisir --</option>
                                                @foreach ($marques as $marq)
                                                    <option value="{{ $marq->id }}"
                                                        {{ old('marque_id', $vehicule->marque_id) == $marq->id ? 'selected' : '' }}>
                                                        {{ $marq->nomM }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('marque_id')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="date_manufacture">Date de manufacture</label>
                                            <input type="date" name="date_manufacture" id="date_manufacture"
                                                value="{{ old('date_manufacture', $vehicule->date_manufacture) }}"
                                                class="form-control">
                                            @error('date_manufacture')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="etat">État</label>
                                            <select name="etat" id="etat" class="form-control">
                                                <option value="">-- Choisir --</option>
                                                <option value="BON" {{ old('etat', $vehicule->etat) == 'BON' ? 'selected' : '' }}>Bon état</option>
                                                <option value="MOYEN" {{ old('etat', $vehicule->etat) == 'MOYEN' ? 'selected' : '' }}>Moyen</option>
                                                <option value="MAUVAI" {{ old('etat', $vehicule->etat) == 'MAUVAI' ? 'selected' : '' }}>Mauvais état</option>
                                            </select>
                                            @error('etat')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>

                                    <!-- Colonne de droite -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="modele">Modèle</label>
                                            <select name="modele_id" id="modele" class="form-control selectpicker" data-live-search="true">
                                                <option value="">-- Choisir --</option>
                                                @foreach ($modeles as $mode)
                                                    <option value="{{ $mode->id }}"
                                                        {{ old('modele_id', $vehicule->modele_id) == $mode->id ? 'selected' : '' }}>
                                                        {{ $mode->nomMod }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('modele_id')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="type">Type</label>
                                            <select name="type_id" id="type" class="form-control selectpicker" data-live-search="true">
                                                <option value="">-- Choisir --</option>
                                                @foreach ($types as $typ)
                                                    <option value="{{ $typ->id }}"
                                                        {{ old('type_id', $vehicule->type_id) == $typ->id ? 'selected' : '' }}>
                                                        {{ $typ->nomT }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('type_id')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="couleur">Couleur</label>
                                            <input type="text" name="couleur" id="couleur"
                                                value="{{ old('couleur', $vehicule->couleur) }}" class="form-control"
                                                placeholder="Entrer la couleur">
                                            @error('couleur')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="provenance">Provenance</label>
                                            <input type="text" name="provenance" id="provenance"
                                                value="{{ old('provenance', $vehicule->provenance) }}" class="form-control"
                                                placeholder="Entrer la provenance">
                                            @error('provenance')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="observation">Observation</label>
                                            <input type="text" name="observation" id="observation"
                                                value="{{ old('observation', $vehicule->observation) }}" class="form-control"
                                                placeholder="Entrer une observation">
                                            @error('observation')<span class="text-sm text-danger">{{ $message }}</span>@enderror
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
