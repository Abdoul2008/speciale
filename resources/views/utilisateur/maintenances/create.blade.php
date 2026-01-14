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
                            <div class="card-title m-0">Créer une maintenance</div>
                        </div>
                        <hr>

                        <form action="{{ route('utilisateur.maintenances.store') }}" method="POST" >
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
                                <!-- Colonne de gauche -->
                                <div class="col-md-6">
                                    <!-- Champ de sélection du véhicule -->
                                    <div class="form-group" id="vehicule_select_container">
                                        <label for="vehicule">N° Châssis</label>
                                        <select name="vehicule_id" id="vehicule" class="form-control selectpicker" data-live-search="true">
                                            <option value="">-- Choisir --</option>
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

                                    <!-- Boutons de bascule -->
                                    <div class="mb-2">
                                        <button type="button" class="btn btn-sm btn-warning" id="btn_manual">Saisir manuellement</button>
                                        <button type="button" class="btn btn-sm btn-secondary d-none" id="btn_select">Choisir depuis la liste</button>
                                    </div>

                                    <!-- Champs manuels cachés par défaut -->
                                    <div id="manual_fields" style="display: none;">
                                        <div class="form-group">
                                            <label for="chassis_maint">N° Châssis</label>
                                            <input type="text" name="chassis_maint" id="chassis_maint" value="{{ old('chassis_maint') }}" class="form-control" placeholder="Entrer le numéro de châssis">
                                            @error('chassis_maint')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="immat_maint">Immatriculation</label>
                                            <input type="text" name="immat_maint" id="immat_maint" value="{{ old('immat_maint') }}" class="form-control" placeholder="Entrer l'immatriculation">
                                            @error('immat_maint')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>

                                    <!-- Autre champ -->
                                    <div class="form-group">
                                        <label for="date_maint">Date d'arriver</label>
                                        <input type="date" name="date_maint" id="date_maint" value="{{ old('date_maint') }}" class="form-control">
                                        @error('date_maint')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>

                                <!-- Colonne de droite -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="inco">N° Inco Maintenancier</label>
                                        <input type="text" name="inco" id="inco" value="{{ old('inco') }}" class="form-control" placeholder="Entrer l'inco">
                                        @error('inco')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="panne">Panne detecter</label>
                                        <input type="text" name="panne" id="panne" value="{{ old('panne') }}" class="form-control" placeholder="Entrer la panne detecter a l'arriver">
                                        @error('panne')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="observe_maint">Observation</label>
                                        <input type="text" name="observe_maint" id="observe_maint" value="{{ old('observe_maint') }}" class="form-control" placeholder="Entrer une observation">
                                        @error('observe_maint')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                            </div>
                            <div class="form-group py-2">
                                <div class="text-right">
                                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-5">

    <div class="card-body">
        <div class="card-title mb-3">Tableau des maintenances</div>

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Inco</th>
                        <th>N° Châssis</th>
                        <th>Immatriculation</th>
                        <th>Panne Observée</th>
                        <th>Date arrivée engins</th>
                        <th>Validité</th>
                        <th>Suite Donnée</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($maintenances as $maintenance)
                    <tr>
                        <td>{{ $maintenance->inco }}</td>
                        <td>{{ $maintenance->vehicules->numero_chassis ?? $maintenance->chassis_maint ?? 'N/A' }}</td>
                        <td>{{ $maintenance->vehicules->immatriculation ?? $maintenance->immat_maint ?? 'N/A' }}</td>
                        <td>{{ $maintenance->panne }}</td>
                        <td>{{ \Carbon\Carbon::parse($maintenance->date_maint)->format('d/m/Y') }}</td>
                        <td>
                            @if ($maintenance->suivi)
                                @if ($maintenance->suivi->suivie === 'réparé')
                                    <span class="badge bg-success">Validé</span>
                                @elseif ($maintenance->suivi->suivie === 'non réparé')
                                    <span class="badge bg-warning">Non réparé</span>
                                @endif
                            @else
                                <span class="badge bg-danger">En cours</span>
                            @endif
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#suiteModal{{ $maintenance->id }}">
                                Ajouter
                            </button>
                        </td>
                        <td>
                            {{-- Actions: modifier, voir, supprimer si tu veux --}}
                            <a href="{{ route('utilisateur.maintenances.edit', $maintenance->id) }}" class="btn btn-sm btn-warning">Modifier</a>
                            <a href="{{ route('utilisateur.maintenances.show', $maintenance->id) }}" class="btn btn-sm btn-success">Voir</a>
                            <form action="{{ route('utilisateur.maintenances.destroy', $maintenance->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Confirmer la suppression ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>

                    {{-- Modal suite donnée --}}
                    <div class="modal fade" id="suiteModal{{ $maintenance->id }}" tabindex="-1" aria-labelledby="suiteModalLabel{{ $maintenance->id }}" aria-hidden="true">
                        <div class="modal-dialog">
                            <form action="{{ route('utilisateur.engins.suite', $maintenance->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="maintenance_id" value="{{ $maintenance->id }}">
                                <div class="modal-content" style="background-color: #0d0ae2; color: white;">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="suiteModalLabel{{ $maintenance->id }}">Suite Donnée</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label for="suivie" class="form-label">Suivie</label>
                                            <select name="suivie" id="suivie" class="form-select" required>
                                                <option value="">-- Choisir --</option>
                                                <option value="réparé">Réparé</option>
                                                <option value="non réparé">Non réparé</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="date_reparation" class="form-label">Date de réparation</label>
                                            <input type="date" name="date_reparation" class="form-control" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="cout_reparation" class="form-label">Coût de réparation</label>
                                            <input type="number" name="cout_reparation" class="form-control" min="0" step="0.01" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="piece_echangee" class="form-label">Pièce échangée</label>
                                            <input type="text" name="piece_echangee" class="form-control">
                                        </div>
                                        <div class="mb-3">
                                            <label for="observation" class="form-label">Observation</label>
                                            <textarea name="observation" class="form-control" rows="3"></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-success">Enregistrer</button>
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    @empty
                    <tr>
                        <td colspan="8" class="text-center">Aucune maintenance enregistrée.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

    </div>
</div>

@endsection


