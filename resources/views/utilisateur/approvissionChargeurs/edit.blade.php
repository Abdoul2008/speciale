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

        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Modifier approvisionnement chargeur</div>
                        </div>
                        <hr>

                        <form action="{{ route('utilisateur.chargeurs.approvisionner.update', $approve_chargeur->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label for="chargeur_id">Choisir une chargeur</label>
                                <select name="chargeur_id" class="form-control selectpicker" data-live-search="true" required>
                                    @foreach($chargeurs as $chargeur)
                                        <option value="{{ $chargeur->id }}" {{ $chargeur->id == $approve_chargeur->chargeur_id ? 'selected' : '' }}>
                                            {{ $chargeur->materiau }} | Cap: {{ $chargeur->capacite }} | Stock: {{ $chargeur->quant_chargeur }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="quant_approv">Quantité à ajouter</label>
                                <input type="number" name="quant_approv" class="form-control" value="{{ old('quant_approv', $approve_chargeur->quant_approv) }}" required>
                            </div>

                            <div class="form-group">
                                <label for="date_approv">Date Approvisionnement</label>
                                <input type="date" name="date_approv" class="form-control" value="{{ old('date_approv', $approve_chargeur->date_approv) }}" required>
                            </div>

                            <div class="form-group">
                                <label for="obs_approv">Observation</label>
                                <textarea name="obs_approv" class="form-control">{{ old('obs_approv', $approve_chargeur->obs_approv) }}</textarea>
                            </div>

                            <div class="text-right">
                                <button type="submit" class="btn btn-primary">🔄 Mettre à jour</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection
