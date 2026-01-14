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

                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Détails de la munition #{{ $munitions->id }}</div>
                            <div>
                                <a href="{{ route('utilisateur.munitions.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Retour
                                </a>
                                @can('modifier Munitions')
                                <a href="{{ route('utilisateur.munitions.edit', $munitions->id) }}" class="btn btn-warning ml-2">
                                    <i class="fas fa-edit"></i> Modifier
                                </a>
                                @endcan
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <!-- Colonne de gauche -->
                            <div class="col-md-6">
                                <div class="info-box mb-3">
                                    <h5>Informations générales</h5>
                                    <div class="border p-3 rounded">
                                        <div class="mb-2">
                                            <strong>Service :</strong>
                                            <span class="float-right">{{ $munitions->service->libelle ?? 'N/A' }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Catégorie :</strong>
                                            <span class="float-right">{{ $munitions->cat_munition ?? 'N/A' }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Lot de fabrication :</strong>
                                            <span class="float-right">{{ $munitions->lot_fabrication ?? 'N/A' }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Quantité :</strong>
                                            <span class="float-right">{{ $munitions->quant_munition ?? 'N/A' }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="info-box mb-3">
                                    <h5>Dates</h5>
                                    <div class="border p-3 rounded">
                                        <div class="mb-2">
                                            <strong>Date de péremption :</strong>
                                            <span class="float-right">{{ $munitions->date_peremption ?? 'N/A' }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Créé le :</strong>
                                            <span class="float-right">{{ $munitions->created_at->format('d/m/Y H:i') }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Modifié le :</strong>
                                            <span class="float-right">{{ $munitions->updated_at->format('d/m/Y H:i') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Colonne de droite -->
                            <div class="col-md-6">
                                <div class="info-box mb-3">
                                    <h5>Informations techniques</h5>
                                    <div class="border p-3 rounded">
                                        <div class="mb-2">
                                            <strong>Calibre :</strong>
                                            <span class="float-right">{{ $munitions->calibre->nomCalibrearme ?? 'N/A' }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Marque d'arme :</strong>
                                            <span class="float-right">{{ $munitions->marquearme->nomMarquearme ?? 'N/A' }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Observation :</strong>
                                            <span class="float-right">{{ $munitions->observe_numition ?? 'Aucune' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div> <!-- End card-body -->

                </div>
            </div>
        </div>

    </div>
</div>
</div><!-- End wrapper -->

<style>
.info-box h5 {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 1rem;
    color: #333;
    border-bottom: 1px solid #eee;
    padding-bottom: 0.5rem;
}
</style>

@endsection
