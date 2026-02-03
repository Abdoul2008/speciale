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
                            <div class="card-title m-0">Créer un Matériel de Transmission</div>
                        </div>
                        <hr>

                        <form action="{{ route('utilisateur.transmissions.store') }}" method="POST"  enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="service">Service</label>
                                <input type="text" class="form-control" value="{{ $services->libelle }}" disabled>
                                <input type="hidden" name="service_id" value="{{ $services->id }}">
                                @error('service_id')
                                    <span class="text-sm text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="photo">Photo Matériel</label>
                                <input type="file" name="photo" id="photo" class="form-control-file">
                                @error('photo')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                            </div>

                            <div class="row">
                                <!-- Colonne de gauche -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="numero_serie">N° Série</label>
                                        <input type="text" name="numero_serie" id="numero_serie" value="{{ old('numero_serie') }}" class="form-control" placeholder="Entrer le numéro de série">
                                        @error('numero_serie')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="designation">Désignation</label>
                                        <input type="text" name="designation" id="designation" value="{{ old('designation') }}" class="form-control" placeholder="Entrer la désignation">
                                        @error('designation')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="marque">Marque</label>
                                        <input type="text" name="marque" id="marque" value="{{ old('marque') }}" class="form-control" placeholder="Entrer la marque">
                                        @error('marque')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="modele">Modèle</label>
                                        <input type="text" name="modele" id="modele" value="{{ old('modele') }}" class="form-control" placeholder="Entrer le modèle">
                                        @error('modele')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="type_transmission_id">Type de Transmission</label>
                                        <select name="type_transmission_id" id="type_transmission_id" class="form-control selectpicker" data-live-search="true">
                                            <option value="">-- Choisir --</option>
                                            @forelse ($typeTransmissions as $type)
                                                <option value="{{$type->id}}">{{$type->nomtype}}</option>
                                            @empty
                                                <option value="">Aucune ligne</option>
                                            @endforelse
                                        </select>
                                        @error('type_transmission_id')
                                            <span class="text-sm text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="date_acquisition">Date d'Acquisition</label>
                                        <input type="date" name="date_acquisition" id="date_acquisition"
                                               value="{{ old('date_acquisition', date('Y-m-d')) }}" class="form-control">
                                        @error('date_acquisition')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Colonne de droite -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="etat">État</label>
                                        <select name="etat" id="etat" class="form-control">
                                            <option value="">-- Choisir --</option>
                                            <option value="BON" {{ old('etat') == 'BON' ? 'selected' : '' }}>Bon état</option>
                                            <option value="MOYEN" {{ old('etat') == 'MOYEN' ? 'selected' : '' }}>Moyen</option>
                                            <option value="MAUVAIS" {{ old('etat') == 'MAUVAIS' ? 'selected' : '' }}>Mauvais État</option>
                                        </select>
                                        @error('etat')<span class="text-sm text-danger">{{ $message }}</span>@enderror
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
                                        <textarea name="observation" id="observation" class="form-control"
                                                  placeholder="Ajouter une observation">{{ old('observation') }}</textarea>
                                        @error('observation')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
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
