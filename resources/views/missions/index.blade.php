@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-tasks"></i> Gestion des Missions
                    </h5>
                    @can('mission.create')
                    <a href="{{ route('missions.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nouvelle Mission
                    </a>
                    @endcan
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert">
                                <span>&times;</span>
                            </button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover" id="missionsTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Chef de Mission</th>
                                    <th>Date Début</th>
                                    <th>Durée</th>
                                    <th>Date Fin</th>
                                    <th>Éléments</th>
                                    <th>Parcs Concernés</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($missions as $mission)
                                <tr>
                                    <td>{{ $mission->id }}</td>
                                    <td>
                                        <strong>{{ $mission->prenom_chef }} {{ $mission->nom_chef }}</strong>
                                    </td>
                                    <td>{{ $mission->date_debut->format('d/m/Y') }}</td>
                                    <td>{{ $mission->nombre_mois }} mois</td>
                                    <td>{{ $mission->date_fin->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ $mission->nombre_elements }}</span>
                                    </td>
                                    <td>
                                        @php
                                            $parcs = $mission->demandes->pluck('type_parc')->unique();
                                        @endphp
                                        @foreach($parcs as $parc)
                                            <span class="badge bg-secondary">{{ ucfirst($parc) }}</span>
                                        @endforeach
                                    </td>
                                    <td>
                                        @if($mission->statut === 'en_cours')
                                            <span class="badge bg-primary">En cours</span>
                                        @elseif($mission->statut === 'terminee')
                                            <span class="badge bg-success">Terminée</span>
                                        @else
                                            <span class="badge bg-danger">Annulée</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            @can('mission.view')
                                            <a href="{{ route('missions.show', $mission) }}"
                                               class="btn btn-info" title="Voir">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @endcan
                                            @can('mission.edit')
                                            <a href="{{ route('missions.edit', $mission) }}"
                                               class="btn btn-warning" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @endcan
                                            @can('mission.delete')
                                            <form action="{{ route('missions.destroy', $mission) }}"
                                                  method="POST" class="d-inline"
                                                  onsubmit="return confirm('Voulez-vous vraiment supprimer cette mission ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" title="Supprimer">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center">Aucune mission enregistrée</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $missions->links() }}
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
        $('#missionsTable').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.11.5/i18n/fr-FR.json"
            },
            "paging": false,
            "info": false
        });
    });
</script>
@endpush
