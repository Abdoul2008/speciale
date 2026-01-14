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
                            <div class="card-title m-0">Modifier une arme</div>
                        </div>
                        <hr>

                        <form action="{{ route('utilisateur.armes.update', $arme->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label for="service">Service</label>
                                <input type="text" class="form-control" value="{{ $services->libelle }}" disabled>
                                <input type="hidden" name="service_id" value="{{ $services->id }}">
                                @error('service_id')
                                    <span class="text-sm text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="photo">Photo actuelle de l'arme</label><br>
                                @if ($arme->photo)
                                    <img src="{{ asset('storage/' . $arme->photo) }}" alt="Photo de l'arme" width="150" class="img-thumbnail mb-2">
                                @else
                                    <p>Aucune photo disponible</p>
                                @endif
                            </div>

                            <div class="form-group">
                                <label for="photo">Changer la photo de l'arme</label>
                                <input type="file" name="photo" id="photo" class="form-control-file">
                                @error('photo')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="numero_serie">N° Serie</label>
                                        <input type="text" name="numero_serie" id="numero_serie"
                                            value="{{ old('numero_serie', $arme->numero_serie) }}" class="form-control"
                                            placeholder="Entrer le numéro de série">
                                        @error('numero_serie')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="categorie">Catégorie</label>
                                        <select name="categorie_id" id="categorie" class="form-control selectpicker" data-live-search="true">
                                            <option value="">-- Choisir --</option>
                                            @foreach ($categories as $cat)
                                                <option value="{{ $cat->id }}"
                                                    {{ old('categorie_id', $arme->categorie_id) == $cat->id ? 'selected' : '' }}>
                                                    {{ $cat->nomCategorie }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('categorie_id')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="marque">Marque</label>
                                        <select name="marquearme_id" id="marque" class="form-control selectpicker" data-live-search="true">
                                            <option value="">-- Choisir --</option>
                                            @foreach ($marquearmes as $marquearme)
                                                <option value="{{ $marquearme->id }}"
                                                    {{ old('marquearme_id', $arme->marquearme_id) == $marquearme->id ? 'selected' : '' }}>
                                                    {{ $marquearme->nomMarquearme }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('marquearme_id')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="typearme">Type d'arme</label>
                                        <select name="typearme_id" id="typearme" class="form-control selectpicker" data-live-search="true">
                                            <option value="">-- Choisir --</option>
                                            @foreach ($typearmes as $typearme)
                                                <option value="{{ $typearme->id }}"
                                                    {{ old('typearme_id', $arme->typearme_id) == $typearme->id ? 'selected' : '' }}>
                                                    {{ $typearme->nomTypearme }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('typearme_id')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="calibre">Calibre</label>
                                        <select name="calibre_id" id="calibre_id" class="form-control selectpicker" data-live-search="true">
                                            <option value="">-- Choisir --</option>
                                            @foreach ($calibrearmes as $calibrearme)
                                                <option value="{{ $calibrearme->id }}"
                                                    {{ old('calibre_id', $arme->calibre_id) == $calibrearme->id ? 'selected' : '' }}>
                                                    {{ $calibrearme->nomCalibrearme }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('calibre_id')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="etat">État</label>
                                        <select name="etat" id="etat" class="form-control">
                                            <option value="">-- Choisir --</option>
                                            <option value="BON" {{ old('etat', $arme->etat) == 'BON' ? 'selected' : '' }}>Bon état</option>
                                            <option value="MOYEN" {{ old('etat', $arme->etat) == 'MOYEN' ? 'selected' : '' }}>Moyen</option>
                                            <option value="MAUVAI" {{ old('etat', $arme->etat) == 'MAUVAI' ? 'selected' : '' }}>Mauvais état</option>
                                        </select>
                                        @error('etat')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="couleur">Couleur</label>
                                        <input type="text" name="couleur" id="couleur"
                                            value="{{ old('couleur', $arme->couleur) }}" class="form-control"
                                            placeholder="Entrer la couleur">
                                        @error('couleur')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="provenance">Provenance</label>
                                        <input type="text" name="provenance" id="provenance"
                                            value="{{ old('provenance', $arme->provenance) }}" class="form-control"
                                            placeholder="Entrer la provenance">
                                        @error('provenance')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="date_creation">Date de création</label>
                                        <input type="date" name="date_creation" id="date_creation"
                                            value="{{ old('date_creation', $arme->date_creation) }}" class="form-control">
                                        @error('date_creation')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="observation">Observation</label>
                                        <input type="text" name="observation" id="observation"
                                            value="{{ old('observation', $arme->observation) }}" class="form-control"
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
