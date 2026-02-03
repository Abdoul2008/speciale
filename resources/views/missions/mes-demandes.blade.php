@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-tasks"></i> Mes Demandes - Parc {{ ucfirst($typeParc) }}
                    </h5>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover" id="demandesTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Mission</th>
                                    <th>Chef de Mission</th>
                                    <th>Objet Demandé</th>
                                    <th>Quantité</th>
                                    <th>Observation</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($demandes as $demande)
                                <tr>
                                    <td>{{ $demande->id }}</td>
                                    <td>
                                        <a href="{{ route('missions.show', $demande->mission) }}">
                                            Mission #{{ $demande->mission->id }}
                                        </a><br>
                                        <small class="text-muted">
                                            {{ $demande->mission->date_debut->format('d/m/Y') }} -
                                            {{ $demande->mission->date_fin->format('d/m/Y') }}
                                        </small>
                                    </td>
                                    <td>
                                        <strong>{{ $demande->mission->prenom_chef }} {{ $demande->mission->nom_chef }}</strong><br>
                                        <small class="text-muted">{{ $demande->mission->nombre_elements }} éléments</small>
                                    </td>
                                    <td><strong>{{ $demande->objet_demande }}</strong></td>
                                    <td><span class="badge bg-secondary">{{ $demande->quantite }}</span></td>
                                    <td>{{ $demande->observation ?? '-' }}</td>
                                    <td>{!! $demande->statut_badge !!}</td>
                                    <td>
                                        @if($demande->statut === 'en_attente')
                                        <button type="button" class="btn btn-sm btn-primary"
                                                data-toggle="modal" data-target="#modalTraiter{{ $demande->id }}">
                                            <i class="fas fa-check"></i> Traiter
                                        </button>
                                        @else
                                        <button type="button" class="btn btn-sm btn-info"
                                                data-toggle="modal" data-target="#modalVoir{{ $demande->id }}">
                                            <i class="fas fa-eye"></i> Voir
                                        </button>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center">Aucune demande pour votre parc</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Modals -->
                    @foreach($demandes as $demande)
                        <!-- Modal Traiter -->
                        <div class="modal fade" id="modalTraiter{{ $demande->id }}" tabindex="-1" role="dialog">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <form action="{{ route('missions.demandes.traiter', $demande) }}" method="POST">
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title">Traiter la Demande #{{ $demande->id }}</h5>
                                            <button type="button" class="close" data-dismiss="modal">
                                                <span>&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <p><strong>Objet:</strong> {{ $demande->objet_demande }}</p>
                                            <p><strong>Quantité:</strong> {{ $demande->quantite }}</p>

                                            <div class="form-group">
                                                <label for="statut{{ $demande->id }}">Statut <span class="text-danger">*</span></label>
                                                <select class="form-control" id="statut{{ $demande->id }}" name="statut" required>
                                                    <option value="traite">Traité</option>
                                                    <option value="livre">Livré</option>
                                                    <option value="refuse">Refusé</option>
                                                </select>
                                            </div>

                                            <div class="form-group">
                                                <label for="reponse{{ $demande->id }}">Réponse / Commentaire</label>
                                                <textarea class="form-control" id="reponse{{ $demande->id }}"
                                                          name="reponse_parc" rows="3"
                                                          placeholder="Indiquez votre réponse..."></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                                            <button type="submit" class="btn btn-primary">Enregistrer</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Voir -->
                        <div class="modal fade" id="modalVoir{{ $demande->id }}" tabindex="-1" role="dialog">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Détails de la Demande #{{ $demande->id }}</h5>
                                        <button type="button" class="close" data-dismiss="modal">
                                            <span>&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <table class="table table-sm">
                                            <tr>
                                                <th>Objet:</th>
                                                <td>{{ $demande->objet_demande }}</td>
                                            </tr>
                                            <tr>
                                                <th>Quantité:</th>
                                                <td>{{ $demande->quantite }}</td>
                                            </tr>
                                            <tr>
                                                <th>Observation:</th>
                                                <td>{{ $demande->observation ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <th>Statut:</th>
                                                <td>{!! $demande->statut_badge !!}</td>
                                            </tr>
                                            <tr>
                                                <th>Réponse du parc:</th>
                                                <td>{{ $demande->reponse_parc ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <th>Traité par:</th>
                                                <td>
                                                    @if($demande->traite_par)
                                                        {{ $demande->traitePar->name }}<br>
                                                        <small>{{ $demande->traite_le->format('d/m/Y à H:i') }}</small>
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <div class="mt-3">
                        {{ $demandes->links() }}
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
        $('#demandesTable').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.11.5/i18n/fr-FR.json"
            },
            "paging": false,
            "info": false
        });
    });
</script>
@endpush
