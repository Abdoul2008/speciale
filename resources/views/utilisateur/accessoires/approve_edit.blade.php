@extends('index')
@section('content')

<div class="content-wrapper">
    <div class="container-fluid">
        @if(session('success'))
            <div id="success-message" style="background-color: green; color: white; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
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
                            <div class="card-title m-0">Modifier l'Approvisionnement</div>
                        </div>
                        <hr>

                        <form action="{{ route('utilisateur.accessoires.approvisionner.update', $approvisionAccessoire->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="accessoire_id">Accessoire <span class="text-danger">*</span></label>
                                        <select name="accessoire_id" id="accessoire_id"
                                                class="form-control selectpicker @error('accessoire_id') is-invalid @enderror"
                                                data-live-search="true" required>
                                            @foreach($accessoires as $accessoire)
                                                <option value="{{ $accessoire->id }}"
                                                    {{ old('accessoire_id', $approvisionAccessoire->accessoire_id) == $accessoire->id ? 'selected' : '' }}>
                                                    {{ $accessoire->nom_access }} (Qté actuelle: {{ $accessoire->quantite_access }})
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('accessoire_id')
                                            <span class="text-sm text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="date_approve">Date d'approvisionnement <span class="text-danger">*</span></label>
                                        <input type="date" name="date_approve" id="date_approve"
                                               value="{{ old('date_approve', $approvisionAccessoire->date_approve) }}"
                                               class="form-control @error('date_approve') is-invalid @enderror" required>
                                        @error('date_approve')
                                            <span class="text-sm text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="quant_approve">Quantité <span class="text-danger">*</span></label>
                                        <input type="number" name="quant_approve" id="quant_approve"
                                               value="{{ old('quant_approve', $approvisionAccessoire->quant_approve) }}"
                                               class="form-control @error('quant_approve') is-invalid @enderror"
                                               min="1" required>
                                        @error('quant_approve')
                                            <span class="text-sm text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="obs_approve">Observation</label>
                                        <textarea name="obs_approve" id="obs_approve"
                                                  class="form-control @error('obs_approve') is-invalid @enderror"
                                                  rows="3" placeholder="Entrer une observation...">{{ old('obs_approve', $approvisionAccessoire->obs_approve) }}</textarea>
                                        @error('obs_approve')
                                            <span class="text-sm text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group py-2">
                                <div class="text-right">
                                    <a href="{{ route('utilisateur.accessoires.approve') }}" class="btn btn-secondary">Annuler</a>
                                    <button type="submit" class="btn btn-warning">Mettre à jour</button>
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
