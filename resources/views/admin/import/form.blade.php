@extends('layouts.dashboard.dashboard')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-lg-12 mb-4 order-0">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title m-0 me-2">
                        <i class="fas fa-file-upload text-primary"></i> Importer des données - {{ $modelName }}
                    </h5>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible" role="alert">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible" role="alert">
                            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('errors') && count(session('errors')) > 0)
                        <div class="alert alert-warning alert-dismissible" role="alert">
                            <h6><i class="fas fa-exclamation-circle"></i> Erreurs détectées :</h6>
                            <ul class="mb-0">
                                @foreach(session('errors') as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                <h6 class="alert-heading"><i class="fas fa-info-circle"></i> Instructions</h6>
                                <ol class="mb-0">
                                    <li>Téléchargez le template Excel en cliquant sur le bouton ci-dessous</li>
                                    <li>Remplissez le fichier Excel avec vos données</li>
                                    <li>Assurez-vous que toutes les colonnes requises sont remplies</li>
                                    <li>Importez le fichier rempli en utilisant le formulaire ci-dessous</li>
                                </ol>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-12">
                            <a href="{{ route(Str::before(Route::currentRouteName(), '.import') . '.template') }}"
                               class="btn btn-success">
                                <i class="fas fa-download"></i> Télécharger le Template Excel
                            </a>
                        </div>
                    </div>

                    <hr class="my-4">

                    <form action="{{ route(Str::before(Route::currentRouteName(), '.import') . '.import') }}"
                          method="POST"
                          enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="file" class="form-label">
                                        <i class="fas fa-file-excel text-success"></i> Fichier Excel *
                                    </label>
                                    <input type="file"
                                           class="form-control @error('file') is-invalid @enderror"
                                           id="file"
                                           name="file"
                                           accept=".xlsx,.xls,.csv"
                                           required>
                                    <small class="text-muted">
                                        Formats acceptés : .xlsx, .xls, .csv (Max: 10 MB)
                                    </small>
                                    @error('file')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-upload"></i> Importer les données
                                </button>
                                <a href="{{ route(Str::before(Route::currentRouteName(), '.import') . '.index') }}"
                                   class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Retour à la liste
                                </a>
                            </div>
                        </div>
                    </form>

                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title"><i class="fas fa-table"></i> Structure du fichier</h6>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-bordered">
                                            <thead>
                                                <tr class="table-primary">
                                                    @foreach($fields as $field)
                                                        <th>{{ $field['label'] }}</th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    @foreach($fields as $field)
                                                        <td class="text-muted">{{ $field['example'] ?? 'Exemple' }}</td>
                                                    @endforeach
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <small class="text-muted">
                                        <i class="fas fa-lightbulb"></i>
                                        La première ligne du fichier Excel doit contenir exactement ces en-têtes.
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
