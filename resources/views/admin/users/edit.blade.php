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
                            <div class="card-title m-0">Modifier l'utilisateur</div>
                            <a class="btn btn-primary btn-round" href="{{ route('admin.users.index') }}">
                                <i class="fa fa-list"></i> Liste des Utilisateurs
                            </a>
                        </div>
                        <hr>

                        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <!-- Colonne gauche -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">Nom</label>
                                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="form-control" placeholder="Entrer le nom">
                                        @error('name')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="prename">Prénom</label>
                                        <input type="text" name="prename" id="prename" value="{{ old('prename', $user->prename) }}" class="form-control" placeholder="Entrer le prénom">
                                        @error('prename')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="service">Service</label>
                                        <select name="service" id="service" class="form-control selectpicker" data-live-search="true">
                                            <option value="">-- Choisir --</option>
                                            @forelse ($services as $serv)
                                                <option value="{{ $serv->id }}" {{ (old('service', $user->service_id) == $serv->id) ? 'selected' : '' }}>
                                                    {{ $serv->libelle }}
                                                </option>
                                            @empty
                                                <option value="">Aucune ligne</option>
                                            @endforelse
                                        </select>
                                        @error('service')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="phone">Téléphone</label>
                                        <input type="tel" name="phone" id="phone" value="{{ old('phone', $user->phone) }}" class="form-control" placeholder="Ex: +226 70 00 00 00">
                                        @error('phone')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="sexe">Sexe</label>
                                        <select name="sexe" id="sexe" class="form-control">
                                            <option value="">-- Choisir --</option>
                                            <option value="M" {{ old('sexe', $user->sexe) == 'M' ? 'selected' : '' }}>Masculin</option>
                                            <option value="F" {{ old('sexe', $user->sexe) == 'F' ? 'selected' : '' }}>Féminin</option>
                                        </select>
                                        @error('sexe')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>

                                <!-- Colonne droite -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="date">Date de naissance</label>
                                        <input type="date" name="date" id="date" value="{{ old('date', $user->date) }}" class="form-control">
                                        @error('date')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="statut">Statut</label>
                                        <select name="statut" id="statut" class="form-control">
                                            <option value="">-- Choisir --</option>
                                            <option value="A" {{ old('statut', $user->statut) == 'A' ? 'selected' : '' }}>Actif</option>
                                            <option value="I" {{ old('statut', $user->statut) == 'I' ? 'selected' : '' }}>Inactif</option>
                                        </select>
                                        @error('statut')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="email">Adresse email</label>
                                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="form-control" placeholder="Entrer l'adresse email">
                                        @error('email')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="password">Nouveau mot de passe (laissez vide si inchangé)</label>
                                        <input type="password" name="password" id="password" class="form-control" placeholder="Entrer le nouveau mot de passe">
                                        @error('password')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="password_confirmation">Confirmer le mot de passe</label>
                                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Confirmer le mot de passe">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group py-2">
                                <div class="text-right">
                                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                                </div>
                            </div>
                            
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
