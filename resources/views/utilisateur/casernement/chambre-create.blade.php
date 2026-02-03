@extends('index')
@section('content')

<div class="content-wrapper">
    <div class="container-fluid">
        @if(session('success'))
            <div id="success-message" style="background-color: green; color: white; padding: 10px; border-radius: 5px;">
                {{ session('success') }}
            </div>
        @endif

        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Créer une Chambre</div>
                            <a href="{{ route('utilisateur.casernement.chambres.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fa fa-arrow-left"></i> Retour
                            </a>
                        </div>
                        <hr>

                        <form action="{{ route('utilisateur.casernement.chambres.store') }}" method="POST">
                            @csrf

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="batiment_id">Bâtiment <span class="text-danger">*</span></label>
                                        <select name="batiment_id" id="batiment_id" class="form-control selectpicker" data-live-search="true" required>
                                            <option value="">-- Choisir un bâtiment --</option>
                                            @foreach($batiments as $bat)
                                                <option value="{{ $bat->id }}" {{ old('batiment_id', request('batiment_id')) == $bat->id ? 'selected' : '' }}>
                                                    {{ $bat->code }} - {{ $bat->nom }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('batiment_id')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="numero">Numéro de Chambre <span class="text-danger">*</span></label>
                                        <input type="text" name="numero" id="numero" value="{{ old('numero') }}" class="form-control" placeholder="Ex: 101" required>
                                        @error('numero')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="etage">Étage <span class="text-danger">*</span></label>
                                        <input type="number" name="etage" id="etage" value="{{ old('etage', 0) }}" class="form-control" min="0" required>
                                        @error('etage')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="capacite">Capacité <span class="text-danger">*</span></label>
                                        <input type="number" name="capacite" id="capacite" value="{{ old('capacite', 1) }}" class="form-control" min="1" required>
                                        @error('capacite')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="type">Type de Chambre <span class="text-danger">*</span></label>
                                        <select name="type" id="type" class="form-control" required>
                                            <option value="">-- Choisir --</option>
                                            <option value="simple" {{ old('type') == 'simple' ? 'selected' : '' }}>Simple</option>
                                            <option value="double" {{ old('type') == 'double' ? 'selected' : '' }}>Double</option>
                                            <option value="triple" {{ old('type') == 'triple' ? 'selected' : '' }}>Triple</option>
                                            <option value="dortoir" {{ old('type') == 'dortoir' ? 'selected' : '' }}>Dortoir</option>
                                            <option value="bureau" {{ old('type') == 'bureau' ? 'selected' : '' }}>Bureau</option>
                                            <option value="salle_reunion" {{ old('type') == 'salle_reunion' ? 'selected' : '' }}>Salle de Réunion</option>
                                        </select>
                                        @error('type')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="superficie">Superficie (m²)</label>
                                        <input type="number" step="0.01" name="superficie" id="superficie" value="{{ old('superficie') }}" class="form-control">
                                        @error('superficie')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Équipements</label>
                                        <div class="form-check">
                                            <input type="checkbox" name="avec_sanitaire" id="avec_sanitaire" class="form-check-input" value="1" {{ old('avec_sanitaire') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="avec_sanitaire">Avec Sanitaire</label>
                                        </div>
                                        <div class="form-check">
                                            <input type="checkbox" name="avec_climatisation" id="avec_climatisation" class="form-check-input" value="1" {{ old('avec_climatisation') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="avec_climatisation">Avec Climatisation</label>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="equipements">Autres Équipements</label>
                                        <textarea name="equipements" id="equipements" class="form-control" rows="3" placeholder="Armoire, Bureau, Chaises...">{{ old('equipements') }}</textarea>
                                        @error('equipements')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="observations">Observations</label>
                                        <textarea name="observations" id="observations" class="form-control" rows="3">{{ old('observations') }}</textarea>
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
        $('#success-message').fadeOut('slow');
    }, 3000);
</script>

@endsection
