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
                            <div class="card-title m-0">Modifier approvisionnement munition</div>
                        </div>
                        <hr>

                        <form action="{{ route('utilisateur.munitions.approvisionner.update', $approve_munition->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label for="munition_id">Choisir une munition</label>
                                <select name="munition_id" class="form-control selectpicker" data-live-search="true" required>
                                    @foreach($munitions as $munition)
                                        <option value="{{ $munition->id }}" {{ $munition->id == $approve_munition->munition_id ? 'selected' : '' }}>
                                            {{ $munition->cat_munition }} | Lot: {{ $munition->lot_fabrication }} | Stock: {{ $munition->quant_munition }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="quant_approve">Quantité à ajouter</label>
                                <input type="number" name="quant_approve" class="form-control" value="{{ old('quant_approve', $approve_munition->quant_approve) }}" required>
                            </div>

                            <div class="form-group">
                                <label for="date_approve">Date Approvisionnement</label>
                                <input type="date" name="date_approve" class="form-control" value="{{ old('date_approve', $approve_munition->date_approve) }}" required>
                            </div>

                            <div class="form-group">
                                <label for="obs_approve">Observation</label>
                                <textarea name="obs_approve" class="form-control">{{ old('obs_approve', $approve_munition->obs_approve) }}</textarea>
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
