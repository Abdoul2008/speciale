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
                        @can('créer materielspecifiques')
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Materiels spécifique</div>
                            <a class="btn btn-primary btn-round" href="{{ route('utilisateur.materielspecifiques.create') }}">
                                <i class="fa fa-plus"></i> Ajouter un matériel spécifique
                            </a>
                        </div>  
                        @endcan
                        <div class="table-responsive">
                            <table id="permissionsTable" class=" display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col" >Nom matériel spécifique</th>
                                        <th scope="col" >N° Serie</th>
                                        @can('action matériel spécifique')
                                        <th scope="col" >Statut</th>
                                        @endcan 
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($materielspecifiques as $materielspecifique)
                                    <tr>

                                        <td> {{$materielspecifique->nomMat}}</td>
                                        <td>{{ $materielspecifique->num_serie ? $materielspecifique->num_serie : 'RAS' }}</td>  
                                        @can('action matériel spécifique')      
                                        <td>
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenuButton{{ $materielspecifique->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-sm" aria-labelledby="dropdownMenuButton{{ $materielspecifique->id }}">
                                                    @can('modifier matériel spécifique')
                                                    <a class="dropdown-item text-warning" href="{{ route('utilisateur.materielspecifiques.edit', $materielspecifique->id) }}">
                                                        <i class="fas fa-edit"></i>
                                                    </a>  
                                                    @endcan
                                                    @can('supprimer matériel spécifique')
                                                    <form action="{{ route('utilisateur.materielspecifiques.destroy', $materielspecifique->id) }}" method="POST" onsubmit="return confirmDelete(event);" class="d-inline">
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
                                        @endcan 
                                        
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



