@extends('index')
@section('content')

<!-- Start wrapper-->
<div id="wrapper">

    <div class="clearfix"></div>

    <div class="content-wrapper">
        <div class="container-fluid">
            @if(session('success'))
                <div id="success-message" class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div id="error-message" class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <!-- En-tête -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-success text-white">
                            <h4 class="mb-0"><i class="fas fa-check-circle"></i> Trésorier - Paiements Validés</h4>
                        </div>
                        <div class="card-body">
                            <p class="text-muted">
                                <i class="fas fa-info-circle"></i> Liste des états de besoins dont le paiement a été validé et traité.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistiques rapides -->
            <div class="row mt-3">
                <div class="col-md-2">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h5><i class="fas fa-car"></i> Véhicules Payés</h5>
                            <h2>{{ $besoinsVehicules->count() }}</h2>
                            <p class="mb-0">Paiements validés</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h5><i class="fas fa-building"></i> Casernement Payé</h5>
                            <h2>{{ $besoinsCasernement->count() }}</h2>
                            <p class="mb-0">Paiements validés</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card bg-danger text-white">
                        <div class="card-body">
                            <h5><i class="fas fa-gun"></i> Armement Payé</h5>
                            <h2>{{ $besoinsArmement->count() }}</h2>
                            <p class="mb-0">Paiements validés</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <h5><i class="fas fa-laptop"></i> Informatique Payé</h5>
                            <h2>{{ $besoinsInformatiques->count() }}</h2>
                            <p class="mb-0">Paiements validés</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <h5><i class="fas fa-broadcast-tower"></i> Transmission Payé</h5>
                            <h2>{{ $besoinsTransmissions->count() }}</h2>
                            <p class="mb-0">Paiements validés</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tableaux des paiements validés -->

            <!-- Besoins Véhicules Payés -->
            @if($besoinsVehicules->count() > 0)
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fas fa-car"></i> Besoins Véhicules - Paiements Validés</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="display table table-striped table-hover" id="tableVehicules">
                                    <thead>
                                        <tr>
                                            <th>Libellé État</th>
                                            <th>Nombre de demandes</th>
                                            <th>Montant Total (FCFA)</th>
                                            <th>Date de création</th>
                                            <th>Date de paiement</th>
                                            <th>Créé par</th>
                                            <th>Service</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($besoinsVehicules as $libelle => $besoins)
                                        <tr>
                                            <td><strong>{{ $besoins->first()->libelle_etat ?? 'N/A' }}</strong></td>
                                            <td>{{ $besoins->count() }}</td>
                                            <td><strong class="text-success">{{ number_format($besoins->sum('prix_total'), 0, ',', ' ') }}</strong></td>
                                            <td>{{ $besoins->first()->created_at->format('d/m/Y') }}</td>
                                            <td><span class="badge badge-success">{{ $besoins->first()->date_paiement ? \Carbon\Carbon::parse($besoins->first()->date_paiement)->format('d/m/Y') : 'N/A' }}</span></td>
                                            <td>{{ $besoins->first()->users->name }} {{ $besoins->first()->users->prename }}</td>
                                            <td>{{ $besoins->first()->users->services->libelle ?? 'N/A' }}</td>
                                            <td>
                                                <a href="{{ route('tresorier.besoins.vehicule.show', $besoins->first()->libelle_etat_id) }}"
                                                   class="btn btn-sm btn-info" title="Consulter">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <a href="{{ route('tresorier.besoins.vehicule.print', $besoins->first()->libelle_etat_id) }}"
                                                   class="btn btn-sm btn-secondary" target="_blank" title="Imprimer">
                                                    <i class="fa fa-print"></i>
                                                </a>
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
            @endif

            <!-- Besoins Casernement Payés -->
            @if($besoinsCasernement->count() > 0)
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="fas fa-building"></i> Besoins Casernement - Paiements Validés</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="display table table-striped table-hover" id="tableCasernement">
                                    <thead>
                                        <tr>
                                            <th>Libellé État</th>
                                            <th>Nombre de demandes</th>
                                            <th>Montant Total (FCFA)</th>
                                            <th>Date de création</th>
                                            <th>Date de paiement</th>
                                            <th>Créé par</th>
                                            <th>Service</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($besoinsCasernement as $libelle => $besoins)
                                        <tr>
                                            <td><strong>{{ $besoins->first()->libelle_etat ?? 'N/A' }}</strong></td>
                                            <td>{{ $besoins->count() }}</td>
                                            <td><strong class="text-success">{{ number_format($besoins->sum('prix_total'), 0, ',', ' ') }}</strong></td>
                                            <td>{{ $besoins->first()->created_at->format('d/m/Y') }}</td>
                                            <td><span class="badge badge-success">{{ $besoins->first()->date_paiement ? \Carbon\Carbon::parse($besoins->first()->date_paiement)->format('d/m/Y') : 'N/A' }}</span></td>
                                            <td>{{ $besoins->first()->users->name }} {{ $besoins->first()->users->prename }}</td>
                                            <td>{{ $besoins->first()->users->services->nom ?? 'N/A' }}</td>
                                            <td>
                                                <a href="{{ route('tresorier.besoins.casernement.show', $besoins->first()->libelle_etat_id) }}"
                                                   class="btn btn-sm btn-info" title="Consulter">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <a href="{{ route('tresorier.besoins.casernement.print', $besoins->first()->libelle_etat_id) }}"
                                                   class="btn btn-sm btn-secondary" target="_blank" title="Imprimer">
                                                    <i class="fa fa-print"></i>
                                                </a>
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
            @endif

            <!-- Besoins Armement Payés -->
            @if($besoinsArmement->count() > 0)
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-danger text-white">
                            <h5 class="mb-0"><i class="fas fa-gun"></i> Besoins Armement - Paiements Validés</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="display table table-striped table-hover" id="tableArmement">
                                    <thead>
                                        <tr>
                                            <th>Libellé État</th>
                                            <th>Nombre de demandes</th>
                                            <th>Montant Total (FCFA)</th>
                                            <th>Date de création</th>
                                            <th>Date de paiement</th>
                                            <th>Créé par</th>
                                            <th>Service</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($besoinsArmement as $libelle => $besoins)
                                        <tr>
                                            <td><strong>{{ $besoins->first()->libelle_etatarme ?? 'N/A' }}</strong></td>
                                            <td>{{ $besoins->count() }}</td>
                                            <td><strong class="text-success">{{ number_format($besoins->sum('prix_totalarme'), 0, ',', ' ') }}</strong></td>
                                            <td>{{ $besoins->first()->created_at->format('d/m/Y') }}</td>
                                            <td><span class="badge badge-success">{{ $besoins->first()->date_paiement ? \Carbon\Carbon::parse($besoins->first()->date_paiement)->format('d/m/Y') : 'N/A' }}</span></td>
                                            <td>{{ $besoins->first()->users->name }} {{ $besoins->first()->users->prename }}</td>
                                            <td>{{ $besoins->first()->users->services->libelle ?? 'N/A' }}</td>
                                            <td>
                                                <a href="{{ route('tresorier.besoins.armement.show', $besoins->first()->libelle_etatarme_id) }}"
                                                   class="btn btn-sm btn-info" title="Consulter">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <a href="{{ route('tresorier.besoins.armement.print', $besoins->first()->libelle_etatarme_id) }}"
                                                   class="btn btn-sm btn-secondary" target="_blank" title="Imprimer">
                                                    <i class="fa fa-print"></i>
                                                </a>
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
            @endif

            <!-- Besoins Informatiques Payés -->
            @if($besoinsInformatiques->count() > 0)
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0"><i class="fas fa-laptop"></i> Besoins Informatiques - Paiements Validés</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="display table table-striped table-hover" id="tableInformatiques">
                                    <thead>
                                        <tr>
                                            <th>Libellé État</th>
                                            <th>Nombre de demandes</th>
                                            <th>Montant Total (FCFA)</th>
                                            <th>Date de création</th>
                                            <th>Date de paiement</th>
                                            <th>Créé par</th>
                                            <th>Service</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($besoinsInformatiques as $libelle => $besoins)
                                        <tr>
                                            <td><strong>{{ $besoins->first()->libelle_etat_info ?? 'N/A' }}</strong></td>
                                            <td>{{ $besoins->count() }}</td>
                                            <td><strong class="text-success">{{ number_format($besoins->sum('prix_total_info'), 0, ',', ' ') }}</strong></td>
                                            <td>{{ $besoins->first()->created_at->format('d/m/Y') }}</td>
                                            <td><span class="badge badge-success">{{ $besoins->first()->date_paiement ? \Carbon\Carbon::parse($besoins->first()->date_paiement)->format('d/m/Y') : 'N/A' }}</span></td>
                                            <td>{{ $besoins->first()->users->name }} {{ $besoins->first()->users->prename }}</td>
                                            <td>{{ $besoins->first()->users->services->libelle ?? 'N/A' }}</td>
                                            <td>
                                                <a href="{{ route('tresorier.besoins.informatique.show', $besoins->first()->libelle_etat_info_id) }}"
                                                   class="btn btn-sm btn-info" title="Consulter">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <a href="{{ route('tresorier.besoins.informatique.print', $besoins->first()->libelle_etat_info_id) }}"
                                                   class="btn btn-sm btn-secondary" target="_blank" title="Imprimer">
                                                    <i class="fa fa-print"></i>
                                                </a>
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
            @endif

            <!-- Besoins Transmission Payés -->
            @if($besoinsTransmissions->count() > 0)
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-warning text-white">
                            <h5 class="mb-0"><i class="fas fa-broadcast-tower"></i> Besoins Transmission - Paiements Validés</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="display table table-striped table-hover" id="tableTransmissions">
                                    <thead>
                                        <tr>
                                            <th>Libellé État</th>
                                            <th>Nombre de demandes</th>
                                            <th>Montant Total (FCFA)</th>
                                            <th>Date de création</th>
                                            <th>Date de paiement</th>
                                            <th>Créé par</th>
                                            <th>Service</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($besoinsTransmissions as $libelle => $besoins)
                                        <tr>
                                            <td><strong>{{ $besoins->first()->libelle_etat ?? 'N/A' }}</strong></td>
                                            <td>{{ $besoins->count() }}</td>
                                            <td><strong class="text-success">{{ number_format($besoins->sum('prix_total'), 0, ',', ' ') }}</strong></td>
                                            <td>{{ $besoins->first()->created_at->format('d/m/Y') }}</td>
                                            <td><span class="badge badge-success">{{ $besoins->first()->date_paiement ? \Carbon\Carbon::parse($besoins->first()->date_paiement)->format('d/m/Y') : 'N/A' }}</span></td>
                                            <td>{{ $besoins->first()->users->name }} {{ $besoins->first()->users->prename }}</td>
                                            <td>{{ $besoins->first()->users->services->libelle ?? 'N/A' }}</td>
                                            <td>
                                                <a href="{{ route('tresorier.besoins.transmission.show', $besoins->first()->libelle_etat_id) }}"
                                                   class="btn btn-sm btn-info" title="Consulter">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <a href="{{ route('tresorier.besoins.transmission.print', $besoins->first()->libelle_etat_id) }}"
                                                   class="btn btn-sm btn-secondary" target="_blank" title="Imprimer">
                                                    <i class="fa fa-print"></i>
                                                </a>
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
            @endif

            @if($besoinsVehicules->count() == 0 && $besoinsCasernement->count() == 0 && $besoinsArmement->count() == 0 && $besoinsInformatiques->count() == 0 && $besoinsTransmissions->count() == 0)
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Aucun paiement validé</h5>
                            <p class="text-muted">Les paiements validés apparaîtront ici après traitement.</p>
                        </div>
                    </div>
                </div>
            </div>
            @endif

        </div>
    </div>
</div><!--End wrapper-->

@endsection
