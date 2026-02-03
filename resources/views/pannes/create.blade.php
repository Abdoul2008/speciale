@extends('index')
@section('content')

<div id="wrapper">
<div class="clearfix"></div>

<div class="content-wrapper">
    <div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Déclarer une Panne</h3>
                    <div class="card-tools">
                        <a href="{{ route('pannes.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('pannes.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <!-- Informations générales -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-primary">
                                        <h5 class="card-title mb-0">Informations Générales</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label for="service_id">Service <span class="text-danger">*</span></label>
                                            <select name="service_id" id="service_id" class="form-control @error('service_id') is-invalid @enderror" required>
                                                <option value="">-- Sélectionner un service --</option>
                                                @foreach($services as $service)
                                                    <option value="{{ $service->id }}" {{ old('service_id', auth()->user()->service_id) == $service->id ? 'selected' : '' }}>
                                                        {{ $service->nom }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('service_id')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="type_panne">Type de Panne <span class="text-danger">*</span></label>
                                            <select name="type_panne" id="type_panne" class="form-control @error('type_panne') is-invalid @enderror" required>
                                                <option value="">-- Sélectionner --</option>
                                                <option value="electricite" {{ old('type_panne') == 'electricite' ? 'selected' : '' }}>Électricité</option>
                                                <option value="plomberie" {{ old('type_panne') == 'plomberie' ? 'selected' : '' }}>Plomberie</option>
                                                <option value="infrastructure" {{ old('type_panne') == 'infrastructure' ? 'selected' : '' }}>Infrastructure</option>
                                                <option value="batiment" {{ old('type_panne') == 'batiment' ? 'selected' : '' }}>Bâtiment</option>
                                                <option value="menuiserie" {{ old('type_panne') == 'menuiserie' ? 'selected' : '' }}>Menuiserie</option>
                                                <option value="climatisation" {{ old('type_panne') == 'climatisation' ? 'selected' : '' }}>Climatisation</option>
                                                <option value="equipement" {{ old('type_panne') == 'equipement' ? 'selected' : '' }}>Équipement</option>
                                                <option value="autre" {{ old('type_panne') == 'autre' ? 'selected' : '' }}>Autre</option>
                                            </select>
                                            @error('type_panne')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="materiel_concerne">Matériel/Équipement Concerné</label>
                                            <input type="text" name="materiel_concerne" id="materiel_concerne" class="form-control @error('materiel_concerne') is-invalid @enderror" value="{{ old('materiel_concerne') }}" placeholder="Ex: Climatiseur bureau 101, Porte entrée principale">
                                            @error('materiel_concerne')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="niveau_urgence">Niveau d'Urgence <span class="text-danger">*</span></label>
                                            <select name="niveau_urgence" id="niveau_urgence" class="form-control @error('niveau_urgence') is-invalid @enderror" required>
                                                <option value="faible" {{ old('niveau_urgence') == 'faible' ? 'selected' : '' }}>Faible</option>
                                                <option value="moyen" {{ old('niveau_urgence', 'moyen') == 'moyen' ? 'selected' : '' }}>Moyen</option>
                                                <option value="urgent" {{ old('niveau_urgence') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                                                <option value="critique" {{ old('niveau_urgence') == 'critique' ? 'selected' : '' }}>Critique</option>
                                            </select>
                                            @error('niveau_urgence')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="date_constat">Date de Constat</label>
                                            <input type="date" name="date_constat" id="date_constat" class="form-control @error('date_constat') is-invalid @enderror" value="{{ old('date_constat', date('Y-m-d')) }}">
                                            @error('date_constat')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Description et documents -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-info">
                                        <h5 class="card-title mb-0">Description de la Panne</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label for="description_panne">Description Détaillée <span class="text-danger">*</span></label>
                                            <textarea name="description_panne" id="description_panne" rows="6" class="form-control @error('description_panne') is-invalid @enderror" required placeholder="Décrivez en détail la panne constatée...">{{ old('description_panne') }}</textarea>
                                            @error('description_panne')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                            <small class="form-text text-muted">
                                                Soyez le plus précis possible : symptômes, circonstances, message d'erreur, etc.
                                            </small>
                                        </div>

                                        <div class="form-group">
                                            <label for="observations">Observations Complémentaires</label>
                                            <textarea name="observations" id="observations" rows="3" class="form-control @error('observations') is-invalid @enderror" placeholder="Informations supplémentaires...">{{ old('observations') }}</textarea>
                                            @error('observations')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="photos">Photos <small class="text-muted">(Max 5MB par photo)</small></label>
                                            <input type="file" name="photos[]" id="photos" class="form-control-file @error('photos.*') is-invalid @enderror" multiple accept="image/*">
                                            @error('photos.*')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                            <small class="form-text text-muted">
                                                Vous pouvez ajouter plusieurs photos de la panne
                                            </small>
                                        </div>

                                        <div class="form-group">
                                            <label for="documents">Documents <small class="text-muted">(Max 10MB par fichier)</small></label>
                                            <input type="file" name="documents[]" id="documents" class="form-control-file @error('documents.*') is-invalid @enderror" multiple>
                                            @error('documents.*')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                            <small class="form-text text-muted">
                                                Factures, devis, rapports techniques, etc.
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i> <strong>Information :</strong>
                                    Après la déclaration, vous pourrez créer un état de besoin pour commander les pièces nécessaires à la réparation.
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Déclarer la Panne
                                </button>
                                <a href="{{ route('pannes.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Annuler
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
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
    // Pré-remplir le service avec celui de l'utilisateur connecté
    @if(auth()->user()->service_id)
        $('#service_id').val({{ auth()->user()->service_id }});
    @endif
});
</script>
@endpush
