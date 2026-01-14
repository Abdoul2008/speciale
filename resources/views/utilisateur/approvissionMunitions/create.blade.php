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
                            <div class="card-title m-0">Approvisionnement</div>
                        </div>
                        <hr>
                        <form action="{{ route('utilisateur.munitions.approvisionner.store') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="munition_id">Choisir une munition</label>
                                <select name="munition_id" class="form-control selectpicker" data-live-search="true" required>
                                    <option value="">-- Sélectionner --</option>
                                    @foreach($munitions as $munition)
                                        <option value="{{ $munition->id }}">
                                            {{ $munition->cat_munition }} | Lot: {{ $munition->lot_fabrication }} | Stock: {{ $munition->quant_munition }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="quant_approve">Quantité à ajouter</label>
                                <input type="number" name="quant_approve" class="form-control" required>
                                @error('quant_approve') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                        <label for="date_approve">Date Approvisionnement</label>
                                        <input type="date" name="date_approve" id="date_approve" 
                                               value="{{ old('date_approve', date('Y-m-d')) }}" class="form-control">
                                        @error('date_approve')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                            <div class="form-group">
                                <label for="obs_approve">Observation</label>
                                <textarea name="obs_approve" class="form-control" placeholder="Obs_approve optionnelle"></textarea>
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
                            <div class="card-title m-0">Tableaux des munitions</div>
                        </div>  
                        @endcan
                        <div class="table-responsive">
                            <table id="permissionsTable" class=" display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">Categorie Munition</th>
                                        <th scope="col">Lot de fabrication</th>
                                        <th scope="col">Calibre</th>
                                        <th scope="col">Quantite Approvisionner</th>
                                        <th scope="col">Date d'approvisionnement </th>
                                        <th scope="col">Observation</th>
                                        @can('action approvisionement Munitions')
                                        <th scope="col">Actions</th>
                                        @endcan
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($approve_munition as $approve_munitions)
                                    <tr>
                                        <td>{{ $approve_munitions->munition->cat_munition ?? 'N/A'}}</td>
                                        <td>{{ $approve_munitions->munition->lot_fabrication ?? 'N/A'}}</td>
                                        <td>{{ $approve_munitions->munition->calibre->nomCalibrearme ?? 'N/A'}}</td>
                                        <td>{{ $approve_munitions->date_approve ?? 'N/A'}}</td>
                                        <td>{{ $approve_munitions->quant_approve ?? 'N/A'}}</td>
                                        <td>{{ $approve_munitions->obs_approve }}</td>
                                        <td>
                                            @can('action approvisionement Munitions')
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenuButton{{ $approve_munitions->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-sm" aria-labelledby="dropdownMenuButton{{ $approve_munitions->id }}">
                                                    @can('modifier approvisionement Munitions')
                                                    <a class="dropdown-item text-warning" href="{{ route('utilisateur.munitions.approvisionner.edit', $approve_munitions->id) }}">
                                                        <i class="fas fa-edit"></i>
                                                    </a>  
                                                    @endcan
                                                    @can('supprimer approvisionement Munitions')
                                                    <form action="{{ route('utilisateur.approvissionMunitions.destroy', $approve_munitions->id) }}" method="POST" onsubmit="return confirmDelete(event);" class="d-inline">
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

