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
            <div id="error-message" class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">
                                <i class="fas fa-edit"></i> Modifier l'Affectation
                            </div>
                            <a href="{{ route('utilisateur.affectation-transmissions.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Retour
                            </a>
                        </div>
                        <hr>

                        <form action="{{ route('utilisateur.affectation-transmissions.update', $affectation->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <!-- Colonne gauche -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="transmission_id">
                                            <i class="fas fa-laptop"></i> Matériel transmission <span class="text-danger">*</span>
                                        </label>
                                        <select name="transmission_id" id="transmission_id" class="form-control selectpicker" data-live-search="true" required>
                                            <option value="">-- Sélectionnez un matériel --</option>
                                            @foreach ($transmissions as $info)
                                                <option value="{{ $info->id }}" {{ (old('transmission_id', $affectation->transmission_id) == $info->id) ? 'selected' : '' }}>
                                                    {{ $info->typeinfo->type ?? 'N/A' }} - {{ $info->designation ?? '' }}
                                                    @if($info->numero_serie)
                                                        (N°: {{ $info->numero_serie }})
                                                    @endif
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('transmission_id')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="nom">
                                            <i class="fas fa-user"></i> Nom <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" name="nom" id="nom"
                                               value="{{ old('nom', $affectation->nom) }}"
                                               class="form-control"
                                               placeholder="Nom du bénéficiaire" required>
                                        @error('nom')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="prenom">
                                            <i class="fas fa-user"></i> Prénom <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" name="prenom" id="prenom"
                                               value="{{ old('prenom', $affectation->prenom) }}"
                                               class="form-control"
                                               placeholder="Prénom du bénéficiaire" required>
                                        @error('prenom')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="grade">
                                            <i class="fas fa-star"></i> Grade
                                        </label>
                                        <select name="grade" id="grade" class="form-control selectpicker" data-live-search="true">
                                            <option value="">-- Sélectionner un grade --</option>
                                            @foreach($grades as $grade)
                                                <option value="{{ $grade->nomGrade }}" {{ old('grade', $affectation->grade) == $grade->nomGrade ? 'selected' : '' }}>
                                                    {{ $grade->nomGrade }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('grade')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>

                                <!-- Colonne droite -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="fonction">
                                            <i class="fas fa-briefcase"></i> Motif de l'affectation
                                        </label>
                                        <input type="text" name="fonction" id="fonction"
                                               value="{{ old('fonction', $affectation->fonction) }}"
                                               class="form-control"
                                               placeholder="Motif de l'affectation">
                                        @error('fonction')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="service_id">
                                            <i class="fas fa-building"></i> Service <span class="text-danger">*</span>
                                        </label>
                                        <select name="service_id" id="service_id" class="form-control selectpicker" data-live-search="true" required>
                                            <option value="">-- Sélectionnez un service --</option>
                                            @foreach ($services as $service)
                                                <option value="{{ $service->id }}" {{ (old('service_id', $affectation->service_id) == $service->id) ? 'selected' : '' }}>
                                                    {{ $service->nom }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('service_id')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="date_affectation">
                                            <i class="fas fa-calendar-alt"></i> Date d'Affectation <span class="text-danger">*</span>
                                        </label>
                                        <input type="date" name="date_affectation" id="date_affectation"
                                               value="{{ old('date_affectation', $affectation->date_affectation ? $affectation->date_affectation->format('Y-m-d') : '') }}"
                                               class="form-control" required>
                                        @error('date_affectation')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="observation">
                                            <i class="fas fa-clipboard-list"></i> Observation
                                        </label>
                                        <textarea name="observation" id="observation" rows="3"
                                                  class="form-control" placeholder="Remarques ou observations...">{{ old('observation', $affectation->observation) }}</textarea>
                                        @error('observation')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <!-- Informations de suivi -->
                            <div class="alert alert-info">
                                <strong><i class="fas fa-info-circle"></i> Information:</strong>
                                <div class="mt-2">
                                    <small>
                                        <i class="fas fa-user-plus"></i> Créé par:
                                        <strong>{{ $affectation->createdBy->name ?? 'N/A' }}</strong>
                                        le {{ $affectation->created_at ? $affectation->created_at->format('d/m/Y à H:i') : 'N/A' }}
                                    </small>
                                    @if($affectation->updated_at && $affectation->updatedBy)
                                        <br>
                                        <small>
                                            <i class="fas fa-user-edit"></i> Dernière modification par:
                                            <strong>{{ $affectation->updatedBy->name }}</strong>
                                            le {{ $affectation->updated_at->format('d/m/Y à H:i') }}
                                        </small>
                                    @endif
                                </div>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="fas fa-save"></i> Mettre à Jour
                                </button>
                                <a href="{{ route('utilisateur.affectation-transmissions.show', $affectation->id) }}" class="btn btn-info btn-lg">
                                    <i class="fas fa-eye"></i> Voir Détails
                                </a>
                                <a href="{{ route('utilisateur.affectation-transmissions.index') }}" class="btn btn-secondary btn-lg">
                                    <i class="fas fa-times"></i> Annuler
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    'use strict';

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initScript);
    } else {
        initScript();
    }

    function initScript() {
        // Initialiser selectpicker
        if (window.jQuery && typeof $('.selectpicker').selectpicker === 'function') {
            $('.selectpicker').selectpicker();
        }

        // Auto-hide messages
        setTimeout(function() {
            const successMsg = document.getElementById('success-message');
            const errorMsg = document.getElementById('error-message');
            if (successMsg) successMsg.style.display = 'none';
            if (errorMsg) errorMsg.style.display = 'none';
        }, 5000);
    }
})();
</script>

@endsection

