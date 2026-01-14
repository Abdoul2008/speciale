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
                            <div class="card-title m-0">Créer un etat de besoins Armément</div>
                        </div>
                        <hr>

                        <form action="{{ route('utilisateur.besoinarmemas.store') }}" method="POST" >
                            @csrf
                            
                            <div class="form-group row justify-content-center">
                                 <label for="libelle_etatarme">Libelle Etat de besoins</label>
                                 <input type="text" name="libelle_etatarme" id="libelle_etatarme" value="{{ old('libelle_etatarme') }}" class="form-control" placeholder="Entrer le libelle etat de besoin">
                                 @error('libelle_etatarme')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                             </div>
                            <div class="row">
                                <div id="designationarmes-container">
                                        <div id="designationarmes-container">
                                            <div class="form-row align-items-end designationarme-row">
                                                <div class="form-group col-md-4">
                                                    <input type="text" name="designationarmes[0][designationarme]" class="form-control" placeholder="Désignation">
                                                </div>
                                                <div class="form-group col-md-3">
                                                    <input type="text" name="designationarmes[0][quantitearme]" class="form-control" placeholder="Quantité">
                                                </div>
                                                <div class="form-group col-md-3">
                                                    <input type="text" name="designationarmes[0][prix_unitarme]" class="form-control" placeholder="Prix unitaire">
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
                        @can('créer Etat besoins armes')
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Tableau des États de besoins armément</div>
                        </div>
                        @endcan

                        <div class="table-responsive">
                            <table id="permissionsTable" class="display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Libellé État</th>
                                        <th>Nombre de demandes</th>
                                        @can('valider Etat besoins armes')
                                        <th>État du Dossier</th>
                                        @endcan
                                        <th>Date de création</th>
                                        <th>Créé par</th>
                                        @can('Imprimer Etat besoins armes')
                                        <th>Impression</th>
                                        @endcan
                                        @can('action Etat besoins armes')
                                        <th>Actions</th>
                                        @endcan
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($groupedBesoinsarmemas as $libellearme => $besoinarmes)
                                    <tr>
                                        <td>{{ $libellearme }}</td>
                                        <td>{{ $besoinarmes->count() }}</td>
                                        @can('valider Etat besoins armes')
                                        <td>
                                            @if($besoinarmes->first()->etat === 'validé')
                                                <span class="badge bg-success">Validé</span>
                                            @else
                                                <form action="{{ route('utilisateur.besoinarmemas.valider', $besoinarmes->first()->libelle_etatarme_id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-warning btn-sm" onclick="return confirm('Valider ce groupe de besoins ?')">
                                                        {{ $besoinarmes->first()->etat }}
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                        @endcan
                                        <td>{{ $besoinarmes->first()->created_at->format('d/m/Y') }}</td>
                                        <td>{{ $besoinarmes->first()->users->name }} {{ $besoinarmes->first()->users->prename }}</td>
                                        @can('Imprimer Etat besoins armes')
                                        <td>
                                            <a class="btn btn-sm btn-outline-info"
                                               href="{{ route('utilisateur.besoinarmemas.print', ['libelle_etatarme_id' => $besoinarmes->first()->libelle_etatarme_id]) }}" target="_blank">
                                                <i class="fa fa-print"></i>
                                            </a>
                                        </td>
                                        @endcan
                                        <td>
                                            @can('action Etat besoins armes')
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenuButton{{ $besoinarmes->first()->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-sm" aria-labelledby="dropdownMenuButton{{ $besoinarmes->first()->id }}">
                                                    @can('modifier Etat besoins armes')
                                                    <a href="{{ route('utilisateur.besoinarmemas.edit', $besoinarmes->first()->libelle_etatarme_id) }}" 
                                                       class="dropdown-item text-warning">
                                                        <i class="fas fa-pencil-alt"></i>
                                                    </a>
                                                    @endcan
                                                    @can('show Etat besoins armes')
                                                    <a class="dropdown-item text-success"
                                                       href="{{ route('utilisateur.besoinarmemas.show', $besoinarmes->first()->libelle_etatarme_id) }}">
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                    @endcan
                                                    @can('supprimer Etat besoins armes')
                                                    <form action="{{ route('utilisateur.besoinarmemas.destroy', $besoinarmes->first()->libelle_etatarme_id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce groupe de besoins ?')">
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

@endsection

@if(session('print_ready') && session('libelle_etatarme_id'))
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            if (confirm("Voulez-vous imprimer cet état de besoins ?")) {
                // Rediriger vers la route d'impression
                window.location.href = "{{ route('utilisateur.besoinarmemas.imprimer', ['libelle_etatarme_id' => session('libelle_etatarme_id')]) }}";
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

            const container = document.getElementById('designationarmes-container');
            const newRow = document.createElement('div');
            newRow.className = 'form-row align-items-end designationarme-row';
            newRow.innerHTML = `
                <div class="form-group col-md-4">
                    <input type="text" name="designationarmes[${index}][designationarme]" class="form-control" placeholder="Entrer la désignation">
                </div>
                <div class="form-group col-md-3">
                    <input type="text" name="designationarmes[${index}][quantitearme]" class="form-control" placeholder="Quantité">
                </div>
                <div class="form-group col-md-3">
                    <input type="text" name="designationarmes[${index}][prix_unitarme]" class="form-control" placeholder="Prix unitaire">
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
            e.target.closest('.designationarme-row').remove();
        }
    });
</script>



       