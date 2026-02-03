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
                        @can('créer services')
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Vertical Form</div>
                            <div>
                                <a class="btn btn-success btn-round me-2" href="{{ route('admin.services.import.form') }}">
                                    <i class="fa fa-upload"></i> Importer Excel
                                </a>
                                <a class="btn btn-primary btn-round" href="{{ route('admin.services.create') }}">
                                    <i class="fa fa-plus"></i> Ajouter un service
                                </a>
                            </div>
                        </div>
                        @endcan
                        <div class="table-responsive">
                            <table id="permissionsTable" class=" display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col" >Libelle service</th>
                                        <th scope="col" >Nom service</th>
                                        <th scope="col" >Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($services as $service)
                                    <tr>

                                        <td> {{$service->libelle}}</td>
                                        <td> {{$service->nom}}</td>
                                        <td>
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenuButton{{ $service->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-sm" aria-labelledby="dropdownMenuButton{{ $service->id }}">
                                                    @can('modifier services')
                                                    <a class="dropdown-item text-warning" href="{{ route('admin.services.edit', $service->id) }}">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    @endcan
                                                    @can('supprimer services')
                                                    <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST" onsubmit="return confirmDelete(event);" class="d-inline">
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



