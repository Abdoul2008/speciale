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
                                État des Besoins N°{{ $besoinarmes->first()->numero_groupearme }}
                                <small class="d-block text-muted">Date : {{ $besoinarmes->first()->created_at->format('d/m/Y') }}</small>
                            </div>
                            <div>
                                <a href="{{ route('utilisateur.besoinarmemas.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Retour
                                </a>
                                @if($besoinarmes->first()->etat === 'en attente')
                                <a href="{{ route('utilisateur.besoinarmemas.edit', $besoinarmes->first()->libelle_etatarme_id) }}" class="btn btn-warning ml-2">
                                    <i class="fas fa-edit"></i> Modifier
                                </a>
                                @endif
                                <a href="{{ route('utilisateur.besoinarmemas.print', $besoinarmes->first()->libelle_etatarme_id) }}" class="btn btn-primary ml-2" target="_blank">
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
                                            <strong>Service/Bureau:</strong>
                                            <span class="float-right">{{ $initiales->nom_buro ?? 'Non spécifié' }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Statut:</strong>
                                            <span class="float-right badge badge-{{ $besoinarmes->first()->etat === 'validé' ? 'success' : 'warning' }}">
                                                {{ ucfirst($besoinarmes->first()->etat) }}
                                            </span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Libellé:</strong>
                                            <span class="float-right">{{ $besoinarmes->first()->libelle_etatarme }}</span>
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
                                    @foreach($besoinarmes as $index => $besoinarme)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $besoinarme->designationarme }}</td>
                                        <td>{{ number_format($besoinarme->quantitearme, 0, ',', ' ') }}</td>
                                        <td>{{ number_format($besoinarme->prix_unitarme, 2, ',', ' ') }} €</td>
                                        <td class="font-weight-bold">{{ number_format($besoinarme->prix_totalarme, 2, ',', ' ') }} €</td>
                                    </tr>
                                    @endforeach
                                    <tr class="table-active">
                                        <td colspan="4" class="text-right font-weight-bold">Total Général :</td>
                                        <td class="font-weight-bold">{{ number_format($besoinarmes->sum('prix_totalarme'), 2, ',', ' ') }} €</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Signatures -->
                        <div class="row mt-5">
                            <div class="col-md-4 text-center">
                                <div class="signature-box">
                                    <p class="mb-5">Le Demandeur</p>
                                    <p class="border-top pt-2">{{ auth()->user()->name }}</p>
                                </div>
                            </div>
                            <div class="col-md-4 offset-md-4 text-center">
                                <div class="signature-box">
                                    <p class="mb-5">Le Responsable</p>
                                    <p class="border-top pt-2">Signature</p>
                                </div>
                            </div>
                        </div>

                    </div> <!-- end card-body -->
                </div> <!-- end card -->
            </div>
        </div>
    </div>
</div>
</div>
@endsection
