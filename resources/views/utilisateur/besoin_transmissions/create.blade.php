@extends('index')
@section('content')

<div class="content-wrapper">
    <div class="container-fluid">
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

        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Créer un etat de besoins</div>
                        </div>
                        <hr>

                        <form action="{{ route('utilisateur.besoins-transmissions.store') }}" method="POST" >
                            @csrf

                            <div class="form-group row justify-content-center">
                                 <label for="libelle_etat">Libelle Etat de besoins</label>
                                 <input type="text" name="libelle_etat" id="libelle_etat" value="{{ old('libelle_etat') }}" class="form-control" placeholder="Entrer le libelle etat de besoin">
                                 @error('libelle_etat')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                             </div>
                            <div class="row">
                                <div id="designations-container">
                                        <div id="designations-container">
                                            <div class="form-row align-items-end designation-row">
                                                <div class="form-group col-md-4">
                                                    <input type="text" name="designations[0][designation]" class="form-control" placeholder="Désignation">
                                                </div>
                                                <div class="form-group col-md-3">
                                                    <input type="text" name="designations[0][quantite]" class="form-control" placeholder="Quantité">
                                                </div>
                                                <div class="form-group col-md-3">
                                                    <input type="text" name="designations[0][prix_unit]" class="form-control" placeholder="Prix unitaire">
                                                </div>
                                                <div class="form-group col-md-2">
                                                    <button type="button" class="btn btn-success btn-add">+</button>
                                                </div>
                                            </div>
                                        </div>

                                </div>
                            </div>
                            <div class="form-group py-2">
                                <div class="text-right">
                                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>

 {{-- Tableau des états de besoins --}}
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @can('créer modeles')
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Tableau des États de besoins</div>
                        </div>
                        @endcan

                        <div class="table-responsive">
                            <table id="permissionsTable" class="display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Libellé État</th>
                                        <th>Nombre de demandes</th>
                                        @can('valider etat_besoins')
                                        <th>État du Dossier</th>
                                        @endcan
                                        <th>Date de création</th>
                                        <th>Créé par</th>
                                        @can('Imprimer etat_besoins')
                                        <th>Impression</th>
                                        @endcan
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($groupedBesoins as $libelle => $besoins)
                                    <tr>
                                        <td>{{ $libelle }}</td>
                                        <td>{{ $besoins->count() }}</td>
                                        @can('valider etat_besoins')
                                        <td>
                                            @php
                                                $statut = $besoins->first()->statut;
                                                $badge = match($statut) {
                                                    'valide', 'validé' => '<span class="badge bg-success">Validé</span>',
                                                    'rejete', 'rejeté' => '<span class="badge bg-danger">Rejeté</span>',
                                                    'en_cours' => '<span class="badge bg-warning">En cours</span>',
                                                    default => '<span class="badge bg-secondary">En attente</span>',
                                                };
                                            @endphp
                                            {!! $badge !!}
                                        </td>
                                        @endcan
                                        <td>{{ $besoins->first()->created_at->format('d/m/Y') }}</td>
                                        <td>{{ $besoins->first()->users->name }} {{ $besoins->first()->users->prename }}</td>
                                        @can('Imprimer etat_besoins')
                                        <td>
                                            <a class="btn btn-sm btn-outline-info"
                                               href="{{ route('utilisateur.besoins-transmissions.print', ['libelle_etat_id' => $besoins->first()->libelle_etat_id]) }}" target="_blank">
                                                <i class="fa fa-print"></i>
                                            </a>
                                        </td>
                                        @endcan
                                        <td>
                                            @can('action etat_besoins')
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenuButton{{ $besoins->first()->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-sm" aria-labelledby="dropdownMenuButton{{ $besoins->first()->id }}">
                                                    @can('modifier etat_besoins')
                                                    <a href="{{ route('utilisateur.besoins-transmissions.edit', $besoins->first()->libelle_etat_id) }}"
                                                       class="dropdown-item text-warning">
                                                        <i class="fas fa-pencil-alt"></i>
                                                    </a>
                                                    @endcan
                                                    @can('show etat_besoins')
                                                    <a class="dropdown-item text-success"
                                                       href="{{ route('utilisateur.besoins-transmissions.show', $besoins->first()->libelle_etat_id) }}">
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                    @endcan
                                                    @can('supprimer etat_besoins')
                                                    <form action="{{ route('utilisateur.besoins-transmissions.destroy', $besoins->first()->libelle_etat_id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce groupe de besoins ?')">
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
                    </div> <!-- .card-body -->
                </div> <!-- .card -->
            </div> <!-- .col -->
        </div> <!-- .row -->

    </div>
</div>

<!-- Modals pour afficher le motif de rejet -->
@foreach($groupedBesoins as $libelle => $besoins)
    @php
        $statut = $besoins->first()->statut;
        $motif = $besoins->first()->motif_rejet;
    @endphp
    @if(($statut === 'rejete' || $statut === 'rejeté') && $motif)
    <div class="modal fade" id="motifRejetModalCreate{{ $besoins->first()->libelle_etat_id }}" tabindex="-1" role="dialog" aria-labelledby="motifRejetModalCreateLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="motifRejetModalCreateLabel">
                        <i class="fas fa-exclamation-triangle"></i> Motif de Rejet
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <strong>État de besoin :</strong> {{ $libelle }}
                    </div>
                    <p><strong>Motif du rejet :</strong></p>
                    <p class="border p-3 bg-light">{{ $motif }}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>
    @endif
@endforeach

@endsection

@if(session('print_ready') && session('libelle_etat_id'))
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            if (confirm("Voulez-vous imprimer cet état de besoins ?")) {
                // Rediriger vers la route d'impression
                window.location.href = "{{ route('utilisateur.besoins-transmissions.imprimer', ['libelle_etat_id' => session('libelle_etat_id')]) }}";
            }
        });
    </script>
@endif






