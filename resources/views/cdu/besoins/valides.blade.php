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
                        <div id="success-message" style="background-color: green; color: white; padding: 10px; border-radius: 5px; margin: 10px;">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div id="error-message" class="alert alert-danger" style="margin: 10px;">{{ $errors->first() }}</div>
                    @endif

                    @if(session('error'))
                        <div id="custom-error-message" class="alert alert-danger"
                             style="background-color: rgb(230, 15, 122); color: white; padding: 10px; border-radius: 5px; margin: 10px;">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">
                                <h4><i class="fas fa-check-circle text-success"></i> CDU - États de Besoins Validés</h4>
                                <small class="text-muted">Liste de tous les états de besoins validés</small>
                            </div>
                            <div>
                                <a href="{{ route('cdu.besoins.index') }}" class="btn btn-primary">
                                    <i class="fas fa-list"></i> En attente
                                </a>
                                <a href="{{ route('cdu.besoins.valides') }}" class="btn btn-success">
                                    <i class="fas fa-check-circle"></i> Validés
                                </a>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table id="besoinsValidesCDUTable" class="display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>N° Groupe</th>
                                        <th>Libellé État</th>
                                        <th>Type Parc</th>
                                        <th>Nombre de demandes</th>
                                        <th>Statut</th>
                                        <th>Date de création</th>
                                        <th>Créé par</th>
                                        <th>Service</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($groupedBesoins as $libelle_etat_id => $besoins)
                                    @php
                                        $premier = $besoins->first();
                                        // Déterminer le statut (etat pour armement, statut pour auto/info)
                                        $statut = $premier->statut ?? $premier->etat ?? 'en_attente';
                                    @endphp
                                    <tr>
                                        <td><strong>{{ $premier->numero_groupe }}</strong></td>
                                        <td>{{ $premier->libelle_etat }}</td>
                                        <td><span class="badge badge-primary">{{ $premier->type_parc }}</span></td>
                                        <td><span class="badge badge-info">{{ $besoins->count() }} article(s)</span></td>
                                        <td><span class="badge badge-success">Validé</span></td>
                                        <td>{{ $premier->created_at->format('d/m/Y H:i') }}</td>
                                        <td>{{ $premier->users->name ?? 'N/A' }} {{ $premier->users->prename ?? '' }}</td>
                                        <td>{{ $premier->users->services->nom ?? 'N/A' }}</td>
                                        <td>
                                            @can('voir CDU')
                                            <a class="btn btn-sm btn-info" href="{{ route('cdu.besoins.show', $libelle_etat_id) }}" title="Voir détails">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                            @endcan
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="9" class="text-center">
                                            <div class="alert alert-info">
                                                <i class="fas fa-info-circle"></i> Aucun état de besoins validé pour le moment.
                                            </div>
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
</div><!--End wrapper-->

@endsection

<script>
$(document).ready(function() {
    $('#besoinsValidesCDUTable').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/French.json"
        },
        "order": [[5, "desc"]]
    });
});
</script>
