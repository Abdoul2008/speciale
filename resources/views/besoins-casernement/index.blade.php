@extends('index')

@section('title', 'Besoins Casernement')

@section('content')
<div class="pcoded-inner-content">
    <div class="main-body">
        <div class="page-wrapper">
            <div class="page-body">
                <div class="card">
                    <div class="card-header">
                        <h5>États de Besoin Casernement</h5>
                        <div class="card-header-right">
                            @can('créer Besoins Casernement')
                            <a href="{{ route('utilisateur.besoins-casernement.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus"></i> Créer
                            </a>
                            @endcan
                        </div>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show">
                                {{ session('success') }}
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show">
                                {{ session('error') }}
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                            </div>
                        @endif

                        <!-- Filtres -->
                        <div class="card mb-3">
                            <div class="card-body">
                                <form method="GET">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label>Statut</label>
                                            <select name="statut" class="form-control">
                                                <option value="">Tous</option>
                                                <option value="en_attente" {{ request('statut') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                                <option value="en_cours" {{ request('statut') == 'en_cours' ? 'selected' : '' }}>En cours</option>
                                                <option value="valide" {{ request('statut') == 'valide' ? 'selected' : '' }}>Validé</option>
                                                <option value="rejete" {{ request('statut') == 'rejete' ? 'selected' : '' }}>Rejeté</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label>Service</label>
                                            <select name="service_id" class="form-control">
                                                <option value="">Tous</option>
                                                @foreach($services as $service)
                                                    <option value="{{ $service->id }}" {{ request('service_id') == $service->id ? 'selected' : '' }}>
                                                        {{ $service->nom }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label>&nbsp;</label>
                                            <div>
                                                <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filtrer</button>
                                                <a href="{{ route('utilisateur.besoins-casernement.index') }}" class="btn btn-secondary"><i class="fas fa-redo"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Tableau -->
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>N° Groupe</th>
                                        <th>Libellé</th>
                                        <th>Service</th>
                                        <th>Panne</th>
                                        <th>Articles</th>
                                        <th>Montant</th>
                                        <th>Statut</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($besoins as $besoin)
                                        @php
                                            $total = \App\Models\Besoin::where('libelle_etat_id', $besoin->libelle_etat_id)->sum('prix_total');
                                            $nb = \App\Models\Besoin::where('libelle_etat_id', $besoin->libelle_etat_id)->count();
                                        @endphp
                                        <tr>
                                            <td><strong>{{ $besoin->numero_groupe }}</strong></td>
                                            <td>{{ $besoin->libelle_etat }}</td>
                                            <td>{{ $besoin->service->nom ?? 'N/A' }}</td>
                                            <td>
                                                @if($besoin->panne)
                                                    <span class="badge badge-info">{{ $besoin->panne->code_panne }}</span>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>{{ $nb }}</td>
                                            <td>{{ number_format($total, 0, ',', ' ') }} F</td>
                                            <td>
                                                @if($besoin->statut == 'en_attente')
                                                    <span class="badge badge-warning">En attente</span>
                                                @elseif($besoin->statut == 'en_cours')
                                                    <span class="badge badge-info">En cours</span>
                                                @elseif($besoin->statut == 'valide')
                                                    <span class="badge badge-success">Validé</span>
                                                @else
                                                    <span class="badge badge-danger">Rejeté</span>
                                                @endif
                                            </td>
                                            <td>{{ $besoin->created_at->format('d/m/Y') }}</td>
                                            <td>
                                                <a href="{{ route('utilisateur.besoins-casernement.show', $besoin->libelle_etat_id) }}" class="btn btn-sm btn-info" title="Voir">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('utilisateur.besoins-casernement.print', $besoin->libelle_etat_id) }}"
                                                   class="btn btn-sm btn-secondary" target="_blank" title="Imprimer">
                                                    <i class="fas fa-print"></i>
                                                </a>
                                                @if($besoin->statut == 'en_attente')
                                                    @can('modifier Besoins Casernement')
                                                    <a href="{{ route('utilisateur.besoins-casernement.edit', $besoin->libelle_etat_id) }}" class="btn btn-sm btn-warning" title="Modifier">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    @endcan
                                                    @can('supprimer Besoins Casernement')
                                                    <form action="{{ route('utilisateur.besoins-casernement.destroy', $besoin->libelle_etat_id) }}" method="POST" class="d-inline"
                                                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet état de besoin ?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                    @endcan
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center">Aucun besoin trouvé</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{ $besoins->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
