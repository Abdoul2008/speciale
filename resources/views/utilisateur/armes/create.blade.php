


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
                            <div class="card-title m-0">Créer une arme</div>
                        </div>
                        <hr>

                        <form action="{{ route('utilisateur.armes.store') }}" method="POST"  enctype="multipart/form-data">
                            @csrf


                            <div class="form-group">
                                <label for="service">Service</label>
                                <input type="text" class="form-control" value="{{ $services->libelle }}" disabled>

                                <!-- Champ réel caché -->
                                <input type="hidden" name="service_id" value="{{ $services->id }}">

                                @error('service_id')
                                    <span class="text-sm text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                                <div class="form-group">
                                    <label for="photo">Photo de l'arme</label>
                                    <input type="file" name="photo" id="photo" class="form-control-file">
                                    @error('photo')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                </div>
                            <div class="row">
                                <!-- Colonne de gauche -->
                                

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="numero_serie">N° Serie</label>
                                        <input type="text" name="numero_serie" id="numero_serie" value="{{ old('numero_serie') }}" class="form-control" placeholder="Entrer le numéro de serie">
                                        @error('numero_serie')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="categorie">Categorie</label>
                                        <select name="categorie_id" id="categorie" class="form-control selectpicker" data-live-search="true" >
                                            <option value="">-- Choisir --</option>
                                            @forelse ($categories as $cat)
                                                <option value="{{$cat->id}}">{{$cat->nomCategorie}}</option>
                                            @empty
                                                <option value="">Aucune ligne</option>
                                            @endforelse
                                        </select>
                                        @error('categorie_id')
                                            <span class="text-sm text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="marque">Marque</label>
                                        <select name="marquearme_id" id="marque" class="form-control selectpicker" data-live-search="true">
                                            <option value="">-- Choisir --</option>
                                            @forelse ($marquearmes as $marqarme)
                                                <option value="{{$marqarme->id}}">{{$marqarme->nomMarquearme}}</option>
                                            @empty
                                                <option value="">Aucune ligne</option>
                                            @endforelse
                                        </select>
                                        @error('marquearme_id')
                                            <span class="text-sm text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="typearme">Typearme arme</label>
                                        <select name="typearme_id" id="typearme" class="form-control selectpicker" data-live-search="true">
                                            <option value="">-- Choisir --</option>
                                            @forelse ($typearmes as $typarme)
                                                <option value="{{$typarme->id}}">{{$typarme->nomTypearme}}</option>
                                            @empty
                                                <option value="">Aucune ligne</option>
                                            @endforelse
                                        </select>
                                        @error('typearme_id')
                                            <span class="text-sm text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                     <div class="form-group">
                                        <label for="calibre">Calibre</label>
                                        <select name="calibre_id" id="calibre_id" class="form-control selectpicker" data-live-search="true" >
                                            <option value="">-- Choisir --</option>
                                            @forelse ($calibrearmes as $calarme)
                                                <option value="{{$calarme->id}}">{{$calarme->nomCalibrearme}}</option>
                                            @empty
                                                <option value="">Aucune ligne</option>
                                            @endforelse
                                        </select>
                                        @error('calibre_id')
                                            <span class="text-sm text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Colonne de droite -->
                                <div class="col-md-6">                            
                                    <div class="form-group">
                                        <label for="etat">État</label>
                                        <select name="etat" id="etat" class="form-control">
                                            <option value="">-- Choisir --</option>
                                            <option value="BON" {{ old('etat') == 'BON' ? 'selected' : '' }}>Bon etat</option>
                                            <option value="MOYEN" {{ old('etat') == 'MOYEN' ? 'selected' : '' }}>Moyen</option>
                                            <option value="MAUVAI" {{ old('etat') == 'MAUVAI' ? 'selected' : '' }}>Mauvaise Etat</option>
                                        </select>
                                        @error('etat')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="couleur">Couleur</label>
                                        <input type="text" name="couleur" id="couleur" value="{{ old('couleur') }}" class="form-control" placeholder="Entrer la couleur">
                                        @error('couleur')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="provenance">Provenance</label>
                                        <input type="text" name="provenance" id="provenance" value="{{ old('provenance') }}" class="form-control" placeholder="Entrer la provenance">
                                        @error('provenance')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="date_creation">Date création</label>
                                        <input type="date" name="date_creation" id="date_creation" 
                                               value="{{ old('date_creation', date('Y-m-d')) }}" class="form-control">
                                        @error('date_creation')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="observation">Observation</label>
                                        <input type="text" name="observation" id="observation" value="{{ old('observation') }}" class="form-control" placeholder="Entrer une observation">
                                        @error('observation')<span class="text-sm text-danger">{{ $message }}</span>@enderror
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
        <div class="card-body">
                        <div class="table-responsive">
                            <table id="permissionsTable" class=" display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">Photo</th> <!-- Nouvelle colonne pour la photo -->
                                        <th scope="col">N°SERIE</th>
                                        <th scope="col">CATEGORIE</th>
                                        <th scope="col">MARQUE</th>
                                        <th scope="col">TYPE</th>
                                        <th scope="col">CALIBRE</th>
                                        <th scope="col">État</th>
                                        <th scope="col">Date de CREATION</th>
                                        @can('action Armes')
                                        <th scope="col">Actions</th>
                                        @endcan
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($armes as $arme)
                                    <tr>
                                        <td>
                                            @if ($arme->photo)
                                                <img src="{{ asset('storage/' . $arme->photo) }}" alt="Photo" width="50" height="50" class="img-thumbnail">
                                            @else
                                                N/A
                                            @endif
                                        </td> 
                                        <td>{{ $arme->numero_serie }}</td>
                                        <td>{{ $arme->categories->nomCategorie ?? 'N/A' }}</td>
                                        <td>{{ $arme->marquearmes->nomMarquearme ?? 'N/A' }}</td>
                                        <td>{{ $arme->typearmes->nomTypearme ?? 'N/A' }}</td>
                                        <td>{{ $arme->calibres->nomCalibrearme ?? 'N/A' }}</td>
                                        <td>{{ $arme->etat }}</td>
                                        <td>{{ \Carbon\Carbon::parse($arme->date_creation)->format('d/m/Y') }}</td> 
                                        <!-- Colonne photo -->                                   
                                        <td>
                                            @can('action Armes')
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenuButton{{ $arme->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-sm" aria-labelledby="dropdownMenuButton{{ $arme->id }}">
                                                    @can('modifier Armes')
                                                    <a class="dropdown-item text-warning" href="{{ route('utilisateur.armes.edit', $arme->id) }}">
                                                        <i class="fas fa-edit"></i>
                                                    </a>  
                                                    @endcan
                                                    @can('show Armes')
                                                    <a  class="dropdown-item text-success"
                                                        href="{{route('utilisateur.armes.show', $arme->id)}}"> <i
                                                            class="fa fa-eye"></i></a>
                                                    @endcan
                                                    @can('supprimer Armes')
                                                    <form action="{{ route('utilisateur.armes.destroy', $arme->id) }}" method="POST" onsubmit="return confirmDelete(event);" class="d-inline">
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

@endsection

