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
                        <h5 class="card-title mb-3">Ajouter un chargeur</h5>

                        <form action="{{ route('utilisateur.chargeurs.store') }}" method="POST">
                            @csrf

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

                                    <div class="form-group">
                                        <label for="materiau">Matériau chargeur</label>
                                        <select name="materiau" id="materiau" class="form-control">
                                            <option value="">-- Choisir --</option>
                                            <option value="Métal" {{ old('materiau') == 'Métal' ? 'selected' : '' }}>Métal</option>
                                            <option value="Polymère" {{ old('materiau') == 'Polymère' ? 'selected' : '' }}>Polymère</option>
                                            <option value="Hybride" {{ old('materiau') == 'Hybride' ? 'selected' : '' }}>Hybride</option>
                                        </select>
                                        @error('materiau')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="capacite">Contenance Chargeur</label>
                                        <input type="number" name="capacite" id="capacite" class="form-control" value="{{ old('capacite') }}" placeholder="Ex: 30">
                                        @error('capacite')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="quant_chargeur">Quantite Chargeur</label>
                                        <input type="number" name="quant_chargeur" id="quant_chargeur" class="form-control" value="{{ old('quant_chargeur') }}" placeholder="Ex: nombre de chargeur">
                                        @error('quant_chargeur')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="etat">État</label>
                                        <select name="etat" id="etat" class="form-control">
                                            <option value="">-- Choisir --</option>
                                            <option value="Neuf" {{ old('etat') == 'Neuf' ? 'selected' : '' }}>Neuf</option>
                                            <option value="USAGE" {{ old('etat') == 'USAGE' ? 'selected' : '' }}>Usagé</option>
                                            <option value="MAUVAI" {{ old('etat') == 'MAUVAI' ? 'selected' : '' }}>Mauvaise Etat</option>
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
                                                <option value="{{ $calibre->id }}" {{ old('calibre_id') == $calibre->id ? 'selected' : '' }}>
                                                    {{ $calibre->nomCalibrearme }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('calibre_id')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="date_aqui">Date d'acquisition</label>
                                        <input type="date" name="date_aqui" id="date_aqui" 
                                               value="{{ old('date_aqui', date('Y-m-d')) }}" class="form-control">
                                        @error('date_aqui')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="observe_chargeur">Observation</label>
                                        <input type="text" name="observe_chargeur" id="observe_chargeur" class="form-control" value="{{ old('observe_chargeur') }}">
                                        @error('observe_chargeur')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>

                                </div>
                            </div>

                            <div class="form-group text-right">
                                <button type="submit" class="btn btn-primary">Enregistrer</button>
                            </div>

                        </form>
                    </div>
                </div>
                <div class="table-responsive">
                            <table id="permissionsTable" class=" display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">Materiau chargeur</th>
                                        <th scope="col">Contenance </th>
                                        <th scope="col">Calibre chargeur</th>
                                        <th scope="col">Quantite chargeur</th>
                                        <th scope="col">Etat</th>
                                        <th scope="col">Date d'aquisition </th>
                                        <th scope="col">Observation</th>
                                        <th scope="col">Créé par</th>
                                        @can('action Chargeurs')
                                        <th scope="col">Actions</th>
                                        @endcan
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($chargeurs as $chargeur)
                                    <tr> 
                                        <td>{{ $chargeur->materiau }}</td>
                                        <td>{{ $chargeur->capacite }}</td>
                                        <td>{{ $chargeur->calibre->nomCalibrearme ?? 'N/A'}}</td>
                                        <td>{{ $chargeur->quant_chargeur }}</td>
                                        <td>{{ $chargeur->etat }}</td>
                                        <td>{{ $chargeur->date_aqui }}</td>
                                        <td>{{ $chargeur->observe_chargeur ?? 'N/A'}}</td>
                                        <td>{{ $chargeur->creator?->name ?? 'N/A' }}</td>
                                        <td>
                                            @can('action Chargeurs')
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenuButton{{ $chargeur->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-sm" aria-labelledby="dropdownMenuButton{{ $chargeur->id }}">
                                                    @can('modifier Chargeurs')
                                                    <a class="dropdown-item text-warning" href="{{ route('utilisateur.chargeurs.edit', $chargeur->id) }}">
                                                        <i class="fas fa-edit"></i>
                                                    </a>  
                                                    @endcan
                                                    @can('show Chargeurs')
                                                    <a  class="dropdown-item text-success"
                                                        href="{{route('utilisateur.chargeurs.show', $chargeur->id)}}"> <i
                                                            class="fa fa-eye"></i></a>
                                                    @endcan
                                                    @can('supprimer Chargeurs')
                                                    <form action="{{ route('utilisateur.chargeurs.destroy', $chargeur->id) }}" method="POST" onsubmit="return confirmDelete(event);" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </form>
                                                    @endcan
                                                </div>
                                            </div>
                                            @endcan
                                        </td>                                        
                                        
                                        
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
            </div>
        </div>
    </div>
</div>

@endsection
