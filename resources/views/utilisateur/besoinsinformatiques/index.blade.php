@extends('index')
@section('content')

<!-- Start wrapper-->
 <div id="wrapper">

<!--End topbar header-->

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
                        @can('créer Etat besoins informatiques')
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Tableaux des Etats de besoins informatiques</div>
                        </div>
                        @endcan
                        <div class="table-responsive">
                            <table id="permissionsTable" class="display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Libellé État</th>
                                        <th>Nombre de demandes</th>
                                        @can('valider Etat besoins informatiques')
                                        <th>État du Dossier</th>
                                        @endcan
                                        <th>Date de création</th>
                                        <th>Créé par</th>
                                        @can('Imprimer Etat besoins informatiques')
                                        <th>Impression</th>
                                        @endcan
                                        @can('action Etat besoins informatiques')
                                        <th>Actions</th>
                                        @endcan
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($groupedBesoinsInfos as $libelleInfo => $besoinInfos)
                                    <tr>
                                        <td>{{ $libelleInfo }}</td>
                                        <td>{{ $besoinInfos->count() }}</td>
                                        @can('valider Etat besoins informatiques')
                                        <td>
                                            @php
                                                $statut = $besoinInfos->first()->statut;
                                                $motif = $besoinInfos->first()->motif_rejet;
                                                $badge = match($statut) {
                                                    'valide', 'validé' => '<span class="badge bg-success">Validé</span>',
                                                    'rejete', 'rejeté' => '<span class="badge bg-danger">Rejeté</span>',
                                                    'en_cours' => '<span class="badge bg-warning">En cours</span>',
                                                    default => '<span class="badge bg-secondary">En attente</span>',
                                                };
                                            @endphp
                                            {!! $badge !!}
                                            @if(($statut === 'rejete' || $statut === 'rejeté') && $motif)
                                                <button type="button" class="btn btn-sm btn-link text-danger p-0 ml-2" data-toggle="modal" data-target="#motifRejetModalInfo{{ $besoinInfos->first()->libelle_info_id }}" title="Voir le motif de rejet">
                                                    <i class="fas fa-info-circle"></i>
                                                </button>
                                            @endif
                                        </td>
                                        @endcan
                                        <td>{{ $besoinInfos->first()->created_at->format('d/m/Y') }}</td>
                                        <td>{{ $besoinInfos->first()->users->name }} {{ $besoinInfos->first()->users->prename }}</td>
                                        @can('Imprimer Etat besoins informatiques')
                                        <td>
                                            <a class="btn btn-sm btn-outline-info"
                                               href="{{ route('utilisateur.besoinsinformatiques.print', ['libelle_etat_info_id' => $besoinInfos->first()->libelle_etat_info_id]) }}" target="_blank">
                                                <i class="fa fa-print"></i>
                                            </a>
                                        </td>
                                        @endcan
                                        <td>
                                            @can('action Etat besoins informatiques')
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenuButton{{ $besoinInfos->first()->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu p-1 text-center"
                                                    style="min-width:auto !important; width:auto !important;" aria-labelledby="dropdownMenuButton{{ $besoinInfos->first()->id }}">
                                                    @can('modifier Etat besoins informatiques')
                                                    <a href="{{ route('utilisateur.besoinsinformatiques.edit', $besoinInfos->first()->libelle_etat_info_id) }}"
                                                       class="dropdown-item px-2 py-1 text-warning" style="width:30px;">
                                                        <i class="fas fa-pencil-alt"></i>
                                                    </a>
                                                    @endcan
                                                    @can('show Etat besoins informatiques')
                                                    <a class="dropdown-item px-2 py-1 text-success" style="width:30px;"
                                                       href="{{ route('utilisateur.besoinsinformatiques.show', $besoinInfos->first()->libelle_etat_info_id) }}">
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                    @endcan
                                                    @can('supprimer Etat besoins informatiques')
                                                    <form action="{{ route('utilisateur.besoinsinformatiques.destroy', $besoinInfos->first()->libelle_etat_info_id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce groupe de besoins ?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item px-2 py-1 text-danger" style="width:30px;">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </form>
                                                    @endcan
                                                </div>
                                            </div>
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

<!-- Modals pour afficher le motif de rejet -->
@foreach($groupedBesoinsInfos as $libelleInfo => $besoinInfos)
    @php
        $statut = $besoinInfos->first()->statut;
        $motif = $besoinInfos->first()->motif_rejet;
    @endphp
    @if(($statut === 'rejete' || $statut === 'rejeté') && $motif)
    <div class="modal fade" id="motifRejetModalInfo{{ $besoinInfos->first()->libelle_info_id }}" tabindex="-1" role="dialog" aria-labelledby="motifRejetModalInfoLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="motifRejetModalInfoLabel">
                        <i class="fas fa-exclamation-triangle"></i> Motif de Rejet
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <strong>État de besoin :</strong> {{ $libelleInfo }}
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

@endsection
