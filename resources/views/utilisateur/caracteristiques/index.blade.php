@extends('index')
@section('content')

<div id="wrapper">
    <div class="clearfix"></div>

    <div class="content-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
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
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="card-title m-0">Liste des Caractéristiques des Matériels</div>
                                @can('créer Caractéristiques Matériel Informatique')
                                <a href="{{ route('utilisateur.caracteristiques.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Ajouter Caractéristiques
                                </a>
                                @endcan
                            </div>

                            <div class="table-responsive">
                                <table id="caracteristiquesTable" class="display table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Matériel</th>
                                            <th>Processeur</th>
                                            <th>RAM</th>
                                            <th>Disque</th>
                                            <th>Taille Écran</th>
                                            <th>Système</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($caracteristiques as $carac)
                                            <tr>
                                                <td>
                                                    <strong>{{ $carac->informatique->type ?? 'N/A' }}</strong>
                                                    <br><small class="text-muted">{{ $carac->informatique->marque ?? '' }}</small>
                                                </td>
                                                <td>{{ $carac->processeur ?? '-' }}</td>
                                                <td><span class="badge badge-info">{{ $carac->ram ?? '-' }}</span></td>
                                                <td>{{ $carac->disque ?? '-' }}</td>
                                                <td>{{ $carac->taille_ecran ?? '-' }}</td>
                                                <td><span class="badge badge-success">{{ $carac->systeme ?? '-' }}</span></td>
                                                <td>
                                                    <div class="dropdown">
                                                        <button class="btn btn-sm btn-primary dropdown-toggle"
                                                                type="button"
                                                                id="dropdownMenu{{ $carac->id }}"
                                                                data-toggle="dropdown"
                                                                aria-haspopup="true"
                                                                aria-expanded="false">
                                                            Actions
                                                        </button>
                                                        <div class="dropdown-menu" aria-labelledby="dropdownMenu{{ $carac->id }}">
                                                            @can('show Caractéristiques Matériel Informatique')
                                                            <a class="dropdown-item text-success"
                                                               href="{{ route('utilisateur.caracteristiques.show', $carac->id) }}">
                                                                <i class="fa fa-eye"></i> Voir
                                                            </a>
                                                            @endcan
                                                            @can('modifier Caractéristiques Matériel Informatique')
                                                            <a class="dropdown-item text-warning"
                                                               href="{{ route('utilisateur.caracteristiques.edit', $carac->id) }}">
                                                                <i class="fas fa-edit"></i> Modifier
                                                            </a>
                                                            @endcan
                                                            @can('supprimer Caractéristiques Matériel Informatique')
                                                            <form action="{{ route('utilisateur.caracteristiques.destroy', $carac->id) }}"
                                                                  method="POST"
                                                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette caractéristique ?');"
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
                                                <td colspan="7" class="text-center">
                                                    <div class="alert alert-info">Aucune caractéristique enregistrée.</div>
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
</div>

<script>
    $(document).ready(function() {
        $('#caracteristiquesTable').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/French.json"
            }
        });

        setTimeout(function() {
            $('#success-message, #error-message, #custom-error-message').fadeOut('slow');
        }, 5000);
    });
</script>

@endsection
