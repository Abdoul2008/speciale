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
                            <div class="card-title m-0">Tableaux des Initale</div>
                            <div>
                                <a class="btn btn-success btn-round me-2" href="{{ route('admin.initiales.import.form') }}">
                                    <i class="fa fa-upload"></i> Importer Excel
                                </a>
                                <a class="btn btn-primary btn-round" href="{{ route('admin.initiales.create') }}">
                                    <i class="fa fa-plus"></i> Ajouter Initiale
                                </a>
                            </div>
                        </div>
                        @endcan
                        <div class="table-responsive">
                            <table id="permissionsTable" class=" display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Nom Commandant</th>
                                        <th>Nom Bureau</th>
                                        <th>Devise</th>
                                        <th>Ministère 1</th>
                                        <th>Ministère 2</th>
                                        <th>Corps</th>
                                        <th>Légion</th>
                                        <th>Pays</th>
                                        <th>Décoration</th>
                                        <th>Ville</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($initiales as $initiale)
                                    <tr>
                                        <td>{{ $initiale->nom_cdt }}</td>
                                        <td>{{ $initiale->nom_buro }}</td>
                                        <td>{{ $initiale->devise }}</td>
                                        <td>{{ $initiale->minist1 }}</td>
                                        <td>{{ $initiale->minist2 }}</td>
                                        <td>{{ $initiale->corps }}</td>
                                        <td>{{ $initiale->legion }}</td>
                                        <td>{{ $initiale->pays }}</td>
                                        <td>{{ $initiale->decoration }}</td>
                                        <td>{{ $initiale->ville }}</td>
                                        <td>
                                            @can('action initiales')
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenuButton{{ $initiale->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-sm" aria-labelledby="dropdownMenuButton{{ $initiale->id }}">
                                                    @can('modifier initiales')
                                                    <a class="dropdown-item text-warning" href="{{ route('admin.initiales.edit', $initiale->id) }}">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    @endcan
                                                    @can('show initiales')
                                                    <a  class="dropdown-item text-success"
                                                        href="{{route('admin.initiales.show', $initiale->id)}}"> <i
                                                            class="fa fa-eye"></i></a>
                                                    @endcan
                                                    @can('supprimer initiales')
                                                    <form action="{{ route('admin.initiales.destroy', $initiale->id) }}" method="POST" onsubmit="return confirmDelete(event);" class="d-inline">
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



