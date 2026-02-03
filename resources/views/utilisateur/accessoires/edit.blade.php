@extends('index')
@section('content')

<div class="content-wrapper">
    <div class="container-fluid">
        @if(session('success'))
            <div id="success-message" style="background-color: green; color: white; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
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
                            <div class="card-title m-0">Modifier l'Accessoire</div>
                        </div>
                        <hr>

                        <form action="{{ route('utilisateur.accessoires.update', $accessoire->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="nom_access">Nom de l'accessoire <span class="text-danger">*</span></label>
                                        <input type="text" name="nom_access" id="nom_access"
                                               value="{{ old('nom_access', $accessoire->nom_access) }}"
                                               class="form-control @error('nom_access') is-invalid @enderror"
                                               placeholder="Ex: Silencieux, Lunette, etc." required>
                                        @error('nom_access')
                                            <span class="text-sm text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="quantite_access">Quantité <span class="text-danger">*</span></label>
                                        <input type="number" name="quantite_access" id="quantite_access"
                                               value="{{ old('quantite_access', $accessoire->quantite_access) }}"
                                               class="form-control @error('quantite_access') is-invalid @enderror"
                                               min="0" required>
                                        @error('quantite_access')
                                            <span class="text-sm text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="type_access">Type d'accessoire</label>
                                        <input type="text" name="type_access" id="type_access"
                                               value="{{ old('type_access', $accessoire->type_access) }}"
                                               class="form-control @error('type_access') is-invalid @enderror"
                                               placeholder="Ex: Optique, Chargeur, etc.">
                                        @error('type_access')
                                            <span class="text-sm text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="observation_access">Observation</label>
                                        <textarea name="observation_access" id="observation_access"
                                                  class="form-control @error('observation_access') is-invalid @enderror"
                                                  rows="3" placeholder="Entrer une observation...">{{ old('observation_access', $accessoire->observation_access) }}</textarea>
                                        @error('observation_access')
                                            <span class="text-sm text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group py-2">
                                <div class="text-right">
                                    <a href="{{ route('utilisateur.accessoires.index') }}" class="btn btn-secondary">Annuler</a>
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
