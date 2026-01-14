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
                            <div class="card-title m-0">Tableaux des conducteurs</div>
                        </div>  
                        @endcan
                        <div class="table-responsive">
                            <table id="permissionsTable" class=" display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">Inco</th>
                                        <th scope="col">Grade</th>
                                        <th scope="col">Nom</th>
                                        <th scope="col">Prénom </th>
                                        <th scope="col">Type de permis</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($conducteurs as $conducteur)
                                    <tr> 
                                        <td>{{ $conducteur->inco_conduc }}</td>
                                        <td>{{ $conducteur->grades->libelleGrade ?? 'N/A'}}</td>
                                        <td>{{ $conducteur->nom_conduc }}</td>
                                        <td>{{ $conducteur->prenom_conduc }}</td>
                                        <td>{{ $conducteur->permis->nomPermi ?? 'N/A'}}</td>
                                        <td>
                                            @can('action conducteurs')
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenuButton{{ $conducteur->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-sm" aria-labelledby="dropdownMenuButton{{ $conducteur->id }}">
                                                    @can('modifier conducteurs')
                                                    <a class="dropdown-item text-warning" href="{{ route('utilisateur.conducteurs.edit', $conducteur->id) }}">
                                                        <i class="fas fa-edit"></i>
                                                    </a>  
                                                    @endcan
                                                    @can('show conducteurs')
                                                    <a  class="dropdown-item text-success"
                                                        href="{{route('utilisateur.conducteurs.show', $conducteur->id)}}"> <i
                                                            class="fa fa-eye"></i></a>
                                                    @endcan
                                                    @can('supprimer conducteurs')
                                                    <form action="{{ route('utilisateur.conducteurs.destroy', $conducteur->id) }}" method="POST" onsubmit="return confirmDelete(event);" class="d-inline">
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



