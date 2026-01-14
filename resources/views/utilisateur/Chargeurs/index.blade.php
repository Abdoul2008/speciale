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
                        @can('créer Chargeurs')
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Tableaux des chargeurs</div>
                        </div>  
                        @endcan
                        <div class="table-responsive">
                            <table id="permissionsTable" class=" display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">Materiau chargeur</th>
                                        <th scope="col">Contenance </th>
                                        <th scope="col">Calibre chargeur</th>
                                        <th scope="col">Quantite chargeur</th>
                                        <th scope="col">Etat</th>
                                        <th scope="col">Date d'aquisition </th>
                                        <th scope="col">Observation</th>
                                        <th scope="col">Créé par</th>
                                        @can('action Chargeurs')
                                        <th scope="col">Actions</th>
                                        @endcan
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($chargeurs as $chargeur)
                                    <tr> 
                                        <td>{{ $chargeur->materiau }}</td>
                                        <td>{{ $chargeur->capacite }}</td>
                                        <td>{{ $chargeur->calibre->nomCalibrearme ?? 'N/A'}}</td>
                                        <td>{{ $chargeur->quant_chargeur }}</td>
                                        <td>{{ $chargeur->etat }}</td>
                                        <td>{{ $chargeur->date_aqui }}</td>
                                        <td>{{ $chargeur->observe_chargeur ?? 'N/A'}}</td>
                                        <td>{{ $chargeur->creator?->name ?? 'N/A' }}</td>
                                        <td>
                                            @can('action Chargeurs')
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenuButton{{ $chargeur->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-sm" aria-labelledby="dropdownMenuButton{{ $chargeur->id }}">
                                                    @can('modifier Chargeurs')
                                                    <a class="dropdown-item text-warning" href="{{ route('utilisateur.chargeurs.edit', $chargeur->id) }}">
                                                        <i class="fas fa-edit"></i>
                                                    </a>  
                                                    @endcan
                                                    @can('show Chargeurs')
                                                    <a  class="dropdown-item text-success"
                                                        href="{{route('utilisateur.chargeurs.show', $chargeur->id)}}"> <i
                                                            class="fa fa-eye"></i></a>
                                                    @endcan
                                                    @can('supprimer Chargeurs')
                                                    <form action="{{ route('utilisateur.chargeurs.destroy', $chargeur->id) }}" method="POST" onsubmit="return confirmDelete(event);" class="d-inline">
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



