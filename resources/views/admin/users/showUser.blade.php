@extends('index')
@section('content')

<!-- Start wrapper-->
<div id="wrapper">

<!--End topbar header-->

<div class="clearfix"></div>
    
<div class="content-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Détails sur l'utilisateur : {{ $user->name }}</div>
                            <div>
                                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Retour
                                </a>
                                @can('modifier utilisateurs')
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-warning ml-2">
                                    <i class="fas fa-edit"></i> Modifier
                                </a>
                                @endcan
                            </div>
                        </div>
                        <hr>
                        <div class="col-md-12 d-flex justify-content-center mb-4">
                            <div class="avatar text-center">
                                <img class="rounded-circle shadow" 
                                    src="{{ asset('storage/photos/' . $user->photoUser) }}" 
                                    alt="Photo de profil" 
                                    width="120" height="120">
                            </div>
                        </div>
                        <div class="row row-equal">
                            <!-- Colonne de gauche -->
                            <div class="col-md-6">
                                <div class="info-box mb-3 h-100">
                                    <h5>Informations Personnelles</h5>
                                    <div class="border p-3 rounded h-100">
                                        <div class="mb-2">
                                            <strong>Utilisateur Créé le:</strong> 
                                            <span class="float-right">{{ $user->created_at->format('d/m/Y H:i') }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Nom complet:</strong> 
                                            <span class="float-right">{{ $user->name.' '.$user->prename }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Email:</strong> 
                                            <span class="float-right">{{ $user->email }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Téléphone:</strong> 
                                            <span class="float-right">{{ $user->phone ?? 'N/A' }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Service:</strong> 
                                            <span class="float-right">{{ $user->services->libelle ?? 'N/A' }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="info-box mb-3 h-100">
                                    <h5>Statut et Rôles</h5>
                                    <div class="border p-3 rounded h-100">
                                        <div class="mb-2">
                                            <strong>Statut:</strong> 
                                            <span class="float-right">
                                                @if($user->statut == 'A')
                                                    <span class="badge bg-success">Actif</span>
                                                @else
                                                    <span class="badge bg-danger">Inactif</span>
                                                @endif
                                            </span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Rôles:</strong> 
                                            <span class="float-right">
                                                @forelse($user->roles as $role)
                                                    <span class="badge bg-primary">{{ $role->name }}</span>
                                                @empty
                                                    Aucun rôle
                                                @endforelse
                                            </span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Fonction:</strong> 
                                            <span class="float-right">{{ $user->fonction ?? 'N/A' }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Sexe:</strong> 
                                            <span class="float-right">{{ $user->sexe ?? 'N/A' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Colonne de droite -->
                            <div class="col-md-6">
                                <div class="info-box mb-3 h-100">
                                    <h5>Informations Localité</h5>
                                    <div class="border p-3 rounded h-100">
                                        <div class="mb-2">
                                            <strong>Province:</strong> 
                                            <span class="float-right">{{ $user->adresse ?? 'N/A' }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Ville:</strong> 
                                            <span class="float-right">{{ $user->ville ?? 'N/A' }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Secteur:</strong> 
                                            <span class="float-right">{{ $user->secteur ?? 'N/A' }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Date de Naissance:</strong> 
                                            <span class="float-right">{{ $user->date }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="info-box mb-3 h-100">
                                    <h5>Informations Personne à prévenir</h5>
                                    <div class="border p-3 rounded h-100">
                                        <div class="mb-2">
                                            <strong>Nom & Prénom:</strong> 
                                            <span class="float-right">{{ $user->Npren ?? 'N/A' }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>1er Téléphone:</strong> 
                                            <span class="float-right">{{ $user->phone1 ?? 'N/A' }}</span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>2ème Téléphone:</strong> 
                                            <span class="float-right">{{ $user->phone2 ?? 'N/A' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Historique si disponible -->
                        @if($user->activities && $user->activities->count() > 0)
                        <div class="mt-4">
                            <h5>Historique des activités</h5>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Événement</th>
                                            <th>Détails</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($user->activities as $activity)
                                        <tr>
                                            <td>{{ $activity->created_at->format('d/m/Y H:i') }}</td>
                                            <td>{{ $activity->event }}</td>
                                            <td>{{ $activity->properties }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div><!--End wrapper-->

<style>
.info-box {
    display: flex;
    flex-direction: column;
    height: 100%;
}
.info-box .border {
    flex: 1;
    display: flex;
    flex-direction: column;
}
.info-box h5 {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 1rem;
    color: #333;
    border-bottom: 1px solid #eee;
    padding-bottom: 0.5rem;
}
.badge {
    margin-right: 3px;
    margin-bottom: 3px;
}
.row-equal > [class*='col-'] {
    display: flex;
    flex-direction: column;
}
</style>

@endsection