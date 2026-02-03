@extends('index')
@section('content')

<!-- Start wrapper-->
<div id="wrapper">

<!--End topbar header-->

<div class="clearfix"></div>

<div class="content-wrapper">
    <div class="container-fluid">

<div class="container mt-4">
    <h4 class="mb-4">Réintégration - Affectation N° {{ $affectarme->ordre }}</h4>

    <form action="{{ route('utilisateur.affectarmemas.reintegrer', $affectarme->id) }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-6">
        <!-- Armes -->
        <div class="card mb-3">
            <div class="card-header">Armes affectées</div>
            <div class="card-body">
                @if($affectarme->affectarm->isNotEmpty())
                    @foreach($affectarme->affectarm as $item)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="armes[]" value="{{ $item->arme_id }}" id="arme_{{ $item->arme_id }}">
                            <label class="form-check-label" for="arme_{{ $item->arme_id }}">
                                {{ $item->arme->numero_serie }}
                            </label>
                        </div>
                    @endforeach

                    {{-- Observation affichée une seule fois --}}
                    <div class="form-group mt-3">
                        <label for="observation">Observation</label>
                        <input type="text" name="observation" id="observation"
                            value="{{ old('observation') }}" class="form-control"
                            placeholder="Observation Réintégration">
                        @error('observation')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                @else
                    <p>Aucune arme affectée.</p>
                @endif
            </div>
        </div>
        </div>

        <div class="col-md-6">
        <!-- Chargeurs -->
        <div class="card mb-3">
            <div class="card-header">Chargeurs affectés</div>
            <div class="card-body">
                @forelse($affectarme->affectchargeur as $item)
                <div class="row">
                    <div class="col-md-6">
                    <div class="form-group">
                        <label>
                            {{ $item->chargeur->calibre->nomCalibrearme ?? 'Chargeur inconnu' }} (max: {{ $item->quant_affectchargeur }})
                        </label>
                        <input type="number" name="chargeurs[{{ $item->chargeur_id }}]" class="form-control" max="{{ $item->quant_affectchargeur }}" min="0">
                    </div>
                    </div>
                    <div class="col-md-6">
                    <div class="form-group">
                        <label for="observation">Observation</label>
                        <input type="text" name="observation" id="observation"
                            value="{{ old('observation') }}" class="form-control"
                            placeholder="Observation Reintegration">
                        @error('observation')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    </div>
                </div>
                @empty
                    <p>Aucun chargeur affecté.</p>
                @endforelse
            </div>
        </div>
        </div>
        </div>

        <div class="row">
            <div class="col-md-6">
        <!-- Munitions -->
        <div class="card mb-3">
            <div class="card-header">Munitions affectées</div>
            <div class="card-body">
                @if($affectarme->affectmunition->isNotEmpty())
                    @php
                        $munition = $affectarme->affectmunition->first();
                    @endphp

                    @if($munition)
                    <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            {{-- Vérifie que la relation "munition" existe --}}
                            @if(isset($munition->munition) && $munition->munition)
                                <label>Catégorie: {{ $munition->munition->categorie->nom_cat_munition ?? 'N/A' }}</label>
                            @else
                                <label class="text-danger">Erreur : relation 'munition' manquante sur affectmunition #{{ $munition->id ?? '?' }}</label>
                            @endif

                            <input type="hidden" name="munition_id" value="{{ $munition->munition_id }}">
                            <input type="hidden" name="munition_compte_id" value="{{ $munition->munition_compte_id }}">

                            <input type="number"
                                name="quant_affectmunition"
                                class="form-control"
                                max="{{ $munition->quant_reelmunition }}"
                                min="0"
                                placeholder="Quantité à réintégrer">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="observation">Observation</label>
                            <input type="text" name="observation" id="observation"
                                value="{{ old('observation') }}" class="form-control"
                                placeholder="Observation Reintegration">
                            @error('observation')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    </div>

                    @else
                        <p class="text-danger">Erreur : Aucune ligne trouvée dans affectmunition->first()</p>
                    @endif
                @else
                    <p>Aucune munition affectée.</p>
                @endif
            </div>
        </div>
        </div>
            <div class="col-md-6">
        <!-- Matériels spécifiques -->
        <div class="card mb-4">
            <div class="card-header">Matériels Optiques</div>
            <div class="card-body">
                @if($affectarme->affectspecifique->isNotEmpty())
                    @foreach($affectarme->affectspecifique as $item)
                        <div class="form-check">
                            <input class="form-check-input"
                                type="checkbox"
                                name="materielspecifiques[]"
                                value="{{ $item->materielspecifique_id }}"
                                id="mat_{{ $item->materielspecifique_id }}">
                            <label class="form-check-label" for="mat_{{ $item->materielspecifique_id }}">
                                {{ $item->materielspecifique->num_serie . ' (' . $item->materielspecifique->nomMat . ')' ?? 'Inconnu' }}
                            </label>
                        </div>
                    @endforeach

                    {{-- Observation une seule fois --}}
                    <div class="form-group mt-3">
                        <label for="observation">Observation</label>
                        <input type="text"
                            name="observation"
                            id="observation"
                            value="{{ old('observation') }}"
                            class="form-control"
                            placeholder="Observation Réintégration">
                        @error('observation')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                @else
                    <p>Aucun Optiques affecté.</p>
                @endif
            </div>
        </div>

        <div class="col-md-6">
        <!-- Accessoires -->
        <div class="card mb-3">
            <div class="card-header">Accessoires affectés</div>
            <div class="card-body">
                @if($affectarme->affectaccessoire->isNotEmpty())
                    @foreach($affectarme->affectaccessoire as $item)
                        <div class="form-group">
                            <label>
                                {{ $item->accessoire->nom_access ?? 'Accessoire inconnu' }} (max: {{ $item->quant_affectaccessoire }})
                            </label>
                            <input type="number"
                                name="accessoires[{{ $item->accessoire_id }}]"
                                class="form-control"
                                max="{{ $item->quant_affectaccessoire }}"
                                min="0"
                                placeholder="Quantité à réintégrer">
                        </div>
                    @endforeach
                @else
                    <p>Aucun accessoire affecté.</p>
                @endif
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Réintégrer</button>
    </form>
</div>
</div>
</div>
</div>
</div>
</div>

@endsection
