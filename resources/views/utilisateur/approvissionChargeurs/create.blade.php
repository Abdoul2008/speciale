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
                            <div class="card-title m-0">Approvisionnement Chargeur</div>
                        </div>
                        <hr>
                        <form action="{{ route('utilisateur.chargeurs.approvisionner.store') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="chargeur_id">Choisir une Categorie chargeur</label>
                                <select name="chargeur_id" class="form-control selectpicker" data-live-search="true" required>
                                    <option value="">-- Sélectionner --</option>
                                    @foreach($chargeurs as $chargeur)
                                        <option value="{{ $chargeur->id }}">
                                            {{ $chargeur->materiau }} | capt: {{ $chargeur->capacite }} | Stock: {{ $chargeur->quant_chargeur }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="quant_approv">Quantité à ajouter</label>
                                <input type="number" name="quant_approv" class="form-control" required>
                                @error('quant_approv') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                        <label for="date_approv">Date Approvisionnement</label>
                                        <input type="date" name="date_approv" id="date_approv" 
                                               value="{{ old('date_approv', date('Y-m-d')) }}" class="form-control">
                                        @error('date_approv')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                            <div class="form-group">
                                <label for="obs_approv">Observation</label>
                                <textarea name="obs_approv" class="form-control" placeholder="Obs_approv optionnelle"></textarea>
                            </div>

                            <div class="text-right">
                                <button type="submit" class="btn btn-success">➕ Approvisionner</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                        @can('créer Munitions')
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Tableaux des Approvisionnements Chargeurs</div>
                        </div>  
                        @endcan
                        <div class="table-responsive">
                            <table id="permissionsTable" class=" display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">Calibre</th>
                                        <th scope="col">Quantite Approvisionner</th>
                                        <th scope="col">Date d'approvisionnement </th>
                                        <th scope="col">Observation</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($approve_chargeur as $approve_chargeurs)
                                    <tr>
                                        <td>{{ $approve_chargeurs->chargeur->calibre->nomCalibrearme ?? 'N/A'}}</td>
                                        <td>{{ $approve_chargeurs->date_approv ?? 'N/A'}}</td>
                                        <td>{{ $approve_chargeurs->quant_approv ?? 'N/A'}}</td>
                                        <td>{{ $approve_chargeurs->obs_approv }}</td>
                                        <td>
                                            @can('action approvision chargeurs')
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenuButton{{ $approve_chargeurs->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-sm" aria-labelledby="dropdownMenuButton{{ $approve_chargeurs->id }}">
                                                    @can('modifier approvision chargeurs')
                                                    <a class="dropdown-item text-warning" href="{{ route('utilisateur.chargeurs.approvisionner.edit', $approve_chargeurs->id) }}">
                                                        <i class="fas fa-edit"></i>
                                                    </a>  
                                                    @endcan
                                                    @can('supprimer approvision chargeurs')
                                                    <form action="{{ route('utilisateur.approvissionchargeurs.destroy', $approve_chargeurs->id) }}" method="POST" onsubmit="return confirmDelete(event);" class="d-inline">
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
</div>

@endsection

