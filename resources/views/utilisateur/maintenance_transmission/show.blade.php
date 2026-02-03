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
                <div class="card-header">
                    <h3 class="card-title">Détails de la Maintenance</h3>
                    <div class="card-tools">
                        <a href="{{ route('utilisateur.maintenance-transmission.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                        @can('modifier Maintenance Transmission')
                        <a href="{{ route('utilisateur.maintenance-transmission.edit', $maintenance->id) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-edit"></i> Modifier
                        </a>
                        @endcan
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-sm">
                                <tr>
                                    <th width="40%">N° Maintenance :</th>
                                    <td>{{ $maintenance->numero_maintenance }}</td>
                                </tr>
                                <tr>
                                    <th>Matériel :</th>
                                    <td>{{ $maintenance->materiel_display }}</td>
                                </tr>
                                <tr>
                                    <th>Statut :</th>
                                    <td>{!! $maintenance->statut_badge !!}</td>
                                </tr>
                                <tr>
                                    <th>Date Début :</th>
                                    <td>{{ $maintenance->date_debut->format('d/m/Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Date Fin :</th>
                                    <td>{{ $maintenance->date_fin ? $maintenance->date_fin->format('d/m/Y') : 'En cours' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-sm">
                                <tr>
                                    <th width="40%">Technicien :</th>
                                    <td>{{ $maintenance->technicien ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Coût Total :</th>
                                    <td><strong>{{ number_format($maintenance->cout_total, 0, ',', ' ') }} FCFA</strong></td>
                                </tr>
                                <tr>
                                    <th>Créé par :</th>
                                    <td>{{ $maintenance->creator->name ?? '-' }} le {{ $maintenance->created_at->format('d/m/Y à H:i') }}</td>
                                </tr>
                                @if($maintenance->updated_by)
                                <tr>
                                    <th>Modifié par :</th>
                                    <td>{{ $maintenance->updater->name ?? '-' }} le {{ $maintenance->updated_at->format('d/m/Y à H:i') }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <th>Observation :</th>
                                    <td>{{ $maintenance->observation ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-12">
                            <h5>Problème Signalé</h5>
                            <p class="border p-2">{{ $maintenance->probleme_signale }}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <h5>Diagnostic</h5>
                            <p class="border p-2">{{ $maintenance->diagnostic ?? 'Aucun diagnostic' }}</p>
                        </div>
                        <div class="col-md-6">
                            <h5>Actions Effectuées</h5>
                            <p class="border p-2">{{ $maintenance->actions_effectuees ?? 'Aucune action' }}</p>
                        </div>
                    </div>

                    <hr>

                    <h5>Pièces Utilisées</h5>
                    @if($maintenance->pieces->count() > 0)
                        <table class="table table-bordered">
                            <thead class="thead-light">
                                <tr>
                                    <th>Désignation</th>
                                    <th>Référence</th>
                                    <th>Quantité</th>
                                    <th>Prix Unitaire</th>
                                    <th>Prix Total</th>
                                    <th>Fournisseur</th>
                                    <th>Observation</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($maintenance->pieces as $piece)
                                <tr>
                                    <td>{{ $piece->designation_piece }}</td>
                                    <td>{{ $piece->reference ?? '-' }}</td>
                                    <td>{{ $piece->quantite }}</td>
                                    <td>{{ number_format($piece->prix_unitaire, 0, ',', ' ') }} FCFA</td>
                                    <td>{{ number_format($piece->prix_total, 0, ',', ' ') }} FCFA</td>
                                    <td>{{ $piece->fournisseur ?? '-' }}</td>
                                    <td>{{ $piece->observation ?? '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="4" class="text-right">Total :</th>
                                    <th>{{ number_format($maintenance->cout_total, 0, ',', ' ') }} FCFA</th>
                                    <th colspan="2"></th>
                                </tr>
                            </tfoot>
                        </table>
                    @else
                        <p class="text-muted">Aucune pièce utilisée</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div>
  </div><!--End wrapper-->

@endsection

