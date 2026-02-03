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
                            <div class="card-title m-0">Approvisionner un Accessoire</div>
                        </div>
                        <hr>

                        <form action="{{ route('utilisateur.accessoires.approvisionner.store') }}" method="POST">
                            @csrf

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="accessoire_id">Accessoire <span class="text-danger">*</span></label>
                                        <select name="accessoire_id" id="accessoire_id"
                                                class="form-control selectpicker @error('accessoire_id') is-invalid @enderror"
                                                data-live-search="true" required>
                                            <option value="">-- Choisir un accessoire --</option>
                                            @foreach($accessoires as $accessoire)
                                                <option value="{{ $accessoire->id }}" {{ old('accessoire_id') == $accessoire->id ? 'selected' : '' }}>
                                                    {{ $accessoire->nom_access }} (Qté actuelle: {{ $accessoire->quantite_access }})
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('accessoire_id')
                                            <span class="text-sm text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="date_approve">Date d'approvisionnement <span class="text-danger">*</span></label>
                                        <input type="date" name="date_approve" id="date_approve"
                                               value="{{ old('date_approve', date('Y-m-d')) }}"
                                               class="form-control @error('date_approve') is-invalid @enderror" required>
                                        @error('date_approve')
                                            <span class="text-sm text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="quant_approve">Quantité <span class="text-danger">*</span></label>
                                        <input type="number" name="quant_approve" id="quant_approve"
                                               value="{{ old('quant_approve') }}"
                                               class="form-control @error('quant_approve') is-invalid @enderror"
                                               min="1" required>
                                        @error('quant_approve')
                                            <span class="text-sm text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="obs_approve">Observation</label>
                                        <textarea name="obs_approve" id="obs_approve"
                                                  class="form-control @error('obs_approve') is-invalid @enderror"
                                                  rows="3" placeholder="Entrer une observation...">{{ old('obs_approve') }}</textarea>
                                        @error('obs_approve')
                                            <span class="text-sm text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group py-2">
                                <div class="text-right">
                                    <a href="{{ route('utilisateur.accessoires.index') }}" class="btn btn-secondary">Annuler</a>
                                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tableau des approvisionnements -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Historique des Approvisionnements</div>
                        </div>

                        <div class="table-responsive">
                            <table class="display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Accessoire</th>
                                        <th>Quantité</th>
                                        <th>Date d'Approvisionnement</th>
                                        <th>Approvisionnée par</th>
                                        <th>Observation</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse (\App\Models\ApprovisionAccessoire::latest()->get() as $approvision)
                                    <tr>
                                        <td>{{ $approvision->accessoire->nom_access }}</td>
                                        <td>
                                            <span class="badge badge-success">+{{ $approvision->quant_approve }}</span>
                                        </td>
                                        <td>{{ $approvision->date_approve ? \Carbon\Carbon::parse($approvision->date_approve)->format('d/m/Y') : '-' }}</td>
                                        <td>{{ $approvision->creator->name ?? 'N/A' }}</td>
                                        <td>{{ Str::limit($approvision->obs_approve ?? '-', 30) }}</td>
                                        <td>
                                            @can('action accessoires')
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" data-toggle="dropdown">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu">
                                                    @can('modifier accessoires')
                                                    <a class="dropdown-item text-warning" href="{{ route('utilisateur.accessoires.approvisionner.edit', $approvision->id) }}">
                                                        <i class="fas fa-edit"></i> Modifier
                                                    </a>
                                                    @endcan

                                                    @can('supprimer accessoires')
                                                    <form action="{{ route('utilisateur.accessoires.approvisionner.destroy', $approvision->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="dropdown-item text-danger" type="submit">
                                                            <i class="fas fa-trash-alt"></i> Supprimer
                                                        </button>
                                                    </form>
                                                    @endcan
                                                </div>
                                            </div>
                                            @endcan
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">Aucun approvisionnement trouvé</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
