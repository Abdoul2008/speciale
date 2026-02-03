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
                <strong>Erreurs d'import:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('error'))
            <div id="custom-error-message" class="alert alert-danger"
                 style="background-color: rgb(230, 15, 122); color: white; padding: 10px; border-radius: 5px;">
                {{ session('error') }}
            </div>
        @endif

        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Importer des Véhicules</div>
                            <a href="{{ route('utilisateur.vehicules.create') }}" class="btn btn-secondary btn-sm">
                                <i class="fa fa-arrow-left"></i> Retour
                            </a>
                        </div>
                        <hr>

                        <div class="alert alert-info">
                            <strong>Format attendu pour les fichiers Excel:</strong>
                            <ul>
                                <li><strong>Colonne A:</strong> Numéro Châssis</li>
                                <li><strong>Colonne B:</strong> Immatriculation</li>
                                <li><strong>Colonne C:</strong> Marque (nom)</li>
                                <li><strong>Colonne D:</strong> Modèle (nom)</li>
                                <li><strong>Colonne E:</strong> Type (nom)</li>
                                <li><strong>Colonne F:</strong> Date Manufacture (YYYY-MM-DD)</li>
                                <li><strong>Colonne G:</strong> État (BON, MOYEN, MAUVAI)</li>
                                <li><strong>Colonne H:</strong> Couleur</li>
                                <li><strong>Colonne I:</strong> Provenance</li>
                                <li><strong>Colonne J:</strong> Observation</li>
                            </ul>
                        </div>

                        <form action="{{ route('utilisateur.vehicules.import.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="fichier">Sélectionner un fichier (Excel ou TXT)</label>
                                        <input type="file" name="fichier" id="fichier" class="form-control-file"
                                               accept=".xlsx,.xls,.csv,.txt" required>
                                        <small class="form-text text-muted">
                                            Formats acceptés: Excel (.xlsx, .xls), CSV (.csv), Texte (.txt)
                                        </small>
                                        @error('fichier')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="type_fichier">Type de fichier</label>
                                        <select name="type_fichier" id="type_fichier" class="form-control" required>
                                            <option value="">-- Choisir --</option>
                                            <option value="excel">Excel (.xlsx, .xls)</option>
                                            <option value="csv">CSV (.csv)</option>
                                            <option value="txt">Texte (.txt)</option>
                                        </select>
                                        @error('type_fichier')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="service_id">Service/Unité</label>
                                <select name="service_id" id="service_id" class="form-control selectpicker" data-live-search="true" required>
                                    <option value="">-- Choisir --</option>
                                    @forelse($services as $service)
                                        <option value="{{ $service->id }}">{{ $service->libelle }}</option>
                                    @empty
                                        <option value="">Aucun service</option>
                                    @endforelse
                                </select>
                                @error('service_id')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group py-3">
                                <button type="submit" class="btn btn-success">
                                    <i class="fa fa-upload"></i> Importer les données
                                </button>

                                <button type="reset" class="btn btn-secondary">
                                    <i class="fa fa-redo"></i> Réinitialiser
                                </button>
                            </div>
                        </form>

                        <hr class="my-4">

                        <h6 class="mb-3">Télécharger un modèle:</h6>
                        <a href="{{ route('utilisateur.vehicules.import.template') }}" class="btn btn-primary btn-sm">
                            <i class="fa fa-download"></i> Télécharger le modèle Excel
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section Instructions -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Instructions d'import</h5>
                        <ol>
                            <li>Préparez votre fichier Excel, CSV ou TXT avec les colonnes dans le bon ordre</li>
                            <li>Assurez-vous que les données sont correctes (dates, états, etc.)</li>
                            <li>Sélectionnez le type de fichier</li>
                            <li>Choisissez le service/unité concernée</li>
                            <li>Cliquez sur "Importer les données"</li>
                            <li>Vérifiez les résultats</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
