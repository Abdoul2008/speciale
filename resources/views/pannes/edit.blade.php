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
                    <h3 class="card-title">Modifier la Panne : {{ $panne->code_panne }}</h3>
                    <div class="card-tools">
                        <a href="{{ route('pannes.show', $panne->id) }}" class="btn btn-secondary btn-sm">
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

                    <form action="{{ route('pannes.update', $panne->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Informations générales -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-primary">
                                        <h5 class="card-title mb-0">Informations Générales</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label>Code Panne</label>
                                            <input type="text" class="form-control" value="{{ $panne->code_panne }}" readonly>
                                        </div>

                                        <div class="form-group">
                                            <label>Service</label>
                                            <input type="text" class="form-control" value="{{ $panne->service->nom }}" readonly>
                                        </div>

                                        <div class="form-group">
                                            <label for="type_panne">Type de Panne <span class="text-danger">*</span></label>
                                            <select name="type_panne" id="type_panne" class="form-control @error('type_panne') is-invalid @enderror" required>
                                                <option value="">-- Sélectionner --</option>
                                                <option value="electricite" {{ old('type_panne', $panne->type_panne) == 'electricite' ? 'selected' : '' }}>Électricité</option>
                                                <option value="plomberie" {{ old('type_panne', $panne->type_panne) == 'plomberie' ? 'selected' : '' }}>Plomberie</option>
                                                <option value="infrastructure" {{ old('type_panne', $panne->type_panne) == 'infrastructure' ? 'selected' : '' }}>Infrastructure</option>
                                                <option value="batiment" {{ old('type_panne', $panne->type_panne) == 'batiment' ? 'selected' : '' }}>Bâtiment</option>
                                                <option value="menuiserie" {{ old('type_panne', $panne->type_panne) == 'menuiserie' ? 'selected' : '' }}>Menuiserie</option>
                                                <option value="climatisation" {{ old('type_panne', $panne->type_panne) == 'climatisation' ? 'selected' : '' }}>Climatisation</option>
                                                <option value="equipement" {{ old('type_panne', $panne->type_panne) == 'equipement' ? 'selected' : '' }}>Équipement</option>
                                                <option value="autre" {{ old('type_panne', $panne->type_panne) == 'autre' ? 'selected' : '' }}>Autre</option>
                                            </select>
                                            @error('type_panne')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="materiel_concerne">Matériel/Équipement Concerné</label>
                                            <input type="text" name="materiel_concerne" id="materiel_concerne" class="form-control @error('materiel_concerne') is-invalid @enderror" value="{{ old('materiel_concerne', $panne->materiel_concerne) }}">
                                            @error('materiel_concerne')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="niveau_urgence">Niveau d'Urgence <span class="text-danger">*</span></label>
                                            <select name="niveau_urgence" id="niveau_urgence" class="form-control @error('niveau_urgence') is-invalid @enderror" required>
                                                <option value="faible" {{ old('niveau_urgence', $panne->niveau_urgence) == 'faible' ? 'selected' : '' }}>Faible</option>
                                                <option value="moyen" {{ old('niveau_urgence', $panne->niveau_urgence) == 'moyen' ? 'selected' : '' }}>Moyen</option>
                                                <option value="urgent" {{ old('niveau_urgence', $panne->niveau_urgence) == 'urgent' ? 'selected' : '' }}>Urgent</option>
                                                <option value="critique" {{ old('niveau_urgence', $panne->niveau_urgence) == 'critique' ? 'selected' : '' }}>Critique</option>
                                            </select>
                                            @error('niveau_urgence')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="statut">Statut <span class="text-danger">*</span></label>
                                            <select name="statut" id="statut" class="form-control @error('statut') is-invalid @enderror" required>
                                                <option value="declaree" {{ old('statut', $panne->statut) == 'declaree' ? 'selected' : '' }}>Déclarée</option>
                                                <option value="en_analyse" {{ old('statut', $panne->statut) == 'en_analyse' ? 'selected' : '' }}>En analyse</option>
                                                <option value="besoin_cree" {{ old('statut', $panne->statut) == 'besoin_cree' ? 'selected' : '' }}>Besoin créé</option>
                                                <option value="en_attente_appro" {{ old('statut', $panne->statut) == 'en_attente_appro' ? 'selected' : '' }}>En attente d'appro</option>
                                                <option value="en_reparation" {{ old('statut', $panne->statut) == 'en_reparation' ? 'selected' : '' }}>En réparation</option>
                                                <option value="resolue" {{ old('statut', $panne->statut) == 'resolue' ? 'selected' : '' }}>Résolue</option>
                                                <option value="cloturee" {{ old('statut', $panne->statut) == 'cloturee' ? 'selected' : '' }}>Clôturée</option>
                                            </select>
                                            @error('statut')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="date_constat">Date de Constat</label>
                                            <input type="date" name="date_constat" id="date_constat" class="form-control @error('date_constat') is-invalid @enderror" value="{{ old('date_constat', $panne->date_constat ? $panne->date_constat->format('Y-m-d') : '') }}">
                                            @error('date_constat')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Description et diagnostic -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-info">
                                        <h5 class="card-title mb-0">Description et Diagnostic</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label for="description_panne">Description de la Panne <span class="text-danger">*</span></label>
                                            <textarea name="description_panne" id="description_panne" rows="4" class="form-control @error('description_panne') is-invalid @enderror" required>{{ old('description_panne', $panne->description_panne) }}</textarea>
                                            @error('description_panne')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="diagnostic">Diagnostic</label>
                                            <textarea name="diagnostic" id="diagnostic" rows="3" class="form-control @error('diagnostic') is-invalid @enderror">{{ old('diagnostic', $panne->diagnostic) }}</textarea>
                                            @error('diagnostic')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="solution_appliquee">Solution Appliquée</label>
                                            <textarea name="solution_appliquee" id="solution_appliquee" rows="3" class="form-control @error('solution_appliquee') is-invalid @enderror">{{ old('solution_appliquee', $panne->solution_appliquee) }}</textarea>
                                            @error('solution_appliquee')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="observations">Observations</label>
                                            <textarea name="observations" id="observations" rows="2" class="form-control @error('observations') is-invalid @enderror">{{ old('observations', $panne->observations) }}</textarea>
                                            @error('observations')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="cout_reel">Coût Réel (FCFA)</label>
                                                    <input type="number" name="cout_reel" id="cout_reel" class="form-control @error('cout_reel') is-invalid @enderror" value="{{ old('cout_reel', $panne->cout_reel) }}" min="0" step="0.01">
                                                    @error('cout_reel')
                                                        <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="photos">Ajouter des Photos</label>
                                            <input type="file" name="photos[]" id="photos" class="form-control-file @error('photos.*') is-invalid @enderror" multiple accept="image/*">
                                            @error('photos.*')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="documents">Ajouter des Documents</label>
                                            <input type="file" name="documents[]" id="documents" class="form-control-file @error('documents.*') is-invalid @enderror" multiple>
                                            @error('documents.*')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Enregistrer les Modifications
                                </button>
                                <a href="{{ route('pannes.show', $panne->id) }}" class="btn btn-secondary">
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
