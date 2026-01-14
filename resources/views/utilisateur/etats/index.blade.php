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
                        @can('créer modeles')
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Tableaux des Etats de besoins</div>
                        </div>  
                        @endcan
                        <div class="table-responsive">
                            <table id="permissionsTable" class="display table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Libellé État</th>
                                            <th>Nombre de demandes</th>
                                            @can('valider etat_besoins')
                                            <th>Etat du Dossiers</th>
                                            @endcan
                                            <th>Date de création</th>
                                            <th>Créé par</th>
                                            @can('Imprimer etat_besoins')
                                            <th>Impressions</th>
                                            @endcan
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($groupedBesoins as $libelle => $besoins)
                                        <tr>
                                            <td>{{ $libelle }}</td>
                                            <td>{{ $besoins->count() }}</td>
                                            @can('valider etat_besoins')
                                            <td>
                                                @if($besoins->first()->etat === 'validé')
                                                    <span class="badge bg-success">Validé</span>
                                                @else
                                                    <form action="{{ route('utilisateur.besoins.valider', $besoins->first()->libelle_etat_id) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" class="btn btn-warning btn-sm" onclick="return confirm('Valider ce groupe de besoins ?')">
                                                            {{ $besoins->first()->etat }}
                                                        </button>
                                                    </form>
                                                @endif
                                            </td>
                                            @endcan
                                            <td>{{ $besoins->first()->created_at->format('d/m/Y') }}</td>
                                            <td>{{ $besoins->first()->users->name . ' ' . $besoins->first()->users->prename }}</td>
                                            @can('Imprimer etat_besoins')
                                            <td>
                                                <a class="btn btn-sm btn-outline-info"
                                                href="{{ route('utilisateur.besoins.print', ['libelle_etat_id' => $besoins->first()->libelle_etat_id]) }}" target="_blank">
                                                    <i class="fa fa-print"></i>
                                                </a>
                                            </td>
                                            @endcan
                                            <td>
                                            @can('action etat_besoins')
                                            <div class="dropdown">
                                                @php
                                                    $besoin = $besoins->first(); // prend le premier élément du groupe
                                                @endphp
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenuButton{{ $besoin->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-sm" aria-labelledby="dropdownMenuButton{{ $besoin->id }}">
                                                    @can('modifier etat_besoins')
                                                    <a href="{{ route('utilisateur.besoins.edit', $besoins->first()->libelle_etat_id) }}" 
                                                    class="dropdown-item text-warning"
                                                    title="Modifier ce groupe de besoins">
                                                        <i class="fas fa-pencil-alt"></i>
                                                    </a>
                                                    @endcan
                                                    @can('show etat_besoins')
                                                    <a  class="dropdown-item text-success"
                                                        href="{{route('utilisateur.besoins.show', $besoins->first()->libelle_etat_id)}}"> <i
                                                            class="fa fa-eye"></i></a>
                                                    @endcan
                                                    @can('supprimer etat_besoins')
                                                    <form action="{{ route('utilisateur.besoins.destroy', $besoins->first()->libelle_etat_id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce groupe de besoins ?')">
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



