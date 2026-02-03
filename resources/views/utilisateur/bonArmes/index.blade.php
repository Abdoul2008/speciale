@extends('index')
@section('title', 'Liste des Bons Armemas')
@section('content')

<div class="content-wrapper">
    <div class="container-fluid">
        {{-- Notifications --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                {{ $errors->first() }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif

        {{-- Table des bons armemas --}}
        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        @can('créer Bon armes')
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title m-0">Liste des Bons Armemas</h5>
                            <a href="{{ route('utilisateur.bonarmements.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Nouveau Bon
                            </a>
                        </div>
                        @endcan

                        <hr>

                        <div class="table-responsive">
                            <table id="permissionsTable" class=" display table table-striped table-hover">
                                <thead class="thead-dark">
                                    <tr>
                                        <th style="font-size: 9px;color: black;">N° Bon</th>
                                        <th style="font-size: 9px;color: black;">Demandeur</th>
                                        <th style="font-size: 9px;color: black;">Date</th>
                                        <th style="font-size: 9px;color: black;">Armes</th>
                                        <th style="font-size: 9px;color: black;">Chargeurs</th>
                                        <th style="font-size: 9px;color: black;">Munitions</th>
                                        <th style="font-size: 9px;color: black;">Optiques</th>
                                        <th style="font-size: 9px;color: black;">Accessoires</th>
                                        <th style="font-size: 9px;color: black;">Observation</th>
                                            @can('imprime Bon armes')
                                        <th style="font-size: 9px;color: black;">Imprime</th>
                                            @endcan
                                            @can('reintegrer Bon armes')
                                        <th style="font-size: 9px;color: black;">Réintègre</th>
                                            @endcan
                                            @can('action Bon armes')
                                        <th style="font-size: 9px;color: black;">Actions</th>
                                            @endcan
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($bonarmemas as $bon)
                                        <tr>
                                            <td style="font-size: 10px;">{{ $bon->ordre }}</td>
                                            <td style="font-size: 10px;">{{ $bon->nom }} {{ $bon->prenom }} ({{ $bon->inco }})</td>
                                            <td style="font-size: 10px;">{{ $bon->date_bon->format('d/m/Y') }}</td>
                                            <!-- Armes -->
                                            <td class="text-center">
                                                @php
                                                    $countArmes = $bon->bonArmes->count();
                                                @endphp

                                                @if($countArmes > 0)
                                                    <button class="btn btn-sm" style="font-size: 5px;" data-toggle="modal" data-target="#armesModal{{ $bon->id }}">
                                                        <i style="font-size: 10px;" class="fa fa-eye"></i>
                                                        <span style="font-size: 10px; font-weight: bold; color: rgb(218, 13, 57);">
                                                            {{ $countArmes }}
                                                        </span>
                                                    </button>
                                                @else
                                                    -
                                                @endif
                                            </td>

                                            <!-- Chargeurs -->
                                            <td class="text-center">
                                                @php
                                                    $countChargeurs = $bon->bonChargeurs->count();
                                                @endphp

                                                @if($countChargeurs > 0)
                                                    <button class="btn btn-sm" style="font-size: 5px;" data-toggle="modal" data-target="#chargeursModal{{ $bon->id }}">
                                                        <i style="font-size: 10px;" class="fa fa-eye"></i>
                                                        <span style="font-size: 10px; font-weight: bold; color: rgb(218, 13, 57);">
                                                            {{ $countChargeurs }}
                                                        </span>
                                                    </button>
                                                @else
                                                    -
                                                @endif
                                            </td>


                                            <!-- Munitions -->
                                            <td class="text-center">
                                                @php
                                                    $countMunitions = $bon->bonMunitions->count();
                                                @endphp

                                                @if($countMunitions > 0)
                                                    <button class="btn btn-sm" style="font-size: 5px;" data-toggle="modal" data-target="#munitionsModal{{ $bon->id }}">
                                                        <i style="font-size: 10px;" class="fa fa-eye"></i>
                                                        <span style="font-size: 10px; font-weight: bold; color: rgb(218, 13, 57);">
                                                            {{ $countMunitions }}
                                                        </span>
                                                    </button>
                                                @else
                                                    -
                                                @endif
                                            </td>

                                            <!-- Matériels spécifiques -->
                                            <td class="text-center">
                                                @php
                                                    $countSpecifiques = $bon->bonSpecifiques->count();
                                                @endphp

                                                @if($countSpecifiques > 0)
                                                    <button class="btn btn-sm" style="font-size: 5px;" data-toggle="modal" data-target="#specifiquesModal{{ $bon->id }}">
                                                        <i style="font-size: 10px;" class="fa fa-eye"></i> <span style="font-size: 10px; font-weight: bold; color: rgb(218, 13, 57);">{{ $countSpecifiques }}</span>
                                                    </button>
                                                @else
                                                    -
                                                @endif
                                            </td>

                                            <!-- Accessoires -->
                                            <td class="text-center">
                                                @php
                                                    $countAccessoires = $bon->bonAccessoires->count();
                                                @endphp

                                                @if($countAccessoires > 0)
                                                    <button class="btn btn-sm" style="font-size: 5px;" data-toggle="modal" data-target="#accessoiresModal{{ $bon->id }}">
                                                        <i style="font-size: 10px;" class="fa fa-eye"></i> <span style="font-size: 10px; font-weight: bold; color: rgb(218, 13, 57);">{{ $countAccessoires }}</span>
                                                    </button>
                                                @else
                                                    -
                                                @endif
                                            </td>

                                            <td>{{ $bon->observation ?? '-' }}</td>
                                            @can('imprime Bon armes')
                                            <td>
                                                <a href="{{ route('utilisateur.bonarmements.print', $bon->id) }}" target="_blank" class="btn btn-success btn-sm">
                                                    <i class="fas fa-print"></i>
                                                </a>
                                            </td>
                                            @endcan
                                            @can('reintegrer Bon armes')
                                            <td style="font-size: 9px;">
                                                @if (isset($bon))
                                                    @if ($bon->isActive())
                                                        <form method="POST" action="{{ route('utilisateur.bonarmements.reintegrer', $bon->id) }}" onsubmit="return confirm('Confirmez-vous la réintégration de tout le matériel ?');">
                                                            @csrf
                                                            @method('PUT')
                                                            <button type="submit" class="btn btn-sm btn-success"><i class="fa fa-undo"></i></a></button>
                                                        </form>
                                                    @else
                                                        <button type="button" class="btn btn-sm btn-danger" disabled><i class="fa fa-undo"></i></a></button>
                                                    @endif
                                                @else
                                                    <button type="button" class="btn btn-sm btn-secondary" disabled>Aucun bon disponible</button>
                                                @endif
                                            </td>
                                            @endcan
                                            <td>
                                                @can('action Bon armes')
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenu{{ $bon->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        Actions
                                                    </button>
                                                    <div class="dropdown-menu p-1 text-center"
                                                        style="min-width:auto !important; width:auto !important;" aria-labelledby="dropdownMenu{{ $bon->id }}">
                                                        @can('show Bon armes')
                                                        <a class="dropdown-item px-2 py-1 text-success" style="width:30px;" href="{{ route('utilisateur.bonarmements.show', $bon->id) }}">
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                        @endcan

                                                        @can('modifier Bon armes')
                                                        @if ($bon->isActive()) <!-- Utiliser la méthode isActive -->
                                                        <a class="dropdown-item px-2 py-1 text-warning" style="width:30px;" href="{{ route('utilisateur.bonarmements.edit', $bon->id) }}">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                        @else
                                                        <span class="dropdown-item px-2 py-1 text-warning" style="width:30px;" style="pointer-events: none; opacity: 0.5;">
                                                            <i class="fa fa-edit"></i>
                                                        </span>
                                                        @endif
                                                        @endcan

                                                        @can('supprimer Bon armes')
                                                        @if ($bon->isActive()) <!-- Utiliser la méthode isActive -->
                                                        <form action="{{ route('utilisateur.bonarmements.destroy', $bon->id) }}"
                                                            method="POST"
                                                            class="d-inline"
                                                            onsubmit="return confirm('Voulez-vous vraiment supprimer ce bon ?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item px-2 py-1 text-danger" style="width:30px;">
                                                                <i class="fa fa-trash-alt"></i>
                                                            </button>
                                                        </form>
                                                        @else
                                                        <span class="dropdown-item px-2 py-1 text-danger" style="pointer-events: none; opacity: 0.5;">
                                                            <i class="fa fa-trash-alt"></i>
                                                        </span>
                                                        @endif
                                                        @endcan
                                                    </div>
                                                </div>
                                                @endcan
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center">Aucun bon armema trouvé</td>
                                        </tr>

                                    @endforelse
                                    @foreach($bonarmemas as $bon)
                                    {{-- Modal Armes --}}
                                    <div class="modal fade" id="armesModal{{ $bon->id }}" tabindex="-1" role="dialog">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header bg-info text-dark">
                                                    <h5 class="modal-title">Armes du bon {{ $bon->ordre }}</h5>
                                                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                                </div>
                                                <div class="modal-body text-dark">
                                                    <ul>
                                                        @foreach($bon->bonArmes as $item)
                                                            <li>N° Série : {{ $item->arme->numero_serie ?? 'N/A' }}  , Marque: {{ $item->arme->marquearmes->nomMarquearme }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Modal Chargeurs --}}
                                    <div class="modal fade" id="chargeursModal{{ $bon->id }}" tabindex="-1" role="dialog">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header bg-success text-white">
                                                    <h5 class="modal-title">Chargeurs du bon {{ $bon->ordre }}</h5>
                                                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                                </div>
                                                <div class="modal-body text-dark">
                                                    <ul>
                                                        @foreach($bon->bonChargeurs as $item)
                                                            <li>Calibre : {{ $item->chargeur->calibre->nomCalibrearme ?? 'N/A' }} , Qte: {{ $item->quant_bonchargeur }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Modal Munitions --}}
                                    <div class="modal fade" id="munitionsModal{{ $bon->id }}" tabindex="-1" role="dialog">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header bg-warning text-dark">
                                                    <h5 class="modal-title">Munitions du bon {{ $bon->ordre }}</h5>
                                                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                                </div>
                                                <div class="modal-body text-dark">
                                                    <ul>
                                                        @foreach($bon->bonMunitions as $item)
                                                            <li>Calibre : {{ $item->munition->calibre->nomCalibrearme ?? 'N/A' }} , Qte: {{ $item->quant_reelmunition }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Modal Matériels Spécifiques --}}
                                    <div class="modal fade" id="specifiquesModal{{ $bon->id }}" tabindex="-1" role="dialog">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header bg-danger text-white">
                                                    <h5 class="modal-title">Matériels Spécifiques du bon {{ $bon->ordre }}</h5>
                                                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                                </div>
                                                <div class="modal-body text-dark">
                                                    <ul>
                                                        @foreach($bon->bonSpecifiques as $item)
                                                            <li>N° Série : {{ $item->materielSpecifique->num_serie ?? 'N/A' }} , Nom : {{ $item->materielSpecifique->nomMat ?? 'N/A' }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Modal Accessoires --}}
                                    <div class="modal fade" id="accessoiresModal{{ $bon->id }}" tabindex="-1" role="dialog">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header bg-primary text-white">
                                                    <h5 class="modal-title">Accessoires du bon {{ $bon->ordre }}</h5>
                                                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                                </div>
                                                <div class="modal-body text-dark">
                                                    <ul>
                                                        @foreach($bon->bonAccessoires as $item)
                                                            <li>{{ $item->accessoire->nom_access ?? 'N/A' }} - Quantité : {{ $item->quant_bonaccessoire }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                                </tbody>
                            </table>
                        </div>

                        @if($bonarmemas->hasPages())
                            <div class="d-flex justify-content-center mt-3">
                                {{ $bonarmemas->links() }}
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

