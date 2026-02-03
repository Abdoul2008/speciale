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
                        @can('créer Materiel Transmission')
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Liste des Matériels de Transmission</div>
                        </div>
                        @endcan
                        <div class="table-responsive">
                            <table id="permissionsTable" class="display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">Photo</th>
                                        <th scope="col">N° Série</th>
                                        <th scope="col">Désignation</th>
                                        <th scope="col">Type</th>
                                        <th scope="col">Marque</th>
                                        <th scope="col">État</th>
                                        <th scope="col">Date</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($transmissions as $transmission)
                                    <tr>
                                        <td>
                                            @if ($transmission->photo)
                                                <img src="{{ asset('storage/' . $transmission->photo) }}" alt="Photo" width="50" height="50" class="img-thumbnail">
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>{{ $transmission->numero_serie }}</td>
                                        <td>{{ $transmission->designation ?? 'N/A' }}</td>
                                        <td>{{ $transmission->typeTransmission->nomtype ?? 'N/A' }}</td>
                                        <td>{{ $transmission->marque ?? 'N/A' }}</td>
                                        <td>
                                            @if($transmission->etat == 'BON')
                                                <span class="badge badge-success">BON</span>
                                            @elseif($transmission->etat == 'MOYEN')
                                                <span class="badge badge-warning">MOYEN</span>
                                            @else
                                                <span class="badge badge-danger">MAUVAIS</span>
                                            @endif
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($transmission->date_acquisition)->format('d/m/Y') }}</td>
                                        <td>
                                            @can('Materiel Transmission')
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenuButton{{ $transmission->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-sm" aria-labelledby="dropdownMenuButton{{ $transmission->id }}">
                                                    @can('show Materiel Transmission')
                                                    <a class="dropdown-item text-success" href="{{route('utilisateur.transmissions.show', $transmission->id)}}">
                                                        <i class="fa fa-eye"></i> Voir
                                                    </a>
                                                    @endcan
                                                    @can('modifier Materiel Transmission')
                                                    <a class="dropdown-item text-warning" href="{{ route('utilisateur.transmissions.edit', $transmission->id) }}">
                                                        <i class="fas fa-edit"></i> Modifier
                                                    </a>
                                                    @endcan
                                                    @can('supprimer Materiel Transmission')
                                                    <form action="{{ route('utilisateur.transmissions.destroy', $transmission->id) }}" method="POST" onsubmit="return confirmDelete(event);" class="d-inline">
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
