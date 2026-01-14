@extends('index')
@section('title', 'Liste des Bons')
@section('content')

<div class="content-wrapper">
    <div class="container-fluid">
        <!-- Messages de notification -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                {{ $errors->first() }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" style="background-color: #e60f7a; color: white;">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @can('Ajout bon')
                            
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title m-0">Liste des Bons</h5>
                            <a href="{{ route('utilisateur.bons.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Nouveau Bon
                            </a>
                        </div>
                        @endcan
                        <hr>

                        <!-- Tableau des bons -->
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>N° Bon</th>
                                        <th>Libellé</th>
                                        <th>Demandeur</th>
                                        <th>Service</th>
                                        <th>Date</th>
                                        <th>État</th>
                                        @can('Imprimer bons')
                                        <th>Imprime</th>
                                        @endcan
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($bons as $bon)
                                        <tr>
                                            <td>{{ $bon->id }}</td>
                                            <td>{{ $bon->libelle_bon }}</td>
                                            <td>{{ $bon->name_bon }} ({{ $bon->inco_bon }})</td>
                                            <td>{{ optional($bon->service)->libelle ?? 'Service introuvable' }}</td>
                                            <td>{{ $bon->date_bon->format('d/m/Y') }}</td>
                                            <td>
                                                @if($bon->etat_bon === 'en attente')
                                                    <form action="{{ route('utilisateur.bons.update-status', $bon->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-link p-0 border-0 bg-transparent" style="cursor: pointer;">
                                                            {{ $bon->etat_bon }}
                                                        </button>
                                                    </form>
                                                @else
                                                    {{ $bon->etat_bon }}
                                                @endif
                                            </td>
                                        @can('Imprimer bons')
                                            <td>
                                                <a class="btn btn-sm btn-outline-info"
                                                href="{{ route('utilisateur.bons.print', ['bon' => $bon]) }}" 
                                                target="_blank">
                                                    <i class="fa fa-print"></i>
                                                </a>
                                            </td>
                                            @endcan
                                            <td>
                                            @can('action bons')
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenuButton{{ $bon->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-sm" aria-labelledby="dropdownMenuButton{{ $bon->id }}">
                                                    @can('show bons')
                                                    <a  class="dropdown-item text-success"
                                                        href="{{route('utilisateur.bons.show', $bon->id)}}"> <i
                                                            class="fa fa-eye"></i></a>
                                                    @endcan
                                                    {{-- @if ($bon->is_active)
                                                    @can('reintegration')
                                                            <form action="{{ route('utilisateur.bons.reintegration', $bon->id) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment réintégrer ce véhicule ?');">
                                                            @csrf
                                                            <button type="submit" class="dropdown-item text-info">
                                                                <i class="fas fa-undo"></i> Réintégrer
                                                            </button>
                                                            </form>
                                                            @endcan --}}
                                                        @can('modifier bons')
                                                            <a class="dropdown-item text-warning" href="{{ route('utilisateur.bons.edit', $bon->id) }}">
                                                                <i class="fas fa-edit"></i> 
                                                            </a>  
                                                        @endcan
                                                            
                                                        @can('supprimer bons')
                                                            <form action="{{ route('utilisateur.bons.destroy', $bon->id) }}" method="POST" onsubmit="return confirmDelete(event);" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="dropdown-item text-danger">
                                                                    <i class="fas fa-trash-alt"></i> 
                                                                </button>
                                                            </form>
                                                        @endcan
                                                    {{-- @endif --}}
                                                </div>
                                            </div>
                                            @endcan
                                        </td>
                                            {{-- <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('utilisateur.bons.show', $bon->id) }}" 
                                                       class="btn btn-sm btn-info" title="Voir">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('utilisateur.bons.edit', $bon->id) }}" 
                                                       class="btn btn-sm btn-warning" title="Modifier">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('utilisateur.bons.destroy', $bon->id) }}" 
                                                          method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger" 
                                                                title="Supprimer" onclick="return confirm('Êtes-vous sûr ?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td> --}}
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center">Aucun bon trouvé</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if($bons->hasPages())
                            <div class="d-flex justify-content-center mt-3">
                                {{ $bons->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Initialisation des tooltips
    $('[title]').tooltip();
    
    // Masquer automatiquement les alertes après 5 secondes
    setTimeout(function() {
        $('.alert').alert('close');
    }, 5000);
});
</script>
@endpush