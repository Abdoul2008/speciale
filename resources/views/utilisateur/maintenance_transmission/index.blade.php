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
                    <h3 class="card-title">Historique des Maintenances Transmission</h3>
                    <div class="card-tools">
                        @can('créer Maintenance Transmission')
                        <a href="{{ route('utilisateur.maintenance-transmission.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Nouvelle Maintenance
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

                    <table id="maintenanceTable" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>N° Maintenance</th>
                                <th>Matériel</th>
                                <th>Problème</th>
                                <th>Date Début</th>
                                <th>Date Fin</th>
                                <th>Statut</th>
                                <th>Coût Total</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($maintenances as $maintenance)
                            <tr>
                                <td>{{ $maintenance->numero_maintenance }}</td>
                                <td>{{ $maintenance->materiel_display }}</td>
                                <td>{{ Str::limit($maintenance->probleme_signale, 50) }}</td>
                                <td>{{ $maintenance->date_debut->format('d/m/Y') }}</td>
                                <td>{{ $maintenance->date_fin ? $maintenance->date_fin->format('d/m/Y') : '-' }}</td>
                                <td>{!! $maintenance->statut_badge !!}</td>
                                <td>{{ number_format($maintenance->cout_total, 0, ',', ' ') }} FCFA</td>
                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm btn-info dropdown-toggle" data-toggle="dropdown">
                                            Actions
                                        </button>
                                        <div class="dropdown-menu">
                                            @can('show Maintenance Transmission')
                                            <a class="dropdown-item" href="{{ route('utilisateur.maintenance-transmission.show', $maintenance->id) }}">
                                                <i class="fas fa-eye"></i> Voir
                                            </a>
                                            @endcan

                                            @can('modifier Maintenance Transmission')
                                            <a class="dropdown-item" href="{{ route('utilisateur.maintenance-transmission.edit', $maintenance->id) }}">
                                                <i class="fas fa-edit"></i> Modifier
                                            </a>
                                            @endcan

                                            @can('changer statut Maintenance Transmission')
                                            <div class="dropdown-divider"></div>
                                            <h6 class="dropdown-header">Changer le statut</h6>

                                            @if($maintenance->statut !== 'en_cours')
                                            <a class="dropdown-item" href="#" onclick="event.preventDefault(); changeStatut({{ $maintenance->id }}, 'en_cours')">
                                                <i class="fas fa-spinner text-warning"></i> En cours
                                            </a>
                                            @endif

                                            @if($maintenance->statut !== 'repare')
                                            <a class="dropdown-item" href="#" onclick="event.preventDefault(); changeStatut({{ $maintenance->id }}, 'repare')">
                                                <i class="fas fa-check-circle text-success"></i> Réparé
                                            </a>
                                            @endif

                                            @if($maintenance->statut !== 'declasse')
                                            <a class="dropdown-item" href="#" onclick="event.preventDefault(); changeStatut({{ $maintenance->id }}, 'declasse')">
                                                <i class="fas fa-times-circle text-danger"></i> Déclassé
                                            </a>
                                            @endif
                                            @endcan

                                            @can('supprimer Maintenance Transmission')
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); if(confirm('Êtes-vous sûr?')) document.getElementById('delete-form-{{ $maintenance->id }}').submit();">
                                                <i class="fas fa-trash"></i> Supprimer
                                            </a>
                                            @endcan
                                        </div>
                                    </div>

                                    @can('supprimer Maintenance Transmission')
                                    <form id="delete-form-{{ $maintenance->id }}" action="{{ route('utilisateur.maintenance-transmission.destroy', $maintenance->id) }}" method="POST" style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                    @endcan

                                    <form id="statut-form-{{ $maintenance->id }}" action="{{ route('utilisateur.maintenance-transmission.update-statut', $maintenance->id) }}" method="POST" style="display: none;">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="statut" id="statut-input-{{ $maintenance->id }}">
                                        <input type="hidden" name="date_fin" value="{{ now()->format('Y-m-d') }}">
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#maintenanceTable').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/French.json"
        },
        "order": [[0, "desc"]]
    });
});

function changeStatut(maintenanceId, statut) {
    document.getElementById('statut-input-' + maintenanceId).value = statut;
    document.getElementById('statut-form-' + maintenanceId).submit();
}
</script>
</div>
</div>

@endsection
