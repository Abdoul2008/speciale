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
                    <h3 class="card-title">Gestion des Pannes - Parc Casernement</h3>
                    <div class="card-tools">
                        @can('créer Panne')
                        <a href="{{ route('pannes.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Déclarer une Panne
                        </a>
                        @endcan
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <!-- Filtres -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <button class="btn btn-sm btn-secondary" type="button" data-toggle="collapse" data-target="#filtres">
                                <i class="fas fa-filter"></i> Filtres
                            </button>
                        </div>
                        <div class="collapse" id="filtres">
                            <div class="card-body">
                                <form method="GET" action="{{ route('pannes.index') }}">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Statut</label>
                                                <select name="statut" class="form-control">
                                                    <option value="">Tous</option>
                                                    <option value="declaree" {{ request('statut') == 'declaree' ? 'selected' : '' }}>Déclarée</option>
                                                    <option value="en_analyse" {{ request('statut') == 'en_analyse' ? 'selected' : '' }}>En analyse</option>
                                                    <option value="besoin_cree" {{ request('statut') == 'besoin_cree' ? 'selected' : '' }}>Besoin créé</option>
                                                    <option value="en_attente_appro" {{ request('statut') == 'en_attente_appro' ? 'selected' : '' }}>En attente d'appro</option>
                                                    <option value="en_reparation" {{ request('statut') == 'en_reparation' ? 'selected' : '' }}>En réparation</option>
                                                    <option value="resolue" {{ request('statut') == 'resolue' ? 'selected' : '' }}>Résolue</option>
                                                    <option value="cloturee" {{ request('statut') == 'cloturee' ? 'selected' : '' }}>Clôturée</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Urgence</label>
                                                <select name="niveau_urgence" class="form-control">
                                                    <option value="">Tous</option>
                                                    <option value="faible" {{ request('niveau_urgence') == 'faible' ? 'selected' : '' }}>Faible</option>
                                                    <option value="moyen" {{ request('niveau_urgence') == 'moyen' ? 'selected' : '' }}>Moyen</option>
                                                    <option value="urgent" {{ request('niveau_urgence') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                                                    <option value="critique" {{ request('niveau_urgence') == 'critique' ? 'selected' : '' }}>Critique</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Type de Panne</label>
                                                <select name="type_panne" class="form-control">
                                                    <option value="">Tous</option>
                                                    <option value="electricite" {{ request('type_panne') == 'electricite' ? 'selected' : '' }}>Électricité</option>
                                                    <option value="plomberie" {{ request('type_panne') == 'plomberie' ? 'selected' : '' }}>Plomberie</option>
                                                    <option value="infrastructure" {{ request('type_panne') == 'infrastructure' ? 'selected' : '' }}>Infrastructure</option>
                                                    <option value="batiment" {{ request('type_panne') == 'batiment' ? 'selected' : '' }}>Bâtiment</option>
                                                    <option value="menuiserie" {{ request('type_panne') == 'menuiserie' ? 'selected' : '' }}>Menuiserie</option>
                                                    <option value="climatisation" {{ request('type_panne') == 'climatisation' ? 'selected' : '' }}>Climatisation</option>
                                                    <option value="equipement" {{ request('type_panne') == 'equipement' ? 'selected' : '' }}>Équipement</option>
                                                    <option value="autre" {{ request('type_panne') == 'autre' ? 'selected' : '' }}>Autre</option>
                                                </select>
                                            </div>
                                        </div>
                                        @if(auth()->user()->hasRole(['admin', 'super_admin']))
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Service</label>
                                                <select name="service_id" class="form-control">
                                                    <option value="">Tous</option>
                                                    @foreach($services as $service)
                                                        <option value="{{ $service->id }}" {{ request('service_id') == $service->id ? 'selected' : '' }}>
                                                            {{ $service->nom }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Date début</label>
                                                <input type="date" name="date_debut" class="form-control" value="{{ request('date_debut') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Date fin</label>
                                                <input type="date" name="date_fin" class="form-control" value="{{ request('date_fin') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>&nbsp;</label><br>
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fas fa-search"></i> Filtrer
                                                </button>
                                                <a href="{{ route('pannes.index') }}" class="btn btn-secondary">
                                                    <i class="fas fa-redo"></i> Réinitialiser
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="pannesTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Service</th>
                                    <th>Type de Panne</th>
                                    <th>Matériel/Équipement</th>
                                    <th>Description</th>
                                    <th>Urgence</th>
                                    <th>Statut</th>
                                    <th>Date Déclaration</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pannes as $panne)
                                <tr>
                                    <td>
                                        <strong>{{ $panne->code_panne }}</strong>
                                    </td>
                                    <td>{{ $panne->service->nom ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge badge-secondary">{{ $panne->type_panne_libelle }}</span>
                                    </td>
                                    <td>{{ $panne->materiel_concerne ?? 'Non spécifié' }}</td>
                                    <td>{{ Str::limit($panne->description_panne, 60) }}</td>
                                    <td>{!! $panne->urgence_badge !!}</td>
                                    <td>{!! $panne->statut_badge !!}</td>
                                    <td>{{ $panne->date_declaration->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-sm btn-info dropdown-toggle" data-toggle="dropdown">
                                                Actions
                                            </button>
                                            <div class="dropdown-menu">
                                                @can('show Panne')
                                                <a class="dropdown-item" href="{{ route('pannes.show', $panne->id) }}">
                                                    <i class="fas fa-eye"></i> Détails
                                                </a>
                                                @endcan

                                                @can('modifier Panne')
                                                <a class="dropdown-item" href="{{ route('pannes.edit', $panne->id) }}">
                                                    <i class="fas fa-edit"></i> Modifier
                                                </a>
                                                @endcan

                                                @if($panne->peutCreerBesoin())
                                                @can('créer Besoin')
                                                <div class="dropdown-divider"></div>
                                                <a class="dropdown-item text-primary" href="{{ route('pannes.creer-besoin', $panne->id) }}">
                                                    <i class="fas fa-file-alt"></i> Créer État de Besoin
                                                </a>
                                                @endcan
                                                @endif

                                                @can('supprimer Panne')
                                                <div class="dropdown-divider"></div>
                                                <form action="{{ route('pannes.destroy', $panne->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette panne ?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger">
                                                        <i class="fas fa-trash"></i> Supprimer
                                                    </button>
                                                </form>
                                                @endcan
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center">Aucune panne trouvée</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $pannes->links() }}
                    </div>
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
    $('#pannesTable').DataTable({
        "paging": false,
        "searching": false,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/French.json"
        }
    });
});
</script>
@endpush
