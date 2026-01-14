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
                            <div class="card-title m-0">Modifier le conducteur</div>
                        </div>
                        <hr>

                        <form action="{{ route('utilisateur.conducteurs.update', $conducteur->id) }}" method="POST">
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
                                                <option value="{{ $serv->id }}" {{ old('service_id', $conducteur->service_id) == $serv->id ? 'selected' : '' }}>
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

                                    <!-- Inco conducteur -->
                                    <div class="form-group">
                                        <label for="inco_conduc">N° Inco conducteur</label>
                                        <input type="text" name="inco_conduc" id="inco_conduc"
                                            value="{{ old('inco_conduc', $conducteur->inco_conduc) }}"
                                            class="form-control" placeholder="Entrer le numéro inco">
                                        @error('inco_conduc')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <!-- Nom -->
                                    <div class="form-group">
                                        <label for="nom_conduc">Nom</label>
                                        <input type="text" name="nom_conduc" id="nom_conduc"
                                            value="{{ old('nom_conduc', $conducteur->nom_conduc) }}"
                                            class="form-control" placeholder="Entrer le nom du conducteur">
                                        @error('nom_conduc')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <!-- Prénom -->
                                    <div class="form-group">
                                        <label for="prenom_conduc">Prénom</label>
                                        <input type="text" name="prenom_conduc" id="prenom_conduc"
                                            value="{{ old('prenom_conduc', $conducteur->prenom_conduc) }}"
                                            class="form-control" placeholder="Entrer le prénom du conducteur">
                                        @error('prenom_conduc')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>

                                <!-- Colonne de droite -->
                                <div class="col-md-6">
                                    <!-- Grade -->
                                    <div class="form-group">
                                        <label for="grade">Grade</label>
                                        <select name="grade_id" id="grade" class="form-control selectpicker" data-live-search="true">
                                            <option value="">-- Choisir --</option>
                                            @forelse ($grades as $grad)
                                                <option value="{{ $grad->id }}" {{ old('grade_id', $conducteur->grade_id) == $grad->id ? 'selected' : '' }}>
                                                    {{ $grad->libelleGrade }}
                                                </option>
                                            @empty
                                                <option value="">Aucune ligne</option>
                                            @endforelse
                                        </select>
                                        @error('grade_id')
                                            <span class="text-sm text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Type de permis -->
                                    <div class="form-group">
                                        <label for="permi">Type de permis</label>
                                        <select name="permi_id" id="permi" class="form-control selectpicker" data-live-search="true">
                                            <option value="">-- Choisir --</option>
                                            @forelse ($permis as $perm)
                                                <option value="{{ $perm->id }}" {{ old('permi_id', $conducteur->permi_id) == $perm->id ? 'selected' : '' }}>
                                                    {{ $perm->nomPermi }}
                                                </option>
                                            @empty
                                                <option value="">Aucune ligne</option>
                                            @endforelse
                                        </select>
                                        @error('permi_id')
                                            <span class="text-sm text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Observation -->
                                    <div class="form-group">
                                        <label for="observe_conduc">Observation</label>
                                        <input type="text" name="observe_conduc" id="observe_conduc"
                                            value="{{ old('observe_conduc', $conducteur->observe_conduc) }}"
                                            class="form-control" placeholder="Entrer une observation">
                                        @error('observe_conduc')<span class="text-sm text-danger">{{ $message }}</span>@enderror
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
