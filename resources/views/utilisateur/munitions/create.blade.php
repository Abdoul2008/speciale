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
                            <div class="card-title m-0">Ajouter une munition</div>
                        </div>
                        <hr>

                        <form action="{{ route('utilisateur.munitions.store') }}" method="POST">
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
                                <!-- Colonne gauche -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="cat_munition">Catégorie de munition</label>
                                        <input type="text" name="cat_munition" id="cat_munition" value="{{ old('cat_munition') }}" class="form-control" placeholder="Ex : Cartouche 7.62mm">
                                        @error('cat_munition') <span class="text-sm text-danger">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="lot_fabrication">Lot de fabrication</label>
                                        <input type="date" name="lot_fabrication" id="lot_fabrication" value="{{ old('lot_fabrication') }}" class="form-control">
                                        @error('lot_fabrication') <span class="text-sm text-danger">{{ $message }}</span> @enderror
                                    </div>
                                     <div class="form-group">
                                        <label for="observe_numition">Observation</label>
                                        <textarea name="observe_numition" id="observe_numition" class="form-control" 
                                                  placeholder="Ajouter une observation">{{ old('observe_numition') }}</textarea>
                                        @error('observe_numition')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Colonne droite -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="calibre_id">Calibre</label>
                                        <select name="calibre_id" id="calibre_id" class="form-control selectpicker" data-live-search="true">
                                            <option value="">-- Choisir --</option>
                                            @foreach ($calibres as $calibre)
                                                <option value="{{ $calibre->id }}" {{ old('calibre_id') == $calibre->id ? 'selected' : '' }}>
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
                                                <option value="{{ $marque->id }}" {{ old('marquearme_id') == $marque->id ? 'selected' : '' }}>
                                                    {{ $marque->nomMarquearme }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('marquearme_id') <span class="text-sm text-danger">{{ $message }}</span> @enderror
                                    </div>

                                    {{-- <div class="form-group">
                                        <label for="observe_numition">Observation</label>
                                        <input type="text" name="observe_numition" id="observe_numition" class="form-control" value="{{ old('observe_numition') }}" placeholder="Ex : Munition périmée, stock limité">
                                        @error('observe_numition') <span class="text-sm text-danger">{{ $message }}</span> @enderror
                                    </div> --}}

                                    <div class="form-group">
                                        <label for="quant_munition">Quantité munition</label>
                                        <input type="number" name="quant_munition" id="quant_munition" class="form-control" value="{{ old('quant_munition') }}" placeholder="quantité munition info...">
                                        @error('quant_munition') <span class="text-sm text-danger">{{ $message }}</span> @enderror
                                    </div> 
                                    {{-- <div class="form-group">
                                        <label for="autre">Autre</label>
                                        <input type="text" name="autre" id="autre" class="form-control" value="{{ old('autre') }}" placeholder="Autre info...">
                                        @error('autre') <span class="text-sm text-danger">{{ $message }}</span> @enderror
                                    </div> --}}
                                </div>
                            </div>

                            <div class="text-right py-2">
                                <button type="submit" class="btn btn-primary">Enregistrer</button>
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
                                        <th scope="col">Categorie munition</th>
                                        <th scope="col">Lot de fabrication</th>
                                        <th scope="col">Calibre</th>
                                        <th scope="col">Marque </th>
                                        <th scope="col">Date Péremption </th>
                                        <th scope="col">Observation</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($munitions as $munition)
                                    <tr> 
                                        <td>{{ $munition->cat_munition }}</td>
                                        <td>{{ $munition->lot_fabrication }}</td>
                                        <td>{{ $munition->calibre->nomCalibrearme ?? 'N/A'}}</td>
                                        <td>{{ $munition->marquearme->nomMarquearme ?? 'N/A'}}</td>
                                        <td>{{ $munition->date_peremption ?? 'N/A'}}</td>
                                        <td>{{ $munition->observe_numition }}</td>
                                        <td>
                                            @can('action Munitions')
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenuButton{{ $munition->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-sm" aria-labelledby="dropdownMenuButton{{ $munition->id }}">
                                                    @can('modifier Munitions')
                                                    <a class="dropdown-item text-warning" href="{{ route('utilisateur.munitions.edit', $munition->id) }}">
                                                        <i class="fas fa-edit"></i>
                                                    </a>  
                                                    @endcan
                                                    @can('show Munitions')
                                                    <a  class="dropdown-item text-success"
                                                        href="{{route('utilisateur.munitions.show', $munition->id)}}"> <i
                                                            class="fa fa-eye"></i></a>
                                                    @endcan
                                                    @can('supprimer Munitions')
                                                    <form action="{{ route('utilisateur.munitions.destroy', $munition->id) }}" method="POST" onsubmit="return confirmDelete(event);" class="d-inline">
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
