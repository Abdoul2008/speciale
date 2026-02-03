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
                                <h4><i class="fas fa-gun"></i> État des Besoins Armement</h4>
                                <small class="d-block text-muted">Date : {{ $besoins->first()->created_at->format('d/m/Y à H:i') }}</small>
                            </div>
                            <div>
                                <a href="{{ route('tresorier.besoins.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Retour
                                </a>
                                <a href="{{ route('tresorier.besoins.armement.print', $besoins->first()->libelle_etatarme_id) }}" class="btn btn-info" target="_blank">
                                    <i class="fas fa-print"></i> Imprimer
                                </a>
                                @can('valider paiements')
                                <form action="{{ route('tresorier.besoins.armement.valider-paiement', $besoins->first()->libelle_etatarme_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir valider ce paiement ?');">
                                    @csrf
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-check-circle"></i> Valider Paiement
                                    </button>
                                </form>
                                @endcan
                            </div>
                        </div>
                        <hr>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="info-box">
                                    <h5><i class="fas fa-info-circle"></i> Informations Générales</h5>
                                    <div class="border p-3 rounded bg-light">
                                        <div class="mb-2">
                                            <strong>Demandeur:</strong>
                                            <span class="float-right">{{ $besoins->first()->users->name ?? 'N/A' }} {{ $besoins->first()->users->prename ?? '' }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Service:</strong>
                                            <span class="float-right">{{ $besoins->first()->users->services->libelle ?? 'Non spécifié' }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Statut:</strong>
                                            <span class="float-right">
                                                <span class="badge badge-success">Validé par CDU</span>
                                            </span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Libellé:</strong>
                                            <span class="float-right">{{ $besoins->first()->libelle_etatarme }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-box">
                                    <h5><i class="fas fa-calculator"></i> Récapitulatif Financier</h5>
                                    <div class="border p-3 rounded bg-danger text-white">
                                        <div class="mb-2">
                                            <strong>Nombre de demandes:</strong>
                                            <span class="float-right">{{ $besoins->count() }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Montant total:</strong>
                                            <h3 class="float-right mb-0">{{ number_format($besoins->sum('prix_totalarme'), 0, ',', ' ') }} FCFA</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <h5><i class="fas fa-list"></i> Détails des Besoins</h5>
                            <table class="table table-bordered table-striped">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>N°</th>
                                        <th>Désignation</th>
                                        <th>Quantité</th>
                                        <th>Prix Unitaire (FCFA)</th>
                                        <th>Prix Total (FCFA)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($besoins as $index => $besoin)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $besoin->designationarme }}</td>
                                        <td>{{ $besoin->quantitearme }}</td>
                                        <td class="text-right">{{ number_format($besoin->prix_unitarme, 0, ',', ' ') }}</td>
                                        <td class="text-right"><strong>{{ number_format($besoin->prix_totalarme, 0, ',', ' ') }}</strong></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-light font-weight-bold">
                                    <tr>
                                        <td colspan="4" class="text-right">TOTAL GÉNÉRAL</td>
                                        <td class="text-right text-danger">
                                            <h5 class="mb-0">{{ number_format($besoins->sum('prix_totalarme'), 0, ',', ' ') }} FCFA</h5>
                                        </td>
                                    </tr>
                                </tfoot>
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
