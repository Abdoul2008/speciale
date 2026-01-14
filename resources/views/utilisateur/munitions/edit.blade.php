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
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Modifier la munition</div>
                        </div>
                        <hr>

                        <form action="{{ route('utilisateur.munitions.update', $munition->id) }}" method="POST">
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
                            <div class="row">
                                <!-- Colonne gauche -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="cat_munition">Catégorie de munition</label>
                                        <input type="text" name="cat_munition" id="cat_munition" value="{{ old('cat_munition', $munition->cat_munition) }}" class="form-control">
                                        @error('cat_munition') <span class="text-sm text-danger">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="lot_fabrication">Lot de fabrication</label>
                                        <input type="date" name="lot_fabrication" id="lot_fabrication" value="{{ old('lot_fabrication', $munition->lot_fabrication) }}" class="form-control">
                                        @error('lot_fabrication') <span class="text-sm text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="observe_numition">Observation</label>
                                        <input type="text" name="observe_numition" id="observe_numition" class="form-control" value="{{ old('observe_numition', $munition->observe_numition) }}">
                                        @error('observe_numition') <span class="text-sm text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    {{-- <div class="form-group">
                                        <label for="service_id">Service</label>
                                        <select name="service_id" id="service_id" class="form-control selectpicker" data-live-search="true">
                                            <option value="">-- Choisir --</option>
                                            @foreach ($services as $serv)
                                                <option value="{{ $serv->id }}" {{ old('service_id', $munition->service_id) == $serv->id ? 'selected' : '' }}>
                                                    {{ $serv->libelle }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('service_id') <span class="text-sm text-danger">{{ $message }}</span> @enderror
                                    </div> --}}
                                </div>

                                <!-- Colonne droite -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="calibre_id">Calibre</label>
                                        <select name="calibre_id" id="calibre_id" class="form-control selectpicker" data-live-search="true">
                                            <option value="">-- Choisir --</option>
                                            @foreach ($calibres as $calibre)
                                                <option value="{{ $calibre->id }}" {{ old('calibre_id', $munition->calibre_id) == $calibre->id ? 'selected' : '' }}>
                                                    {{ $calibre->nomCalibrearme }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('calibre_id') <span class="text-sm text-danger">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="marquearme_id">Marque d'arme</label>
                                        <select name="marquearme_id" id="marquearme_id" class="form-control selectpicker" data-live-search="true">
                                            <option value="">-- Choisir --</option>
                                            @foreach ($marquearmes as $marque)
                                                <option value="{{ $marque->id }}" {{ old('marquearme_id', $munition->marquearme_id) == $marque->id ? 'selected' : '' }}>
                                                    {{ $marque->nomMarquearme }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('marquearme_id') <span class="text-sm text-danger">{{ $message }}</span> @enderror
                                    </div>

                                    {{-- <div class="form-group">
                                        <label for="autre">Autre</label>
                                        <input type="text" name="autre" id="autre" class="form-control" value="{{ old('autre', $munition->autre) }}">
                                        @error('autre') <span class="text-sm text-danger">{{ $message }}</span> @enderror
                                    </div> --}}
                                </div>
                            </div>

                            <div class="text-right py-2">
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
