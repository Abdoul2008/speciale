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
                        @can('créer Affectation armes')
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Tableaux des Affectations Arme</div>
                        </div>
                        @endcan
                        <div class="table-responsive">
                            <table id="permissionsTable" class=" display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">N° Affect</th>
                                        <th scope="col">Inco </th>
                                        <th scope="col">Nom & Prenom</th>
                                        <th scope="col">Qte Arme</th>
                                        <th scope="col">Qte Chargeur</th>
                                        <th scope="col">Qte Munition</th>
                                        <th scope="col">Qte Optiques</th>
                                        <th scope="col">Qte Accessoires</th>
                                        <th scope="col">Suivie</th>
                                        @can('imprime Affectation armes')
                                        <th scope="col">Impression</th>
                                        @endcan
                                        {{-- <th scope="col">Service</th>
                                        <th scope="col">Observation</th> --}}
                                        <th scope="col">Créé par</th>
                                        @can('action Affectation armes')
                                        <th scope="col">Actions</th>
                                        @endcan
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($affectarmes as $affectarme)
                                    <tr>
                                        <td>{{ $affectarme->ordre }}</td>
                                        <td>{{ $affectarme->inco_affect }}</td>
                                        <td>{{ $affectarme->nom_prenomaffect ?? 'N/A'}}</td>
                                        <td>{{ $affectarme->armes->count() }}</td>
                                        <td>{{ $affectarme->affectchargeur->sum('quant_affectchargeur') }}</td>
                                        <td>{{ $affectarme->affectmunition->sum('quant_reelmunition') }}</td>
                                        <td>{{ $affectarme->materielspecifiques->count() }}</td>
                                        <td>{{ $affectarme->affectaccessoire->sum('quant_affectaccessoire') }}</td>
                                        @php
                                            $nbArmes = $affectarme->armes->count();
                                            $nbChargeurs = $affectarme->affectchargeur->sum('quant_affectchargeur');
                                            $nbMunitions = $affectarme->affectmunition->sum('quant_reelmunition');
                                            $nbSpecifiques = $affectarme->materielspecifiques->count();
                                            $nbAccessoires = $affectarme->affectaccessoire->sum('quant_affectaccessoire');
                                        @endphp

                                        <td>
                                            @if ($nbArmes == 0 && $nbChargeurs == 0 && $nbMunitions == 0 && $nbSpecifiques == 0 && $nbAccessoires == 0)
                                                <span class="badge badge-success">Réintégré</span>
                                            @else
                                                <span class="badge badge-warning">En cours</span>
                                            @endif
                                        </td>
                                        @can('imprime Affectation armes')
                                        <td>
                                            <a href="{{ route('utilisateur.affectarmes.print', $affectarme->id) }}" target="_blank" class="btn btn-primary btn-sm">
                                                <i class="fas fa-print"></i>
                                            </a>
                                        </td>
                                        @endcan
                                        {{-- <td>{{ $affectarme->service_affect }}</td>
                                        <td>{{ $affectarme->obs_affect ?? 'N/A'}}</td> --}}
                                        <td>{{ $affectarme->creator?->name ?? 'N/A' }}</td>
                                        <td>
                                            @can('action Affectation armes')
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenuButton{{ $affectarme->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-sm" aria-labelledby="dropdownMenuButton{{ $affectarme->id }}">
                                                    @can('modifier Affectation armes')
                                                    <a class="dropdown-item text-warning" href="{{ route('utilisateur.affectarmemas.edit', $affectarme->id) }}">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    @endcan
                                                    @can('show Affectation armes')
                                                    <a  class="dropdown-item text-success"
                                                        href="{{route('utilisateur.affectarmemas.show', $affectarme->id)}}"> <i
                                                            class="fa fa-undo"></i></a>
                                                    @endcan
                                                    @can('show Affectation armes')
                                                    <a  class="dropdown-item text-success"
                                                        href="{{route('utilisateur.affectarmemas.show1', $affectarme->id)}}"> <i
                                                            class="fa fa-eye"></i></a>
                                                    @endcan
                                                    @can('supprimer Affectation armes')
                                                    <form action="{{ route('utilisateur.affectarmemas.destroy', $affectarme->id) }}" method="POST" onsubmit="return confirm('Confirmer la suppression ?');" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger">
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

@endsection



