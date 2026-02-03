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
                            <div class="card-title m-0">Créer un état de besoins Informatiques</div>
                        </div>
                        <hr>

                        <form action="{{ route('utilisateur.besoinsinformatiques.store') }}" method="POST" >
                            @csrf

                            <div class="form-group row justify-content-center">
                                 <label for="libelle_etat_info">Libellé État de besoins</label>
                                 <input type="text" name="libelle_etat_info" id="libelle_etat_info" value="{{ old('libelle_etat_info') }}" class="form-control" placeholder="Entrer le libellé état de besoin">
                                 @error('libelle_etat_info')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                             </div>
                            <div class="row">
                                <div id="designations-info-container">
                                    <div class="form-row align-items-end designation-info-row">
                                        <div class="form-group col-md-4">
                                            <input type="text" name="designations_info[0][designation_info]" class="form-control" placeholder="Désignation">
                                        </div>
                                        <div class="form-group col-md-3">
                                            <input type="text" name="designations_info[0][quantite_info]" class="form-control" placeholder="Quantité">
                                        </div>
                                        <div class="form-group col-md-3">
                                            <input type="text" name="designations_info[0][prix_unit_info]" class="form-control" placeholder="Prix unitaire">
                                        </div>
                                        <div class="form-group col-md-2">
                                            <button type="button" class="btn btn-success btn-add">+</button>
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
                        @can('créer Etat besoins informatiques')
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Tableau des États de besoins informatiques</div>
                        </div>
                        @endcan

                        <div class="table-responsive">
                            <table id="permissionsTable" class="display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Libellé État</th>
                                        <th>Nombre de demandes</th>
                                        @can('valider Etat besoins informatiques')
                                        <th>État du Dossier</th>
                                        @endcan
                                        <th>Date de création</th>
                                        <th>Créé par</th>
                                        @can('Imprimer Etat besoins informatiques')
                                        <th>Impression</th>
                                        @endcan
                                        @can('action Etat besoins informatiques')
                                        <th>Actions</th>
                                        @endcan
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($groupedBesoinsInfos as $libelleInfo => $besoinInfos)
                                    <tr>
                                        <td>{{ $libelleInfo }}</td>
                                        <td>{{ $besoinInfos->count() }}</td>
                                        @can('valider Etat besoins informatiques')
                                        <td>
                                            @php
                                                $statut = $besoinInfos->first()->statut;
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
                                        <td>{{ $besoinInfos->first()->created_at->format('d/m/Y') }}</td>
                                        <td>{{ $besoinInfos->first()->users->name }} {{ $besoinInfos->first()->users->prename }}</td>
                                        @can('Imprimer Etat besoins informatiques')
                                        <td>
                                            <a class="btn btn-sm btn-outline-info"
                                               href="{{ route('utilisateur.besoinsinformatiques.print', ['libelle_etat_info_id' => $besoinInfos->first()->libelle_etat_info_id]) }}" target="_blank">
                                                <i class="fa fa-print"></i>
                                            </a>
                                        </td>
                                        @endcan
                                        <td>
                                            @can('action Etat besoins informatiques')
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenuButton{{ $besoinInfos->first()->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-sm" aria-labelledby="dropdownMenuButton{{ $besoinInfos->first()->id }}">
                                                    @can('modifier Etat besoins informatiques')
                                                    <a href="{{ route('utilisateur.besoinsinformatiques.edit', $besoinInfos->first()->libelle_etat_info_id) }}"
                                                       class="dropdown-item text-warning">
                                                        <i class="fas fa-pencil-alt"></i>
                                                    </a>
                                                    @endcan
                                                    @can('show Etat besoins informatiques')
                                                    <a class="dropdown-item text-success"
                                                       href="{{ route('utilisateur.besoinsinformatiques.show', $besoinInfos->first()->libelle_etat_info_id) }}">
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                    @endcan
                                                    @can('supprimer Etat besoins informatiques')
                                                    <form action="{{ route('utilisateur.besoinsinformatiques.destroy', $besoinInfos->first()->libelle_etat_info_id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce groupe de besoins ?')">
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

<!-- Modals pour afficher le motif de rejet -->
@foreach($groupedBesoinsInfos as $libelleInfo => $besoinInfos)
    @php
        $statut = $besoinInfos->first()->statut;
        $motif = $besoinInfos->first()->motif_rejet;
    @endphp
    @if(($statut === 'rejete' || $statut === 'rejeté') && $motif)
    <div class="modal fade" id="motifRejetModalCreateInfo{{ $besoinInfos->first()->libelle_etat_info_id }}" tabindex="-1" role="dialog" aria-labelledby="motifRejetModalCreateInfoLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="motifRejetModalCreateInfoLabel">
                        <i class="fas fa-exclamation-triangle"></i> Motif de Rejet
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <strong>État de besoin :</strong> {{ $libelleInfo }}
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

@if(session('print_ready') && session('libelle_etat_info_id'))
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            if (confirm("Voulez-vous imprimer cet état de besoins ?")) {
                window.location.href = "{{ route('utilisateur.besoinsinformatiques.imprimer', ['libelle_etat_info_id' => session('libelle_etat_info_id')]) }}";
            }
        });
    </script>
@endif

<script>
    let index = 1;

    document.addEventListener('click', function(e) {
        // Ajout de ligne
        if (e.target.classList.contains('btn-add')) {
            e.preventDefault();

            const container = document.getElementById('designations-info-container');
            const newRow = document.createElement('div');
            newRow.className = 'form-row align-items-end designation-info-row';
            newRow.innerHTML = `
                <div class="form-group col-md-4">
                    <input type="text" name="designations_info[${index}][designation_info]" class="form-control" placeholder="Entrer la désignation">
                </div>
                <div class="form-group col-md-3">
                    <input type="text" name="designations_info[${index}][quantite_info]" class="form-control" placeholder="Quantité">
                </div>
                <div class="form-group col-md-3">
                    <input type="text" name="designations_info[${index}][prix_unit_info]" class="form-control" placeholder="Prix unitaire">
                </div>
                <div class="form-group col-md-2">
                    <button type="button" class="btn btn-danger btn-block btn-remove">-</button>
                </div>
            `;
            container.appendChild(newRow);
            index++;
        }

        // Suppression de ligne
        if (e.target.classList.contains('btn-remove')) {
            e.preventDefault();
            e.target.closest('.designation-info-row').remove();
        }
    });
</script>

<!-- Modals pour afficher le motif de rejet -->
@foreach($groupedBesoinsInfos as $libelleInfo => $besoinInfos)
    @php
        $statut = $besoinInfos->first()->statut;
        $motif = $besoinInfos->first()->motif_rejet;
    @endphp
    @if(($statut === 'rejete' || $statut === 'rejeté') && $motif)
    <div class="modal fade" id="motifRejetModalCreateInfo{{ $besoinInfos->first()->libelle_etat_info_id }}" tabindex="-1" role="dialog" aria-labelledby="motifRejetModalCreateInfoLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="motifRejetModalCreateInfoLabel">
                        <i class="fas fa-exclamation-triangle"></i> Motif de Rejet
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <strong>État de besoin :</strong> {{ $libelleInfo }}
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
