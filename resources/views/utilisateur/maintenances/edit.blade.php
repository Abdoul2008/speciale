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
                            <div class="card-title m-0">Modifier la maintenance</div>
                        </div>
                        <hr>

                        <form action="{{ route('utilisateur.maintenances.update', $maintenance->id) }}" method="POST">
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
                                <!-- Colonne de gauche -->
                                <div class="col-md-6">
                                    <!-- Champ de sélection du véhicule -->
                                <div class="form-group" id="vehicule_select_container" style="{{ $maintenance->vehicule_id ? '' : 'display: none;' }}">
                                    <label for="vehicule">N° Châssis</label>
                                    <select name="vehicule_id" id="vehicule" class="form-control selectpicker" data-live-search="true">
                                        <option value="">-- Choisir --</option>
                                        @forelse ($vehicules as $vehic)
                                            <option value="{{ $vehic->id }}" {{ $maintenance->vehicule_id == $vehic->id ? 'selected' : '' }}>
                                                {{ $vehic->numero_chassis }}
                                            </option>
                                        @empty
                                            <option value="">Aucune ligne</option>
                                        @endforelse
                                    </select>
                                    @error('vehicule_id')
                                        <span class="text-sm text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Boutons de bascule -->
                                <div class="mb-2">
                                    <button type="button" class="btn btn-sm btn-warning {{ $maintenance->vehicule_id ? '' : 'd-none' }}" id="btn_manual">Saisir manuellement</button>
                                    <button type="button" class="btn btn-sm btn-secondary {{ $maintenance->vehicule_id ? 'd-none' : '' }}" id="btn_select">Choisir depuis la liste</button>
                                </div>

                                <!-- Champs manuels -->
                                <div id="manual_fields" style="{{ $maintenance->vehicule_id ? 'display: none;' : '' }}">
                                    <div class="form-group">
                                        <label for="chassis_maint">N° Châssis</label>
                                        <input type="text" name="chassis_maint" id="chassis_maint"
                                            value="{{ old('chassis_maint', $maintenance->chassis_maint) }}"
                                            class="form-control" placeholder="Entrer le numéro de châssis">
                                        @error('chassis_maint')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="immat_maint">Immatriculation</label>
                                        <input type="text" name="immat_maint" id="immat_maint"
                                            value="{{ old('immat_maint', $maintenance->immat_maint) }}"
                                            class="form-control" placeholder="Entrer l'immatriculation">
                                        @error('immat_maint')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>

                                    <div class="form-group">
                                        <label for="date_maint">Date d'arriver</label>
                                        <input type="date" name="date_maint" id="date_maint" value="{{ old('date_maint', $maintenance->date_maint) }}" class="form-control">
                                        @error('date_maint')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>

                                <!-- Colonne de droite -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="inco">N° Inco Maintenancier</label>
                                        <input type="text" name="inco" id="inco" value="{{ old('inco', $maintenance->inco) }}" class="form-control" placeholder="Entrer l'inco">
                                        @error('inco')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="panne">Panne détectée</label>
                                        <input type="text" name="panne" id="panne" value="{{ old('panne', $maintenance->panne) }}" class="form-control" placeholder="Entrer la panne détectée à l'arrivée">
                                        @error('panne')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="observe_maint">Observation</label>
                                        <input type="text" name="observe_maint" id="observe_maint" value="{{ old('observe_maint', $maintenance->observe_maint) }}" class="form-control" placeholder="Entrer une observation">
                                        @error('observe_maint')<span class="text-sm text-danger">{{ $message }}</span>@enderror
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
