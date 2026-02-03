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
                        @can('créer calibrearmes')
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Calibre de l'arme</div>
                            <div>
                                <a class="btn btn-success btn-round me-2" href="{{ route('admin.calibres.import.form') }}">
                                    <i class="fa fa-upload"></i> Importer Excel
                                </a>
                                <a class="btn btn-primary btn-round" href="{{ route('admin.calibres.create') }}">
                                    <i class="fa fa-plus"></i> Ajouter un Calibre
                                </a>
                            </div>
                        </div>
                        @endcan
                        <div class="table-responsive">
                            <table id="permissionsTable" class=" display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col" >Libelle calibre</th>
                                        <th scope="col" >Observation calibre</th>
                                        <th scope="col" >Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($calibrearmes as $calibrearme)
                                    <tr>

                                        <td> {{$calibrearme->nomCalibrearme}}</td>
                                        <td>{{ $calibrearme->obsCalibrearme ? $calibrearme->obsCalibrearme : 'RAS' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenuButton{{ $calibrearme->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-sm" aria-labelledby="dropdownMenuButton{{ $calibrearme->id }}">
                                                    @can('modifier calibrearmes')
                                                    <a class="dropdown-item text-warning" href="{{ route('admin.calibres.edit', $calibrearme->id) }}">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    @endcan
                                                    @can('supprimer calibrearmes')
                                                    <form action="{{ route('admin.calibres.destroy', $calibrearme->id) }}" method="POST" onsubmit="return confirmDelete(event);" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </form>
                                                    @endcan
                                                </div>
                                            </div>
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



