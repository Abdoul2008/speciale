@extends('index')
@section('content')

<!-- Start wrapper -->
<div id="wrapper">
    <div class="content-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Détails de l'Affectation</h5>
                            <hr>

                            <table class="table table-bordered">
                                <tr>
                                    <th>N° Inco</th>
                                    <td>{{ $affectation->inco_affect }}</td>
                                </tr>
                                <tr>
                                    <th>Nom & Prénom</th>
                                    <td>{{ $affectation->nom_prenomaffect }}</td>
                                </tr>
                                <tr>
                                    <th>Grade</th>
                                    <td>{{ $affectation->grade->libelleGrade ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Service</th>
                                    <td>{{ $affectation->service_affect }}</td>
                                </tr>
                                <tr>
                                    <th>Date d'Affectation</th>
                                    <td>{{ \Carbon\Carbon::parse($affectation->date_affect)->format('d/m/Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Observation</th>
                                    <td>{{ $affectation->obs_affect }}</td>
                                </tr>
                            </table>

                            <h6>Affectation Arme</h6>
                            <table class="table table-bordered">
                                <thead>
                                    <tr><th>N° Série</th></tr>
                                </thead>
                                <tbody>
                                    @forelse($affectation->armes as $arme)
                                        <tr><td>{{ $arme->numero_serie }}</td></tr>
                                    @empty
                                        @foreach($affectation->reintegrationsArmes as $reintegrations)
                                            <tr><td>{{ $reintegrations->arme->numero_serie ?? 'N/A' }}</td></tr>
                                        @endforeach
                                    @endforelse
                                </tbody>
                            </table>

                            <h6>Affectation Munition</h6>
                            <table class="table table-bordered">
                                <thead>
                                    <tr><th>Catégorie Munition</th><th>Quantité</th></tr>
                                </thead>
                                <tbody>
                                    @forelse($affectation->munitions as $munition)
                                        <tr>
                                            <td>{{ $munition->categorie->nom_cat_munition ?? 'N/A' }}</td>
                                            <td>{{ $munition->pivot->quant_affectmunition }}</td>
                                        </tr>
                                    @empty
                                        @foreach($affectation->reintegrationsMunitions as $reintegrations)
                                            <tr>
                                                <td>{{ $reintegrations->munition->categorie->nom_cat_munition ?? 'N/A' }}</td>
                                                <td>{{ $reintegrations->quantite }}</td>
                                            </tr>
                                        @endforeach
                                    @endforelse
                                </tbody>
                            </table>

                            <h6>Affectation Chargeur</h6>
                            <table class="table table-bordered">
                                <thead>
                                    <tr><th>Catégorie Chargeur</th><th>Quantité</th></tr>
                                </thead>
                                <tbody>
                                    @forelse($affectation->chargeurs as $chargeur)
                                        <tr>
                                            <td>{{ $chargeur->calibre->nomCalibrearme }}</td>
                                            <td>{{ $chargeur->pivot->quant_affectchargeur }}</td>
                                        </tr>
                                    @empty
                                        @foreach($affectation->reintegrationsChargeurs as $reintegrations)
                                            <tr>
                                                <td>{{ $reintegrations->chargeur->calibre->nomCalibrearme ?? 'N/A' }}</td>
                                                <td>{{ $reintegrations->quantite }}</td>
                                            </tr>
                                        @endforeach
                                    @endforelse
                                </tbody>
                            </table>

                            <h6>Affectation Optiques</h6>
                            <table class="table table-bordered">
                                <thead><tr><th>N° Série</th><th>Nom</th></tr></thead>
                                <tbody>
                                    @forelse($affectation->materielspecifiques as $mat)
                                        <tr><td>{{ $mat->num_serie }}</td><td>{{ $mat->nomMat }}</td></tr>
                                    @empty
                                        @foreach($affectation->reintegrationsSpecifiques as $reintegrations)
                                            <tr>
                                                <td>{{ $reintegrations->materielspecifique->num_serie ?? 'N/A' }}</td>
                                                <td>{{ $reintegrations->materielspecifique->nomMat ?? 'N/A' }}</td>
                                            </tr>
                                        @endforeach
                                    @endforelse
                                </tbody>
                            </table>

                            <h6>Affectation Accessoires</h6>
                            <table class="table table-bordered">
                                <thead><tr><th>Nom Accessoire</th><th>Quantité</th></tr></thead>
                                <tbody>
                                    @forelse($affectation->accessoires as $accessoire)
                                        <tr>
                                            <td>{{ $accessoire->nom_access }}</td>
                                            <td>{{ $accessoire->pivot->quant_affectaccessoire }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="2" class="text-center">Aucun accessoire affecté</td></tr>
                                    @endforelse
                                </tbody>
                            </table>

                            <div class="text-right">
                                <a href="{{ url()->previous() }}" class="btn btn-secondary">Retour</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End wrapper -->

@endsection
