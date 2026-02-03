@extends('index')
@section('content')

<div class="content-wrapper">
    <div class="container-fluid">
        @if(session('success'))
            <div id="success-message" style="background-color: green; color: white; padding: 10px; border-radius: 5px;">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div id="error-message" class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">
                                <i class="fas fa-exchange-alt"></i> Affectations Matériel transmission
                            </div>
                            @can('créer Affectations transmission')
                            <a href="{{ route('utilisateur.affectation-transmissions.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Nouvelle Affectation
                            </a>
                            @endcan
                        </div>
                        <hr>

                        <div class="table-responsive">
                            <table id="affectationsTable" class="display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Matériel</th>
                                        <th>Bénéficiaire</th>
                                        <th>Service</th>
                                        <th>Date Affectation</th>
                                        <th>Date Réintégration</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($affectations as $affectation)
                                        <tr>
                                            <td>
                                                <strong>{{ $affectation->transmission->typeinfo->type ?? 'N/A' }}</strong>
                                                <br>
                                                <small class="text-muted">
                                                    {{ $affectation->transmission->designation ?? '' }}
                                                </small>
                                            </td>
                                            <td>
                                                <strong>{{ $affectation->nom }} {{ $affectation->prenom }}</strong>
                                                @if($affectation->grade)
                                                    <br><small class="text-muted">{{ $affectation->grade }}</small>
                                                @endif
                                            </td>
                                            <td>{{ $affectation->service->nom ?? 'N/A' }}</td>
                                            <td>{{ $affectation->date_affectation ? $affectation->date_affectation->format('d/m/Y') : '-' }}</td>
                                            <td>{{ $affectation->date_reintegration ? $affectation->date_reintegration->format('d/m/Y') : '-' }}</td>
                                            <td>
                                                @if($affectation->is_active)
                                                    <span class="badge badge-success">Active</span>
                                                @else
                                                    <span class="badge badge-secondary">Réintégré</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-primary dropdown-toggle"
                                                            type="button"
                                                            id="dropdownMenu{{ $affectation->id }}"
                                                            data-toggle="dropdown"
                                                            aria-haspopup="true"
                                                            aria-expanded="false">
                                                        Actions
                                                    </button>
                                                    <div class="dropdown-menu" aria-labelledby="dropdownMenu{{ $affectation->id }}">
                                                        @can('show Affectations transmission')
                                                        <a class="dropdown-item text-success"
                                                           href="{{ route('utilisateur.affectation-transmissions.show', $affectation->id) }}">
                                                            <i class="fa fa-eye"></i> Voir
                                                        </a>
                                                        @endcan

                                                        @can('show Affectations transmission')
                                                        <a class="dropdown-item text-primary"
                                                           href="{{ route('utilisateur.affectation-transmissions.print', $affectation->id) }}"
                                                           target="_blank">
                                                            <i class="fa fa-print"></i> Imprimer BE
                                                        </a>
                                                        @endcan

                                                        @if($affectation->is_active)
                                                            @can('modifier Affectations transmission')
                                                            <a class="dropdown-item text-warning"
                                                               href="{{ route('utilisateur.affectation-transmissions.edit', $affectation->id) }}">
                                                                <i class="fas fa-edit"></i> Modifier
                                                            </a>
                                                            @endcan

                                                            @can('reintegrer Affectations transmission')
                                                            <form action="{{ route('utilisateur.affectation-transmissions.reintegrer', $affectation->id) }}"
                                                                  method="POST"
                                                                  onsubmit="return confirm('Êtes-vous sûr de vouloir réintégrer ce matériel ?');"
                                                                  class="d-inline">
                                                                @csrf
                                                                @method('PATCH')
                                                                <button type="submit" class="dropdown-item text-info">
                                                                    <i class="fas fa-undo"></i> Réintégrer
                                                                </button>
                                                            </form>
                                                            @endcan
                                                        @endif

                                                        @can('supprimer Affectations transmission')
                                                        <form action="{{ route('utilisateur.affectation-transmissions.destroy', $affectation->id) }}"
                                                              method="POST"
                                                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette affectation ?');"
                                                              class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item text-danger">
                                                                <i class="fas fa-trash-alt"></i> Supprimer
                                                            </button>
                                                        </form>
                                                        @endcan
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted">
                                                <i class="fas fa-inbox fa-3x mb-3"></i>
                                                <p>Aucune affectation enregistrée</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    'use strict';

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initScript);
    } else {
        initScript();
    }

    function initScript() {
        // Initialiser DataTable
        if (window.jQuery && typeof $('#affectationsTable').DataTable === 'function') {
            $('#affectationsTable').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/fr-FR.json'
                },
                order: [[3, 'desc']]
            });
        }

        // Auto-hide messages
        setTimeout(function() {
            const successMsg = document.getElementById('success-message');
            const errorMsg = document.getElementById('error-message');
            if (successMsg) successMsg.style.display = 'none';
            if (errorMsg) errorMsg.style.display = 'none';
        }, 5000);
    }
})();
</script>

@endsection

