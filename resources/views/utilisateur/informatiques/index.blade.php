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
                        @can('créer Materiel Informatique')
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Liste des Matériels Informatiques</div>
                        </div>
                        @endcan
                        <div class="table-responsive">
                            <table id="permissionsTable" class="display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">Photo</th>
                                        <th scope="col">N° Série</th>
                                        <th scope="col">Désignation</th>
                                        <th scope="col">Type Matériel</th>
                                        <th scope="col">État</th>
                                        <th scope="col">Date</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($informatiques as $informatique)
                                    <tr>
                                        <td>
                                            @if ($informatique->photoinfo)
                                                <img src="{{ asset('storage/' . $informatique->photoinfo) }}" alt="Photo" width="50" height="50" class="img-thumbnail">
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>{{ $informatique->numero_serie }}</td>
                                        <td>{{ $informatique->designation ?? 'N/A' }}</td>
                                        <td>{{ $informatique->typeinfo->nomtypeinfo ?? 'N/A' }}</td>
                                        <td>
                                            @if($informatique->etat == 'BON')
                                                <span class="badge badge-success">BON</span>
                                            @elseif($informatique->etat == 'MOYEN')
                                                <span class="badge badge-warning">MOYEN</span>
                                            @else
                                                <span class="badge badge-danger">MAUVAIS</span>
                                            @endif
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($informatique->dateinfo)->format('d/m/Y') }}</td>
                                        <td>
                                            @can('Materiel Informatique')
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenuButton{{ $informatique->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-sm" aria-labelledby="dropdownMenuButton{{ $informatique->id }}">
                                                    @can('show Materiel Informatique')
                                                    <a class="dropdown-item text-success" href="{{route('utilisateur.informatiques.show', $informatique->id)}}">
                                                        <i class="fa fa-eye"></i> Voir
                                                    </a>
                                                    @endcan
                                                    @can('modifier Materiel Informatique')
                                                    <a class="dropdown-item text-warning" href="{{ route('utilisateur.informatiques.edit', $informatique->id) }}">
                                                        <i class="fas fa-edit"></i> Modifier
                                                    </a>
                                                    @endcan
                                                    @can('supprimer Materiel Informatique')
                                                    <form action="{{ route('utilisateur.informatiques.destroy', $informatique->id) }}" method="POST" onsubmit="return confirmDelete(event);" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger">
                                                            <i class="fas fa-trash-alt"></i> Supprimer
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



