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
                        @can('créer utilisateurs')
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Vertical Form</div>
                            <a class="btn btn-primary btn-round" href="{{ route('admin.users.create') }}">
                                <i class="fa fa-plus"></i> Ajouter un utilisateur
                            </a>
                        </div>  
                        @endcan
                        <div class="table-responsive">
                            <table id="permissionsTable" class=" display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col" >NOM</th>
                                        <th scope="col" >PRENOM</th>
                                        <th scope="col" >SERVICE</th>
                                        <th scope="col" >TELEPHONE</th>
                                        <th scope="col" >SEXE</th>
                                        <th scope="col" >Email</th>
                                        @can('active utilisateurs')
                                        <th scope="col" >stat</th>
                                        @endcan
                                        <th scope="col" >Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($users as $user)
                                    <tr>

                                        <td> {{$user->name}}</td>
                                        <td> {{$user->prename}}</td>
                                        <td>{{ $user->services ? $user->services->libelle : 'Aucun service' }}</td>
                                        <td> {{$user->phone}}</td>
                                        <td> {{$user->sexe}}</td>
                                        <td> {{$user->email}}</td>
                                        @can('active utilisateurs')
                                        <td>
                                            <form action="{{ route('admin.users.toggleStatut', $user->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm {{ $user->statut == 'A' ? 'btn-success' : 'btn-secondary' }}">
                                                    {{ $user->statut == 'A' ? 'Actif' : 'Inactif' }}
                                                </button>
                                            </form>
                                        </td>
                                        @endcan                                        
                                        <td>
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenuButton{{ $user->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-sm" aria-labelledby="dropdownMenuButton{{ $user->id }}">
                                                    @can('Assigne rôles')
                                                    <a class="dropdown-item text-primary" href="{{ route('admin.users.show', $user->id) }}">Roles</a>
                                                    @endcan
                                                    @can('modifier utilisateurs')
                                                    <a class="dropdown-item text-warning" href="{{ route('admin.users.edit', $user->id) }}">
                                                        <i class="fas fa-edit"></i>
                                                    </a>  
                                                    @endcan
                                                    <a  class="dropdown-item text-success"
                                                        href="{{route('admin.users1.show', $user->id)}}"> <i
                                                            class="fa fa-eye"></i></a>
                                                    @can('supprimer utilisateurs')
                                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirmDelete(event);" class="d-inline">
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



