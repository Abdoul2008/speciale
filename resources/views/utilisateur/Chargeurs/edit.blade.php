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

        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Modifier le chargeur</h5>

                        <form action="{{ route('utilisateur.chargeurs.update', $chargeur->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <!-- Service (affiché en lecture seule) -->
                            <div class="form-group">
                                <label for="service">Service</label>
                                <input type="text" class="form-control" value="{{ $chargeur->service->libelle ?? 'N/A' }}" disabled>
                                <input type="hidden" name="service_id" value="{{ $chargeur->service_id }}">

                                @error('service_id')
                                    <span class="text-sm text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="row">
                                <!-- Colonne de gauche -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="materiau">Matériau chargeur</label>
                                        <select name="materiau" id="materiau" class="form-control">
                                            <option value="">-- Choisir --</option>
                                            <option value="Métal" {{ old('materiau', $chargeur->materiau) == 'Métal' ? 'selected' : '' }}>Métal</option>
                                            <option value="Polymère" {{ old('materiau', $chargeur->materiau) == 'Polymère' ? 'selected' : '' }}>Polymère</option>
                                            <option value="Hybride" {{ old('materiau', $chargeur->materiau) == 'Hybride' ? 'selected' : '' }}>Hybride</option>
                                        </select>
                                        @error('materiau')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="capacite">Contenance Chargeur</label>
                                        <input type="number" name="capacite" id="capacite" class="form-control" value="{{ old('capacite', $chargeur->capacite) }}" placeholder="Ex: 30">
                                        @error('capacite')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="quant_chargeur">Quantité Chargeur</label>
                                        <input type="number" name="quant_chargeur" id="quant_chargeur" class="form-control" value="{{ old('quant_chargeur', $chargeur->quant_chargeur) }}" placeholder="Ex: 30">
                                        @error('quant_chargeur')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="etat">État</label>
                                        <select name="etat" id="etat" class="form-control">
                                            <option value="">-- Choisir --</option>
                                            <option value="Neuf" {{ old('etat', $chargeur->etat) == 'Neuf' ? 'selected' : '' }}>Neuf</option>
                                            <option value="USAGE" {{ old('etat', $chargeur->etat) == 'USAGE' ? 'selected' : '' }}>Usagé</option>
                                            <option value="MAUVAI" {{ old('etat', $chargeur->etat) == 'MAUVAI' ? 'selected' : '' }}>Mauvais état</option>
                                        </select>
                                        @error('etat')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>

                                <!-- Colonne de droite -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="calibre_id">Calibre</label>
                                        <select name="calibre_id" id="calibre_id" class="form-control selectpicker" data-live-search="true">
                                            <option value="">-- Choisir --</option>
                                            @foreach($calibres as $calibre)
                                                <option value="{{ $calibre->id }}" {{ old('calibre_id', $chargeur->calibre_id) == $calibre->id ? 'selected' : '' }}>
                                                    {{ $calibre->nomCalibrearme }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('calibre_id')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="date_aqui">Date d'acquisition</label>
                                        <input type="date" name="date_aqui" id="date_aqui" class="form-control" value="{{ old('date_aqui', $chargeur->date_aqui) }}">
                                        @error('date_aqui')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="observe_chargeur">Observation</label>
                                        <input type="text" name="observe_chargeur" id="observe_chargeur" class="form-control" value="{{ old('observe_chargeur', $chargeur->observe_chargeur) }}">
                                        @error('observe_chargeur')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group text-right">
                                <button type="submit" class="btn btn-success">Mettre à jour</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
