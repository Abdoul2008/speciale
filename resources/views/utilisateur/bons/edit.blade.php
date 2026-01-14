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
                            <h5 class="card-title m-0">Modifier le bon</h5>
                        </div>
                        <hr>

                        <form action="{{ route('utilisateur.bons.update', $bon->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="form-group">
                                <label for="service">Service</label>
                                <input type="text" class="form-control" value="{{ $bon->service->libelle }}" disabled>
                                <input type="hidden" name="service_id" value="{{ $bon->service_id }}">
                                @error('service_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="libelle_bon">Libellé</label>
                                        <input type="text" name="libelle_bon" id="libelle_bon" 
                                               value="{{ old('libelle_bon', $bon->libelle_bon) }}" class="form-control" 
                                               placeholder="Entrer le libellé">
                                        @error('libelle_bon')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group" id="vehicule_select_container">
                                        <label for="vehicule">N° Châssis</label>
                                        <select name="vehicules[]" id="vehicule" class="form-control selectpicker" data-live-search="true" multiple>
                                            @foreach ($vehicules as $vehic)
                                                <option value="{{ $vehic->id }}" 
                                                    {{ in_array($vehic->id, $bon->vehicules->pluck('id')->toArray()) ? 'selected' : '' }}>
                                                    {{ $vehic->numero_chassis }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('vehicules')
                                            <span class="text-sm text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="inco_bon">N° Inco</label>
                                        <input type="text" name="inco_bon" id="inco_bon" 
                                               value="{{ old('inco_bon', $bon->inco_bon) }}" class="form-control" 
                                               placeholder="Numéro Inco du demandeur">
                                        @error('inco_bon')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="name_bon">Nom et prénom</label>
                                        <input type="text" name="name_bon" id="name_bon" 
                                               value="{{ old('name_bon', $bon->name_bon) }}" class="form-control" 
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
                                               value="{{ old('serv_bon', $bon->serv_bon) }}" class="form-control" 
                                               placeholder="Service concerné">
                                        @error('serv_bon')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="etat_bon">État</label>
                                        <select name="etat_bon" id="etat_bon" class="form-control">
                                            <option value="en attente" {{ $bon->etat_bon == 'en attente' ? 'selected' : '' }}>En attente</option>
                                            <option value="reintegrer" {{ $bon->etat_bon == 'reintegrer' ? 'selected' : '' }}>Réintégrer</option>
                                            <option value="validé" {{ $bon->etat_bon == 'validé' ? 'selected' : '' }}>Validé</option>
                                            <option value="rejeté" {{ $bon->etat_bon == 'rejeté' ? 'selected' : '' }}>Rejeté</option>
                                        </select>
                                        @error('etat_bon')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="date_bon">Date</label>
                                        <input type="date" name="date_bon" id="date_bon" 
                                               value="{{ old('date_bon', $bon->date_bon->format('Y-m-d')) }}" class="form-control">
                                        @error('date_bon')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="obs_bon">Observation</label>
                                        <textarea name="obs_bon" id="obs_bon" class="form-control" 
                                                  placeholder="Ajouter une observation">{{ old('obs_bon', $bon->obs_bon) }}</textarea>
                                        @error('obs_bon')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group py-2 text-right">
                                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                                <a href="{{ route('utilisateur.bons.index') }}" class="btn btn-secondary">Annuler</a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialiser le selectpicker
        $('.selectpicker').selectpicker();
        
        // Gestion des messages d'alerte
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
    });
</script>
@endpush