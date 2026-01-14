@extends('index')
@section('content')

<div class="content-wrapper">
    <div class="container-fluid">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                {{ $errors->first() }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" style="background-color: #e60f7a; color: white;">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title m-0">Créer un bon</h5>
                        </div>
                        <hr>

                        <form action="{{ route('utilisateur.bons.store') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="service">Service</label>
                                <input type="text" class="form-control" value="{{ $services->libelle }}" disabled>
                                <input type="hidden" name="service_id" value="{{ $services->id }}">
                                @error('service_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="libelle_bon">Libellé</label>
                                        <input type="text" name="libelle_bon" id="libelle_bon" 
                                               value="{{ old('libelle_bon') }}" class="form-control" 
                                               placeholder="Entrer le libellé">
                                        @error('libelle_bon')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                        <div class="form-group" id="vehicule_select_container">
                                            <label for="vehicule">N° Châssis</label>
                                            <select name="vehicules[]" id="vehicule" class="form-control selectpicker" data-live-search="true" multiple>
                                                {{-- <option value=""></option> --}}
                                                @forelse ($vehicules as $vehic)
                                                    <option value="{{ $vehic->id }}">{{ $vehic->numero_chassis }}</option>
                                                @empty
                                                    <option value="">Aucune ligne</option>
                                                @endforelse
                                            </select>
                                            @error('vehicule_id')
                                                <span class="text-sm text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                  <div class="form-group">
                                        <label for="inco_bon">N° Inco</label>
                                        <input type="text" name="inco_bon" id="inco_bon" 
                                               value="{{ old('inco_bon') }}" class="form-control" 
                                               placeholder="Numéro Inco du demandeur">
                                        @error('inco_bon')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="name_bon">Nom et prénom</label>
                                        <input type="text" name="name_bon" id="name_bon" 
                                               value="{{ old('name_bon') }}" class="form-control" 
                                               placeholder="Nom et prénom du demandeur">
                                        @error('name_bon')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                            </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="serv_bon">Service (Bon)</label>
                                        <input type="text" name="serv_bon" id="serv_bon" 
                                               value="{{ old('serv_bon') }}" class="form-control" 
                                               placeholder="Service concerné">
                                        @error('serv_bon')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="etat_bon">État</label>
                                        <input type="text" name="etat_bon" id="etat_bon" 
                                               value="{{ old('etat_bon') }}" class="form-control" 
                                               placeholder="État du bon">
                                        @error('etat_bon')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="date_bon">Date</label>
                                        <input type="date" name="date_bon" id="date_bon" 
                                               value="{{ old('date_bon', date('Y-m-d')) }}" class="form-control">
                                        @error('date_bon')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="obs_bon">Observation</label>
                                        <textarea name="obs_bon" id="obs_bon" class="form-control" 
                                                  placeholder="Ajouter une observation">{{ old('obs_bon') }}</textarea>
                                        @error('obs_bon')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group py-2 text-right">
                                <button type="submit" class="btn btn-primary">Enregistrer</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>

<!-- Liste des bons -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="m-0">Liste des bons</h5>
            </div>
            <div class="card-body">
                @if($bons->isEmpty())
                    <p>Aucun bon enregistré pour le moment.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Libellé</th>
                                    <th>N° Inco</th>
                                    <th>Nom & Prénom</th>
                                    <th>Service</th>
                                    <th>Date</th>
                                    <th>État</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($bons as $bon)
                                    <tr>
                                        <td>{{ $bon->libelle_bon }}</td>
                                        <td>{{ $bon->inco_bon }}</td>
                                        <td>{{ $bon->name_bon }}</td>
                                        <td>{{ $bon->serv_bon }}</td>
                                        <td>{{ $bon->date_bon }}</td>
                                        <td>{{ $bon->etat_bon }}</td>
                                        <td>
                                            <a href="{{ route('utilisateur.bons.edit', $bon->id) }}" class="btn btn-sm btn-warning">Modifier</a>
                                            <form action="{{ route('utilisateur.bons.destroy', $bon->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ce bon ?')">Supprimer</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>


    </div>
</div>

@endsection

