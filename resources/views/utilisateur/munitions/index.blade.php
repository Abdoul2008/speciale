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
                        @can('créer Munitions')
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Tableaux des munitions</div>
                        </div>  
                        @endcan
                        <div class="table-responsive">
                            <table id="permissionsTable" class=" display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">Unité mesure</th>
                                        <th scope="col">Categorie munition</th>
                                        <th scope="col">Lot de fabrication</th>
                                        <th scope="col">Calibre</th>
                                        <th scope="col">Marque </th>
                                        <th scope="col">Date Péremption </th>
                                        <th scope="col">Quantite </th>
                                        <th scope="col">Observation</th>
                                        <th scope="col">Créé par</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($munitions as $munition)
                                    <tr> 
                                        <td><a  class="dropdown-item text-sky-400"
                                            href="{{route('utilisateur.munitioncomptes.edit', $munition->id)}}"> <i
                                            class="fa fa-eye"></i>
                                        </a></td>
                                        <td>{{ $munition->cat_munition }}</td>
                                        <td>{{ $munition->lot_fabrication }}</td>
                                        <td>{{ $munition->calibre->nomCalibrearme ?? 'N/A'}}</td>
                                        <td>{{ $munition->marquearme->nomMarquearme ?? 'N/A'}}</td>
                                        <td>{{ $munition->date_peremption ?? 'N/A'}}</td>
                                        <td>{{ $munition->quant_munition ?? 'N/A'}}</td>
                                        <td>{{ $munition->observe_numition }}</td>
                                        <td>{{ $munition->creator?->name ?? 'N/A' }}</td>
                                        <td>
                                            @can('action Munitions')
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenuButton{{ $munition->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-sm" aria-labelledby="dropdownMenuButton{{ $munition->id }}">
                                                    @can('modifier Munitions')
                                                    <a class="dropdown-item text-warning" href="{{ route('utilisateur.munitions.edit', $munition->id) }}">
                                                        <i class="fas fa-edit"></i>
                                                    </a>  
                                                    @endcan
                                                    @can('show Munitions')
                                                    <a  class="dropdown-item text-success"
                                                        href="{{route('utilisateur.munitions.show', $munition->id)}}"> <i
                                                            class="fa fa-eye"></i></a>
                                                    @endcan
                                                    @can('supprimer Munitions')
                                                    <form action="{{ route('utilisateur.munitions.destroy', $munition->id) }}" method="POST" onsubmit="return confirmDelete(event);" class="d-inline">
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



