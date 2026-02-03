@extends('index')
@section('content')

<!-- Start wrapper-->
<div id="wrapper">

    <div class="clearfix"></div>

    <div class="content-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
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

                        <div class="card-body">
                            @can('Gestion maintenances armes')
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="card-title m-0">Liste des Maintenances d'Armes</div>
                                    <a href="{{ route('utilisateur.maintenance-armes.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus"></i> Nouvelle Maintenance
                                    </a>
                                </div>
                            @endcan

                            <div class="table-responsive">
                                <table id="maintenancesTable" class="display table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>N° Maintenance</th>
                                            <th>Arme / N° Série</th>
                                            <th>Problème Signalé</th>
                                            <th>Statut</th>
                                            <th>Date Début</th>
                                            <th>Date Fin</th>
                                            <th>Coût Total</th>
                                            <th>Pièce Jointe</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($maintenances as $maintenance)
                                            <tr>
                                                <td><strong>{{ $maintenance->numero_maintenance }}</strong></td>
                                                <td>
                                                    @if($maintenance->arme_id && $maintenance->arme)
                                                        <span class="badge badge-info">
                                                            <i class="fas fa-gun"></i>
                                                            {{ $maintenance->arme->numero_serie ?? 'N/A' }}
                                                        </span>
                                                    @else
                                                        <span class="badge badge-secondary">
                                                            {{ $maintenance->numero_serie_arme ?? 'Non renseigné' }}
                                                        </span>
                                                    @endif
                                                </td>
                                                <td>{{ \Illuminate\Support\Str::limit($maintenance->probleme_signale, 50) }}</td>
                                                <td>{!! $maintenance->statut_badge !!}</td>
                                                <td>{{ $maintenance->date_debut ? $maintenance->date_debut->format('d/m/Y') : 'N/A' }}</td>
                                                <td>{{ $maintenance->date_fin ? $maintenance->date_fin->format('d/m/Y') : '-' }}</td>
                                                <td>
                                                    <strong>{{ number_format($maintenance->cout_total, 0, ',', ' ') }} FCFA</strong>
                                                </td>
                                                <td>
                                                    @if($maintenance->piece_jointe)
                                                        <a href="{{ asset('storage/' . $maintenance->piece_jointe) }}"
                                                           target="_blank"
                                                           class="btn btn-sm btn-success"
                                                           title="Télécharger">
                                                            <i class="fas fa-download"></i>
                                                        </a>
                                                    @else
                                                        <span class="badge badge-light">Aucune</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @can('Gestion maintenances armes')
                                                        <div class="dropdown">
                                                            <button class="btn btn-sm btn-primary dropdown-toggle"
                                                                    type="button"
                                                                    id="dropdownMenu{{ $maintenance->id }}"
                                                                    data-toggle="dropdown"
                                                                    aria-haspopup="true"
                                                                    aria-expanded="false">
                                                                Actions
                                                            </button>
                                                            <div class="dropdown-menu" aria-labelledby="dropdownMenu{{ $maintenance->id }}">
                                                                <a class="dropdown-item text-success"
                                                                   href="{{ route('utilisateur.maintenance-armes.show', $maintenance->id) }}">
                                                                    <i class="fa fa-eye"></i> Voir
                                                                </a>
                                                                <a class="dropdown-item text-warning"
                                                                   href="{{ route('utilisateur.maintenance-armes.edit', $maintenance->id) }}">
                                                                    <i class="fas fa-edit"></i> Modifier
                                                                </a>
                                                                <form action="{{ route('utilisateur.maintenance-armes.destroy', $maintenance->id) }}"
                                                                      method="POST"
                                                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette maintenance ?');"
                                                                      class="d-inline">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="dropdown-item text-danger">
                                                                        <i class="fas fa-trash-alt"></i> Supprimer
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    @endcan
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="9" class="text-center">
                                                    <div class="alert alert-info">Aucune maintenance d'arme enregistrée.</div>
                                                </td>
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
</div>

<script>
    $(document).ready(function() {
        $('#maintenancesTable').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/French.json"
            },
            "order": [[4, "desc"]]
        });

        // Auto-hide success messages
        setTimeout(function() {
            $('#success-message, #error-message, #custom-error-message').fadeOut('slow');
        }, 5000);
    });
</script>

@endsection
