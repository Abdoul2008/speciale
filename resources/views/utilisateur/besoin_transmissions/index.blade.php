@extends('index')
@section('content')

<!-- Start wrapper-->
 <div id="wrapper">

<!--End topbar header-->

<div class="clearfix"></div>

<div class="content-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12"> <!-- Pleine largeur -->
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
                        @can('créer modeles')
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Tableaux des Etats de besoins</div>
                        </div>
                        @endcan
                        <div class="table-responsive">
                            <table id="permissionsTable" class="display table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Libellé État</th>
                                            <th>Nombre de demandes</th>
                                            @can('valider etat_besoins')
                                            <th>Statut</th>
                                            @endcan
                                            <th>Date de création</th>
                                            <th>Créé par</th>
                                            @can('Imprimer etat_besoins')
                                            <th>Impressions</th>
                                            @endcan
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($groupedBesoins as $libelle => $besoins)
                                        <tr>
                                            <td>{{ $libelle }}</td>
                                            <td>{{ $besoins->count() }}</td>
                                            @can('valider etat_besoins')
                                            <td>
                                                {!! $besoins->first()->statut_badge !!}
                                                @php
                                                    $statut = $besoins->first()->statut;
                                                    $motif = $besoins->first()->motif_rejet;
                                                @endphp
                                                @if(($statut === 'rejete' || $statut === 'rejeté') && $motif)
                                                    <button type="button" class="btn btn-sm btn-danger ml-2"
                                                            data-toggle="modal"
                                                            data-target="#motifRejetModal{{ $besoins->first()->libelle_etat_id }}"
                                                            title="Voir le motif de rejet">
                                                        <i class="fas fa-info-circle"></i>
                                                    </button>
                                                @endif
                                            </td>
                                            @endcan
                                            <td>{{ $besoins->first()->created_at->format('d/m/Y') }}</td>
                                            <td>{{ $besoins->first()->users->name . ' ' . $besoins->first()->users->prename }}</td>
                                            @can('Imprimer etat_besoins')
                                            <td>
                                                <a class="btn btn-sm btn-outline-info"
                                                href="{{ route('utilisateur.besoins-transmissions.print', ['libelle_etat_id' => $besoins->first()->libelle_etat_id]) }}" target="_blank">
                                                    <i class="fa fa-print"></i>
                                                </a>
                                            </td>
                                            @endcan
                                            <td>
                                            @can('action etat_besoins')
                                            <div class="dropdown">
                                                @php
                                                    $besoin = $besoins->first(); // prend le premier élément du groupe
                                                @endphp
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenuButton{{ $besoin->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-sm" aria-labelledby="dropdownMenuButton{{ $besoin->id }}">
                                                    @can('modifier etat_besoins')
                                                    <a href="{{ route('utilisateur.besoins-transmissions.edit', $besoins->first()->libelle_etat_id) }}"
                                                    class="dropdown-item text-warning"
                                                    title="Modifier ce groupe de besoins">
                                                        <i class="fas fa-pencil-alt"></i>
                                                    </a>
                                                    @endcan
                                                    @can('show etat_besoins')
                                                    <a  class="dropdown-item text-success"
                                                        href="{{route('utilisateur.besoins-transmissions.show', $besoins->first()->libelle_etat_id)}}"> <i
                                                            class="fa fa-eye"></i></a>
                                                    @endcan
                                                    @can('supprimer etat_besoins')
                                                    <form action="{{ route('utilisateur.besoins-transmissions.destroy', $besoins->first()->libelle_etat_id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce groupe de besoins ?')">
                                                        @csrf
                                                        @method('DELETE') Modifier
                                                    </a>
                                                    @endcan
                                                    @can('show etat_besoins')
                                                    <a  class="dropdown-item text-success"
                                                        href="{{route('utilisateur.besoins-transmissions.show', $besoins->first()->libelle_etat_id)}}">
                                                        <i class="fa fa-eye"></i> Voir
                                                    </a>
                                                    @endcan

                                                    @can('valider etat_besoins')
                                                    <div class="dropdown-divider"></div>
                                                    <h6 class="dropdown-header">Changer le statut</h6>

                                                    @if($besoin->statut !== 'en_attente')
                                                    <a class="dropdown-item" href="#" onclick="event.preventDefault(); changeStatut('{{ $besoin->libelle_etat_id }}', 'en_attente')">
                                                        <i class="fas fa-clock text-secondary"></i> En attente
                                                    </a>
                                                    @endif

                                                    @if($besoin->statut !== 'en_cours')
                                                    <a class="dropdown-item" href="#" onclick="event.preventDefault(); changeStatut('{{ $besoin->libelle_etat_id }}', 'en_cours')">
                                                        <i class="fas fa-spinner text-warning"></i> En cours
                                                    </a>
                                                    @endif

                                                    @if($besoin->statut !== 'valide')
                                                    <a class="dropdown-item" href="#" onclick="event.preventDefault(); changeStatut('{{ $besoin->libelle_etat_id }}', 'valide')">
                                                        <i class="fas fa-check-circle text-success"></i> Valider
                                                    </a>
                                                    @endif

                                                    @if($besoin->statut !== 'rejete')
                                                    <a class="dropdown-item" href="#" onclick="event.preventDefault(); openRejetModal('{{ $besoin->libelle_etat_id }}')">
                                                        <i class="fas fa-times-circle text-danger"></i> Rejeter
                                                    </a>
                                                    @endif
                                                    @endcan

                                                    @can('supprimer etat_besoins')
                                                    <div class="dropdown-divider"></div>
                                                    <form action="{{ route('utilisateur.besoins-transmissions.destroy', $besoins->first()->libelle_etat_id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce groupe de besoins ?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger">
                                                            <i class="fas fa-trash-alt"></i> Supprimer
                                                        </button>
                                                    </form>
                                                    @endcan
                                                </div>
                                            </div>

                                            <!-- Forms cachés pour changement de statut -->
                                            <form id="statut-form-{{ $besoin->libelle_etat_id }}" action="{{ route('utilisateur.besoins-transmissions.update-statut', $besoin->libelle_etat_id) }}" method="POST" style="display: none;">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="statut" id="statut-input-{{ $besoin->libelle_etat_id }}">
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
  </div><!--End wrapper-->

<!-- Modals pour afficher le motif de rejet -->
@foreach($groupedBesoins as $libelle => $besoins)
    @php
        $statut = $besoins->first()->statut;
        $motif = $besoins->first()->motif_rejet;
    @endphp
    @if(($statut === 'rejete' || $statut === 'rejeté') && $motif)
    <div class="modal fade" id="motifRejetModal{{ $besoins->first()->libelle_etat_id }}" tabindex="-1" role="dialog" aria-labelledby="motifRejetModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="motifRejetModalLabel">
                        <i class="fas fa-exclamation-triangle"></i> Motif de Rejet
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <strong>État de besoin :</strong> {{ $libelle }}
                    </div>
                    <p><strong>Motif du rejet :</strong></p>
                    <p class="border p-3 bg-light">{{ $motif }}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>
    @endif
@endforeach

<!-- Modal de Rejet -->
<div class="modal fade" id="rejetModal" tabindex="-1" role="dialog" aria-labelledby="rejetModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="rejetModalLabel">Rejeter l'état de besoins</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="rejetForm" method="POST">
                @csrf
                <div class="modal-body">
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
function changeStatut(libelleEtatId, statut) {
    document.getElementById('statut-input-' + libelleEtatId).value = statut;
    document.getElementById('statut-form-' + libelleEtatId).submit();
}

function openRejetModal(libelleEtatId) {
    const form = document.getElementById('rejetForm');
    form.action = '{{ url("besoins") }}/' + libelleEtatId + '/rejeter';
    $('#rejetModal').modal('show');
}
</script>

@endsection

