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
                                <h4><i class="fas fa-clipboard-check"></i> CDU - Gestion des États de Besoins</h4>
                                <small class="text-muted">Validation et traitement de tous les états de besoins</small>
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
                            <table id="besoinsCDUTable" class="display table table-striped table-hover">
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
                                    @foreach($groupedBesoins as $libelle_etat_id => $besoins)
                                    @php
                                        $premier = $besoins->first();
                                        // Déterminer le statut (etat pour armement, statut pour auto/info)
                                        $statut = $premier->statut ?? $premier->etat ?? 'en_attente';
                                        // Badge de statut
                                        $badge = match($statut) {
                                            'valide', 'validé' => '<span class="badge badge-success">Validé</span>',
                                            'rejete', 'rejeté' => '<span class="badge badge-danger">Rejeté</span>',
                                            'en_cours' => '<span class="badge badge-warning">En cours</span>',
                                            default => '<span class="badge badge-secondary">En attente</span>',
                                        };
                                    @endphp
                                    <tr>
                                        <td><strong>{{ $premier->numero_groupe }}</strong></td>
                                        <td>{{ $premier->libelle_etat }}</td>
                                        <td><span class="badge badge-primary">{{ $premier->type_parc }}</span></td>
                                        <td><span class="badge badge-info">{{ $besoins->count() }} article(s)</span></td>
                                        <td>{!! $badge !!}</td>
                                        <td>{{ $premier->created_at->format('d/m/Y H:i') }}</td>
                                        <td>{{ $premier->users->name ?? 'N/A' }} {{ $premier->users->prename ?? '' }}</td>
                                        <td>{{ $premier->users->services->nom ?? 'N/A' }}</td>
                                        <td>
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-sm btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu">
                                                    @can('voir CDU')
                                                    <a class="dropdown-item text-info" href="{{ route('cdu.besoins.show', $libelle_etat_id) }}">
                                                        <i class="fa fa-eye"></i> Voir détails
                                                    </a>
                                                    <div class="dropdown-divider"></div>
                                                    @endcan

                                                    @can('valider CDU')
                                                    @if($statut !== 'valide' && $statut !== 'validé')
                                                    <a class="dropdown-item text-success" href="#"
                                                       onclick="event.preventDefault(); if(confirm('Êtes-vous sûr de vouloir valider cet état de besoins ?')) document.getElementById('valider-form-{{ $libelle_etat_id }}').submit();">
                                                        <i class="fas fa-check-circle"></i> Valider
                                                    </a>
                                                    @endif
                                                    @endcan

                                                    @can('mettre en cours CDU')
                                                    @if($statut === 'en_attente' || $statut === 'en attente')
                                                    <a class="dropdown-item text-warning" href="#"
                                                       onclick="event.preventDefault(); if(confirm('Mettre cet état de besoins en cours de traitement ?')) document.getElementById('en-cours-form-{{ $libelle_etat_id }}').submit();">
                                                        <i class="fas fa-spinner"></i> Mettre en cours
                                                    </a>
                                                    @endif
                                                    @endcan

                                                    @can('rejeter CDU')
                                                    @if($statut !== 'rejete' && $statut !== 'rejeté')
                                                    <a class="dropdown-item text-danger" href="#" onclick="openRejetModal('{{ $libelle_etat_id }}')">
                                                        <i class="fas fa-times-circle"></i> Rejeter
                                                    </a>
                                                    @endif
                                                    @endcan
                                                </div>
                                            </div>

                                            <!-- Formulaires cachés -->
                                            @can('valider CDU')
                                            <form id="valider-form-{{ $libelle_etat_id }}" action="{{ route('cdu.besoins.valider', $libelle_etat_id) }}" method="POST" style="display: none;">
                                                @csrf
                                            </form>
                                            @endcan

                                            @can('mettre en cours CDU')
                                            <form id="en-cours-form-{{ $libelle_etat_id }}" action="{{ route('cdu.besoins.mettre-en-cours', $libelle_etat_id) }}" method="POST" style="display: none;">
                                                @csrf
                                            </form>
                                            @endcan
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
    </div>
</div>
</div><!--End wrapper-->

<!-- Modal de Rejet -->
<div class="modal fade" id="rejetModalCDU" tabindex="-1" role="dialog" aria-labelledby="rejetModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="rejetModalLabel">Rejeter l'état de besoins</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="rejetFormCDU" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i> Cette action rejettera définitivement cet état de besoins.
                    </div>
                    <div class="form-group">
                        <label for="motif_rejet">Motif de rejet <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="motif_rejet" name="motif_rejet" rows="4"
                                  placeholder="Veuillez préciser le motif du rejet (minimum 10 caractères, maximum 200)"
                                  required minlength="10" maxlength="200"></textarea>
                        <small class="form-text text-muted">Entre 10 et 200 caractères requis</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger">Confirmer le rejet</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#besoinsCDUTable').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/French.json"
        },
        "order": [[4, "desc"]]
    });
});

function openRejetModal(libelleEtatId) {
    const form = document.getElementById('rejetFormCDU');
    form.action = '{{ url("cdu/besoins") }}/' + libelleEtatId + '/rejeter';
    $('#rejetModalCDU').modal('show');
}
</script>

@endsection
