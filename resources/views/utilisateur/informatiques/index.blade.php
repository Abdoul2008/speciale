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
                            <div class="card-title m-0">Modèle de vehicule</div>
                        </div>  
                        @endcan
                        <div class="table-responsive">
                            <table id="permissionsTable" class=" display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">Photo</th> <!-- Nouvelle colonne pour la photo -->
                                        <th scope="col">N° Serie</th>
                                        <th scope="col">Marque</th>
                                        <th scope="col">Type Materiel</th>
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
                                                N/A
                                            @endif
                                        </td> 
                                        <td>{{ $informatique->numero_serie }}</td>
                                        <td>{{ $informatique->designation ?? 'N/A' }}</td>
                                        <td>{{ $informatique->typeinfos->nomtypeinfo ?? 'N/A' }}</td>
                                        <td>{{ $informatique->etat }}</td>
                                        <td>{{ \Carbon\Carbon::parse($informatique->dateinfo)->format('d/m/Y') }}</td> 
                                        <!-- Colonne photo -->                                   
                                        <td>
                                            @can('action informatiques')
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenuButton{{ $informatique->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-sm" aria-labelledby="dropdownMenuButton{{ $informatique->id }}">
                                                    @can('modifier informatiques')
                                                    <a class="dropdown-item text-warning" href="{{ route('utilisateur.informatiques.edit', $informatique->id) }}">
                                                        <i class="fas fa-edit"></i>
                                                    </a>  
                                                    @endcan
                                                    @can('show informatiques')
                                                    <a  class="dropdown-item text-success"
                                                        href="{{route('utilisateur.informatiques.show', $informatique->id)}}"> <i
                                                            class="fa fa-eye"></i></a>
                                                    @endcan
                                                    @can('supprimer informatiques')
                                                    <form action="{{ route('utilisateur.informatiques.destroy', $informatique->id) }}" method="POST" onsubmit="return confirmDelete(event);" class="d-inline">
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



