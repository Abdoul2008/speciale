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
                            <div class="card-title m-0">Tableaux des maintenances</div>
                        </div>  
                        @endcan
                        <div class="table-responsive">
                            <table id="permissionsTable" class=" display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">Inco</th>
                                        <th scope="col">N° Châssis</th>
                                        <th scope="col">Immatriculation</th>
                                        <th scope="col">Panne Observer</th>
                                        <th scope="col">Date arriver engins</th>
                                        <th scope="col">Validité</th>
                                        <th scope="col">Suite Donnée</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($maintenances->isEmpty())
                                        <div class="alert alert-info text-center">Aucune maintenance enregistrée.</div>
                                    @else
                                        
                                    @foreach ($maintenances as $maintenance)
                                    <tr> 
                                        <td>{{ $maintenance->inco }}</td>
                                        <td>
                                            @if ($maintenance->vehicule_id && $maintenance->vehicules)
                                                {{ $maintenance->vehicules->numero_chassis ?? 'N/A' }}
                                            @else
                                                {{ $maintenance->chassis_maint ?? 'N/A' }}
                                            @endif
                                        </td>
                                        <td>
                                            @if ($maintenance->vehicule_id && $maintenance->vehicules)
                                                {{ $maintenance->vehicules->immatriculation ?? 'N/A' }}
                                            @else
                                                {{ $maintenance->immat_maint ?? 'N/A' }}
                                            @endif
                                        </td>

                                        <td>{{ $maintenance->panne }}</td>
                                        <td>{{ \Carbon\Carbon::parse($maintenance->date_maint)->format('d/m/Y') }}</td> 
                                        <!-- Colonne photo -->
                                        <td>
                                            @if ($maintenance->suivi)
                                                @if ($maintenance->suivi->suivie === 'réparé')
                                                    <span class="badge bg-success">Validé</span>
                                                @elseif ($maintenance->suivi->suivie === 'non réparé')
                                                    <span class="badge bg-warning">Non réparé</span>
                                                @endif
                                            @else
                                                <span class="badge bg-danger">En cours</span>
                                            @endif
                                        </td>

                                        <td>
                                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#suiteModal{{ $maintenance->id }}">
                                                Ajouter
                                            </button>
                                        </td>                                  
                                        <td>
                                            @can('action maintenances')
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenuButton{{ $maintenance->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-sm" aria-labelledby="dropdownMenuButton{{ $maintenance->id }}">
                                                    @can('modifier maintenances')
                                                    <a class="dropdown-item text-warning" href="{{ route('utilisateur.maintenances.edit', $maintenance->id) }}">
                                                        <i class="fas fa-edit"></i>
                                                    </a>  
                                                    @endcan
                                                    @can('show maintenances')
                                                    <a  class="dropdown-item text-success"
                                                        href="{{route('utilisateur.maintenances.show', $maintenance->id)}}"> <i
                                                            class="fa fa-eye"></i></a>
                                                    @endcan
                                                    @can('supprimer maintenances')
                                                    <form action="{{ route('utilisateur.maintenances.destroy', $maintenance->id) }}" method="POST" onsubmit="return confirmDelete(event);" class="d-inline">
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
                                    <!-- Modal -->
                                    <div class="modal fade" id="suiteModal{{ $maintenance->id }}" tabindex="-1" aria-labelledby="suiteModalLabel{{ $maintenance->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <form action="{{ route('utilisateur.engins.suite', $maintenance->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="maintenance_id" value="{{ $maintenance->id }}">
                                            <div class="modal-content" style="background-color: #6f42c1; color: rgb(255, 255, 255);">
                                            <div class="modal-content" style="background-color: #0d0ae2; color: rgb(255, 255, 255);">
                                            <h5 class="modal-title" id="suiteModalLabel{{ $maintenance->id }}">Suite Donnée</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                                            </div>
                                            <div class="modal-body">
                                            <div class="mb-3">
                                                <label for="suivie" class="form-label">Suivie</label>
                                                <select name="suivie" id="suivie" class="form-select" required>
                                                <option value="">-- Choisir --</option>
                                                <option value="réparé">Réparé</option>
                                                <option value="non réparé">Non réparé</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label for="date_reparation" class="form-label">Date de réparation</label>
                                                <input type="date" name="date_reparation" class="form-control" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="cout_reparation" class="form-label">Coût de réparation</label>
                                                <input type="number" name="cout_reparation" class="form-control" min="0" step="0.01" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="piece_echangee" class="form-label">Pièce échangée</label>
                                                <input type="text" name="piece_echangee" class="form-control">
                                            </div>
                                            <div class="mb-3">
                                                <label for="observation" class="form-label">Observation</label>
                                                <textarea name="observation" class="form-control" rows="3"></textarea>
                                            </div>
                                            </div>
                                            <div class="modal-footer">
                                            <button type="submit" class="btn btn-success">Enregistrer</button>
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                            </div>
                                        </div>
                                        </form>
                                    </div>
                                    </div>
                                        @endforeach
                                        @endif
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



