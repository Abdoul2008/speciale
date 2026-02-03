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
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">
                                État des Besoins Informatiques N°{{ $besoinsInfos->first()->numero_groupe_info }}
                                <small class="d-block text-muted">Date : {{ $besoinsInfos->first()->created_at->format('d/m/Y') }}</small>
                            </div>
                            <div>
                                <a href="{{ route('utilisateur.besoinsinformatiques.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Retour
                                </a>
                                @if($besoinsInfos->first()->statut === 'en attente')
                                <a href="{{ route('utilisateur.besoinsinformatiques.edit', $besoinsInfos->first()->libelle_etat_info_id) }}" class="btn btn-warning ml-2">
                                    <i class="fas fa-edit"></i> Modifier
                                </a>
                                @endif
                                <a href="{{ route('utilisateur.besoinsinformatiques.print', $besoinsInfos->first()->libelle_etat_info_id) }}" class="btn btn-primary ml-2" target="_blank">
                                    <i class="fas fa-print"></i> Imprimer
                                </a>
                            </div>
                        </div>
                        <hr>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="info-box">
                                    <h5>Informations Générales</h5>
                                    <div class="border p-3 rounded">
                                        <div class="mb-2">
                                            <strong>Demandeur:</strong>
                                            <span class="float-right">{{ $besoinsInfos->first()->users->name }} {{ $besoinsInfos->first()->users->prename }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Statut:</strong>
                                            @php
                                                $statut = $besoinsInfos->first()->statut;
                                                $badge = match($statut) {
                                                    'valide', 'validé' => '<span class="badge badge-success">Validé</span>',
                                                    'rejete', 'rejeté' => '<span class="badge badge-danger">Rejeté</span>',
                                                    'en_cours' => '<span class="badge badge-warning">En cours</span>',
                                                    default => '<span class="badge badge-secondary">En attente</span>',
                                                };
                                            @endphp
                                            <span class="float-right">{!! $badge !!}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Libellé:</strong>
                                            <span class="float-right">{{ $besoinsInfos->first()->libelle_etat_info }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tableau des besoins -->
                        <h5 class="mb-3">Désignations</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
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
                                    @foreach($besoinsInfos as $index => $besoinInfo)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $besoinInfo->designation_info }}</td>
                                        <td>{{ number_format($besoinInfo->quantite_info, 0, ',', ' ') }}</td>
                                        <td>{{ number_format($besoinInfo->prix_unit_info, 2, ',', ' ') }} €</td>
                                        <td class="font-weight-bold">{{ number_format($besoinInfo->prix_total_info, 2, ',', ' ') }} €</td>
                                    </tr>
                                    @endforeach
                                    <tr class="table-active">
                                        <td colspan="4" class="text-right font-weight-bold">Total Général :</td>
                                        <td class="font-weight-bold">{{ number_format($besoinsInfos->sum('prix_total_info'), 2, ',', ' ') }} €</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        @if($besoinsInfos->first()->motif_rejet)
                        <div class="alert alert-danger mt-3">
                            <h5><i class="fas fa-exclamation-triangle"></i> Motif de rejet</h5>
                            <p>{{ $besoinsInfos->first()->motif_rejet }}</p>
                        </div>
                        @endif

                        <!-- Signatures -->
                        <div class="row mt-5">
                            <div class="col-md-4 text-center">
                                <div class="signature-box">
                                    <p class="mb-5">Le Demandeur</p>
                                    <p class="border-top pt-2">{{ $besoinsInfos->first()->users->name }} {{ $besoinsInfos->first()->users->prename }}</p>
                                </div>
                            </div>
                            <div class="col-md-4 offset-md-4 text-center">
                                <div class="signature-box">
                                    <p class="mb-5">Le Chef de Service</p>
                                    <p class="border-top pt-2"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div><!--End wrapper-->

@endsection
