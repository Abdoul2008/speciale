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
                            <div class="card-title m-0">Tableaux des affectations</div>
                        </div>  
                        @endcan
                        <div class="table-responsive">
                            <table id="permissionsTable" class=" display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">Service</th>
                                        <th scope="col">N° Chassis</th>
                                        <th scope="col">Immatriculation</th>
                                        <th scope="col">Marques </th>
                                        <th scope="col">Date D'affectation</th>
                                        <th scope="col">Observation</th>
                                        <th scope="col">Suivie</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($affectations as $affectation)
                                    <tr> 
                                        <td>{{ $affectation->services->libelle }}</td>
                                        <td>{{ $affectation->vehicules->numero_chassis ?? 'N/A'}}</td>
                                        <td>{{ $affectation->vehicules->immatriculation ?? 'N/A'}}</td>
                                        <td>{{ $affectation->vehicules->marques->nomM ?? 'N/A'}}</td>
                                        <td>{{ $affectation->date_affect }}</td>
                                        <td>{{ $affectation->observe_affect }}</td>
                                        <td>
                                            @if ($affectation->is_active)
                                                <span class="badge badge-success">Affecté</span>
                                            @else
                                                <span class="badge badge-secondary">Réintégré</span>
                                            @endif
                                        </td>
                                        <td>
                                            @can('action affectations')
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenuButton{{ $affectation->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-sm" aria-labelledby="dropdownMenuButton{{ $affectation->id }}">
                                                    @can('show affectations')
                                                    <a  class="dropdown-item text-success"
                                                        href="{{route('utilisateur.affectations.show', $affectation->id)}}"> <i
                                                            class="fa fa-eye"></i></a>
                                                    @endcan
                                                    @if ($affectation->is_active)
                                                    @can('reintegration')
                                                            <form action="{{ route('utilisateur.affectations.reintegration', $affectation->id) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment réintégrer ce véhicule ?');">
                                                            @csrf
                                                            <button type="submit" class="dropdown-item text-info">
                                                                <i class="fas fa-undo"></i> Réintégrer
                                                            </button>
                                                            </form>
                                                            @endcan
                                                        @can('modifier affectations')
                                                            <a class="dropdown-item text-warning" href="{{ route('utilisateur.affectations.edit', $affectation->id) }}">
                                                                <i class="fas fa-edit"></i> 
                                                            </a>  
                                                        @endcan
                                                            
                                                        @can('supprimer affectations')
                                                            <form action="{{ route('utilisateur.affectations.destroy', $affectation->id) }}" method="POST" onsubmit="return confirmDelete(event);" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="dropdown-item text-danger">
                                                                    <i class="fas fa-trash-alt"></i> 
                                                                </button>
                                                            </form>
                                                        @endcan
                                                    @endif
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



