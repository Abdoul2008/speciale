@extends('index')
@section('content')

<div class="content-wrapper">
    <div class="container-fluid">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <div class="d-flex justify-content-between mb-3">
                            <h5 class="card-title m-0">Modifier le matériel de transmission</h5>
                        </div>
                        <hr>

                        <form action="{{ route('utilisateur.transmissions.update', $transmission->id) }}"
                              method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <!-- SERVICE -->
                            <div class="form-group">
                                <label for="service">Service</label>
                                <select name="service_id" id="service" class="form-control selectpicker" data-live-search="true">
                                    <option value="">-- Choisir --</option>
                                    @foreach ($services as $service)
                                        <option value="{{ $service->id }}" {{ old('service_id', $transmission->service_id) == $service->id ? 'selected' : '' }}>
                                            {{ $service->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('service_id')
                                    <span class="text-sm text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- PHOTO -->
                            <div class="form-group">
                                <label>Photo matériel</label>
                                <input type="file" name="photo" class="form-control-file">

                                @if($transmission->photo)
                                    <small class="d-block mt-2">
                                        <img src="{{ asset('storage/'.$transmission->photo) }}"
                                             width="100">
                                    </small>
                                @endif
                            </div>

                            <div class="row">
                                <!-- GAUCHE -->
                                <div class="col-md-6">

                                    <div class="form-group">
                                        <label>N° série</label>
                                        <input type="text" name="numero_serie"
                                               class="form-control"
                                               value="{{ old('numero_serie', $transmission->numero_serie) }}">
                                    </div>

                                    <div class="form-group">
                                        <label>Désignation</label>
                                        <input type="text" name="designation"
                                               class="form-control"
                                               value="{{ old('designation', $transmission->designation) }}">
                                    </div>

                                    <div class="form-group">
                                        <label>Marque</label>
                                        <input type="text" name="marque"
                                               class="form-control"
                                               value="{{ old('marque', $transmission->marque) }}">
                                    </div>

                                    <div class="form-group">
                                        <label>Modèle</label>
                                        <input type="text" name="modele"
                                               class="form-control"
                                               value="{{ old('modele', $transmission->modele) }}">
                                    </div>

                                    <div class="form-group">
                                        <label>Type de transmission</label>
                                        <select name="type_transmission_id" class="form-control selectpicker" data-live-search="true">
                                            <option value="">-- Choisir --</option>
                                            @foreach($typeTransmissions as $type)
                                                <option value="{{ $type->id }}"
                                                    {{ old('type_transmission_id', $transmission->type_transmission_id) == $type->id ? 'selected' : '' }}>
                                                    {{ $type->nomtype }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Date d'acquisition</label>
                                        <input type="date" name="date_acquisition"
                                               class="form-control"
                                               value="{{ old('date_acquisition', $transmission->date_acquisition) }}">
                                    </div>

                                </div>

                                <!-- DROITE -->
                                <div class="col-md-6">

                                    <div class="form-group">
                                        <label>État</label>
                                        <select name="etat" class="form-control">
                                            <option value="">-- Choisir --</option>
                                            @foreach(['BON','MOYEN','MAUVAIS'] as $etat)
                                                <option value="{{ $etat }}"
                                                    {{ old('etat', $transmission->etat) == $etat ? 'selected' : '' }}>
                                                    {{ ucfirst(strtolower($etat)) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Couleur</label>
                                        <input type="text" name="couleur"
                                               class="form-control"
                                               value="{{ old('couleur', $transmission->couleur) }}">
                                    </div>

                                    <div class="form-group">
                                        <label>Provenance</label>
                                        <input type="text" name="provenance"
                                               class="form-control"
                                               value="{{ old('provenance', $transmission->provenance) }}">
                                    </div>

                                    <div class="form-group">
                                        <label>Observation</label>
                                        <textarea name="observation" class="form-control"
                                                  rows="3">{{ old('observation', $transmission->observation) }}</textarea>
                                    </div>

                                </div>
                            </div>

                            <div class="form-group text-right mt-3">
                                <a href="{{ route('utilisateur.transmissions.index') }}" class="btn btn-secondary">Annuler</a>
                                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
