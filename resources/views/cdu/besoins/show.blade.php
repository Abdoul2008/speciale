@extends('index')

@section('content')
<!-- Start wrapper-->
<div id="wrapper">

<div class="clearfix"></div>

<div class="content-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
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

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">
                                <h4><i class="fas fa-file-alt"></i> État des Besoins N°{{ $besoins->first()->numero_groupe }}</h4>
                                <small class="d-block text-muted">Date : {{ $besoins->first()->created_at->format('d/m/Y à H:i') }}</small>
                            </div>
                            <div>
                                <a href="{{ route('cdu.besoins.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Retour à la liste
                                </a>
                            </div>
                        </div>
                        <hr>

                        @php
                            $premier = $besoins->first();
                            $statut = $premier->statut ?? $premier->etat ?? 'en_attente';
                            $motifRejet = $premier->motif_rejet ?? $premier->observeBarme ?? null;
                        @endphp

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="info-box">
                                    <h5><i class="fas fa-info-circle"></i> Informations Générales</h5>
                                    <div class="border p-3 rounded">
                                        <div class="mb-2">
                                            <strong>Demandeur:</strong>
                                            <span class="float-right">{{ $besoins->first()->users->name ?? 'N/A' }} {{ $besoins->first()->users->prename ?? '' }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Service:</strong>
                                            <span class="float-right">{{ $besoins->first()->users->services->nom ?? 'Non spécifié' }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Statut:</strong>
                                            <span class="float-right">
                                                @php
                                                    $badge = match($statut) {
                                                        'valide', 'validé' => '<span class="badge badge-success">Validé</span>',
                                                        'rejete', 'rejeté' => '<span class="badge badge-danger">Rejeté</span>',
                                                        'en_cours' => '<span class="badge badge-warning">En cours</span>',
                                                        default => '<span class="badge badge-secondary">En attente</span>',
                                                    };
                                                @endphp
                                                {!! $badge !!}
                                            </span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Libellé:</strong>
                                            <span class="float-right">{{ $besoins->first()->libelle_etat }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-box">
                                    <h5><i class="fas fa-cog"></i> Actions CDU</h5>
                                    <div class="border p-3 rounded">
                                        @can('valider CDU')
                                        @if($statut !== 'valide' && $statut !== 'validé')
                                        <form action="{{ route('cdu.besoins.valider', $besoins->first()->libelle_etat_id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-block mb-2" onclick="return confirm('Valider cet état de besoins ?')">
                                                <i class="fas fa-check-circle"></i> Valider cet état de besoins
                                            </button>
                                        </form>
                                        @endif
                                        @endcan

                                        @can('mettre en cours CDU')
                                        @if($statut === 'en_attente' || $statut === 'en attente')
                                        <form action="{{ route('cdu.besoins.mettre-en-cours', $besoins->first()->libelle_etat_id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-warning btn-block mb-2" onclick="return confirm('Mettre en cours de traitement ?')">
                                                <i class="fas fa-spinner"></i> Mettre en cours
                                            </button>
                                        </form>
                                        @endif
                                        @endcan

                                        @can('rejeter CDU')
                                        @if($statut !== 'rejete' && $statut !== 'rejeté')
                                        <button type="button" class="btn btn-danger btn-block mb-2" onclick="openRejetModal('{{ $besoins->first()->libelle_etat_id }}')">
                                            <i class="fas fa-times-circle"></i> Rejeter cet état de besoins
                                        </button>
                                        @endif
                                        @endcan
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if(($statut === 'rejete' || $statut === 'rejeté') && $motifRejet)
                        <div class="alert alert-danger" role="alert">
                            <h5 class="alert-heading"><i class="fas fa-times-circle"></i> Demande Rejetée</h5>
                            <hr>
                            <p class="mb-0"><strong>Motif du rejet:</strong> {{ $motifRejet }}</p>
                        </div>
                        @endif

                        <!-- Tableau des besoins -->
                        <h5 class="mb-3"><i class="fas fa-list"></i> Détail des Désignations</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="bg-light">
                                    <tr>
                                        <th width="5%">N°</th>
                                        <th width="45%">Désignation</th>
                                        <th width="15%">Quantité</th>
                                        <th width="15%">Prix Unitaire</th>
                                        <th width="20%">Prix Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($besoins as $index => $besoin)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $besoin->designation }}</td>
                                        <td>{{ number_format($besoin->quantite, 0, ',', ' ') }}</td>
                                        <td>{{ number_format($besoin->prix_unit, 2, ',', ' ') }} FCFA</td>
                                        <td class="font-weight-bold">{{ number_format($besoin->prix_total, 2, ',', ' ') }} FCFA</td>
                                    </tr>
                                    @endforeach
                                    <tr class="table-active">
                                        <td colspan="4" class="text-right font-weight-bold">Total Général :</td>
                                        <td class="font-weight-bold text-success" style="font-size: 1.1em;">
                                            {{ number_format($besoins->sum('prix_total'), 2, ',', ' ') }} FCFA
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Observations -->
                        @if($besoins->first()->observeB)
                        <div class="mt-3">
                            <h5><i class="fas fa-comment"></i> Observations</h5>
                            <div class="border p-3 rounded bg-light">
                                {{ $besoins->first()->observeB }}
                            </div>
                        </div>
                        @endif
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
function openRejetModal(libelleEtatId) {
    const form = document.getElementById('rejetFormCDU');
    form.action = '{{ url("cdu/besoins") }}/' + libelleEtatId + '/rejeter';
    $('#rejetModalCDU').modal('show');
}
</script>

@endsection
