@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-edit"></i> Modifier la Mission #{{ $mission->id }}
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('missions.update', $mission) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Informations du Chef de Mission -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="prenom_chef" class="form-label">Prénom du Chef de Mission <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('prenom_chef') is-invalid @enderror"
                                       id="prenom_chef" name="prenom_chef" value="{{ old('prenom_chef', $mission->prenom_chef) }}" required>
                                @error('prenom_chef')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="nom_chef" class="form-label">Nom du Chef de Mission <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nom_chef') is-invalid @enderror"
                                       id="nom_chef" name="nom_chef" value="{{ old('nom_chef', $mission->nom_chef) }}" required>
                                @error('nom_chef')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Dates -->
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="date_debut" class="form-label">Date de Début <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('date_debut') is-invalid @enderror"
                                       id="date_debut" name="date_debut" value="{{ old('date_debut', $mission->date_debut->format('Y-m-d')) }}" required>
                                @error('date_debut')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="nombre_mois" class="form-label">Nombre de Mois <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('nombre_mois') is-invalid @enderror"
                                       id="nombre_mois" name="nombre_mois" value="{{ old('nombre_mois', $mission->nombre_mois) }}"
                                       min="1" max="60" required>
                                @error('nombre_mois')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="date_fin_preview" class="form-label">Date de Fin (Estimée)</label>
                                <input type="text" class="form-control bg-light" id="date_fin_preview"
                                       value="{{ $mission->date_fin->format('d/m/Y') }}" readonly>
                            </div>
                        </div>

                        <!-- Nombre d'éléments et Statut -->
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="nombre_elements" class="form-label">Nombre d'Éléments <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('nombre_elements') is-invalid @enderror"
                                       id="nombre_elements" name="nombre_elements" value="{{ old('nombre_elements', $mission->nombre_elements) }}"
                                       min="1" required>
                                @error('nombre_elements')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="statut" class="form-label">Statut <span class="text-danger">*</span></label>
                                <select class="form-control @error('statut') is-invalid @enderror" id="statut" name="statut" required>
                                    <option value="en_cours" {{ old('statut', $mission->statut) === 'en_cours' ? 'selected' : '' }}>En cours</option>
                                    <option value="terminee" {{ old('statut', $mission->statut) === 'terminee' ? 'selected' : '' }}>Terminée</option>
                                    <option value="annulee" {{ old('statut', $mission->statut) === 'annulee' ? 'selected' : '' }}>Annulée</option>
                                </select>
                                @error('statut')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="ordre_mission" class="form-label">Ordre de Mission (Facultatif)</label>
                                <input type="file" class="form-control @error('ordre_mission') is-invalid @enderror"
                                       id="ordre_mission" name="ordre_mission" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                @if($mission->ordre_mission)
                                    <small class="text-muted">
                                        Fichier actuel:
                                        <a href="{{ asset('storage/' . $mission->ordre_mission) }}" target="_blank">
                                            <i class="fas fa-file"></i> Voir
                                        </a>
                                    </small>
                                @endif
                                @error('ordre_mission')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                      id="description" name="description" rows="3">{{ old('description', $mission->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Les demandes aux parcs ne peuvent pas être modifiées ici.
                            Contactez les admins de parc pour gérer les demandes individuelles.
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('missions.show', $mission) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Annuler
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Mettre à Jour
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        function calculateEndDate() {
            const dateDebut = $('#date_debut').val();
            const nombreMois = parseInt($('#nombre_mois').val());

            if (dateDebut && nombreMois) {
                const date = new Date(dateDebut);
                date.setMonth(date.getMonth() + nombreMois);

                const year = date.getFullYear();
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const day = String(date.getDate()).padStart(2, '0');

                $('#date_fin_preview').val(day + '/' + month + '/' + year);
            }
        }

        $('#date_debut, #nombre_mois').on('change', calculateEndDate);
    });
</script>
@endpush
