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
                        @can('créer rôles')
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Vertical Form</div>
                            <a class="btn btn-primary btn-round" href="{{ route('admin.roles.create') }}">
                                <i class="fa fa-plus"></i> Ajouter des roles
                            </a>
                        </div>
                        @endcan
                        <div class="table-responsive">
                            <table id="permissionsTable" class=" display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col" >Nom role</th>
                                        <th scope="col" >Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($roles as $role)
                                    <tr>

                                        <td> {{$role->name}}</td>
                                        <td >
                                            @can('modifier rôles')
                                            <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-sm btn-warning me-2" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @endcan
                                            @can('supprimer rôles')
                                            <form action="{{ route('admin.roles.destroy', $role->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Voulez-vous vraiment supprimer ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Supprimer">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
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
