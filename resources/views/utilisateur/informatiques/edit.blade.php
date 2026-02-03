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
                            <h5 class="card-title m-0">Modifier le matériel informatique</h5>
                        </div>
                        <hr>

                        <form action="{{ route('utilisateur.informatiques.update', $informatique->id) }}"
                              method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <!-- SERVICE -->
                            <div class="form-group">
                                <label for="service">Service</label>
                                <select name="service_id" id="service" class="form-control selectpicker" data-live-search="true">
                                    <option value="">-- Choisir --</option>
                                    @foreach ($services as $service)
                                        <option value="{{ $service->id }}" {{ old('service_id', $informatique->service_id) == $service->id ? 'selected' : '' }}>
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
                                <input type="file" name="photoinfo" class="form-control-file">

                                @if($informatique->photoinfo)
                                    <small class="d-block mt-2">
                                        <img src="{{ asset('storage/'.$informatique->photoinfo) }}"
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
                                               value="{{ old('numero_serie', $informatique->numero_serie) }}">
                                    </div>

                                    <div class="form-group">
                                        <label>Marque du matériel</label>
                                        <input type="text" name="designation"
                                               class="form-control"
                                               value="{{ old('designation', $informatique->designation) }}">
                                    </div>

                                    <div class="form-group">
                                        <label>Type matériel</label>
                                        <select name="type_info_id" class="form-control selectpicker" data-live-search="true">
                                            <option value="">-- Choisir --</option>
                                            @foreach($typeinfos as $typeinfo)
                                                <option value="{{ $typeinfo->id }}"
                                                    {{ old('type_info_id', $informatique->type_info_id) == $typeinfo->id ? 'selected' : '' }}>
                                                    {{ $typeinfo->nomtypeinfo }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Date</label>
                                        <input type="date" name="dateinfo"
                                               class="form-control"
                                               value="{{ old('dateinfo', $informatique->dateinfo) }}">
                                    </div>

                                </div>

                                <!-- DROITE -->
                                <div class="col-md-6">

                                    <div class="form-group">
                                        <label>État</label>
                                        <select name="etat" class="form-control">
                                            <option value="">-- Choisir --</option>
                                            @foreach(['BON','MOYEN','MAUVAI'] as $etat)
                                                <option value="{{ $etat }}"
                                                    {{ old('etat', $informatique->etat) == $etat ? 'selected' : '' }}>
                                                    {{ ucfirst(strtolower($etat)) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Couleur</label>
                                        <input type="text" name="couleur"
                                               class="form-control"
                                               value="{{ old('couleur', $informatique->couleur) }}">
                                    </div>

                                    <div class="form-group">
                                        <label>Provenance</label>
                                        <input type="text" name="provenance"
                                               class="form-control"
                                               value="{{ old('provenance', $informatique->provenance) }}">
                                    </div>

                                    <div class="form-group">
                                        <label>Observation</label>
                                        <textarea name="observation"
                                                  class="form-control">{{ old('observation', $informatique->observation) }}</textarea>
                                    </div>

                                </div>
                            </div>

                            <div class="text-right mt-3">
                                <button class="btn btn-success">Mettre à jour</button>
                                <a href="{{ route('utilisateur.informatiques.index') }}"
                                   class="btn btn-secondary">Annuler</a>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

