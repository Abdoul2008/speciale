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
                            <div class="card-title m-0">Modifier l'affectation</div>
                        </div>
                        <hr>

                        <form action="{{ route('utilisateur.affectations.update', $affectation->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <!-- Colonne de gauche -->
                                <div class="col-md-6">
                                    <!-- Service -->
                                    <div class="form-group">
                                        <label for="service">Service</label>
                                        <select name="service_id" id="service" class="form-control selectpicker" data-live-search="true">
                                            <option value="">-- Choisir --</option>
                                            @forelse ($services as $serv)
                                                <option value="{{ $serv->id }}" {{ old('service_id', $affectation->service_id) == $serv->id ? 'selected' : '' }}>
                                                    {{ $serv->libelle }}
                                                </option>
                                            @empty
                                                <option value="">Aucune ligne</option>
                                            @endforelse
                                        </select>
                                        @error('service_id')
                                            <span class="text-sm text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="vehicule">N° Chassis <span class="text-muted">(Vous pouvez en sélectionner plusieurs)</span></label>
                                        <select name="vehicule_id[]" id="vehicule" class="form-control selectpicker" data-live-search="true" multiple>
                                            @forelse ($vehicules as $vehicul)
                                                <option value="{{ $vehicul->id }}"
                                                    {{ $affectation->vehicules->pluck('id')->contains($vehicul->id) ? 'selected' : '' }}>
                                                    {{ $vehicul->numero_chassis }} - {{ $vehicul->immatriculation }}
                                                </option>
                                            @empty
                                                <option value="">Aucune ligne</option>
                                            @endforelse
                                        </select>
                                        @error('vehicule_id')
                                            <span class="text-sm text-danger">{{ $message }}</span>
                                        @enderror
                                        @error('vehicule_id.*')
                                            <span class="text-sm text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Colonne de droite -->
                                <div class="col-md-6">

                                    <!-- Date -->
                                    <div class="form-group">
                                        <label for="date_affect">Date d'affectation</label>
                                        <input type="text" name="date_affect" id="date_affect"
                                            value="{{ old('date_affect', $affectation->date_affect) }}"
                                            class="form-control" placeholder="Entrer la date d'affectation">
                                        @error('date_affect')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <!-- Observation -->
                                    <div class="form-group">
                                        <label for="observe_affect">Observation</label>
                                        <input type="text" name="observe_affect" id="observe_affect"
                                            value="{{ old('observe_affect', $affectation->observe_affect) }}"
                                            class="form-control" placeholder="Entrer une observation">
                                        @error('observe_affect')<span class="text-sm text-danger">{{ $message }}</span>@enderror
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
