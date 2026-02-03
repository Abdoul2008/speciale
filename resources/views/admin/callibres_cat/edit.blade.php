@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h2>
                <a href="{{ route('admin.callibres_cat.index', $categorieMunition) }}" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                </a>
                Modifier: {{ $callibreCat->calibre_cat }}
            </h2>

            @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle"></i> <strong>Erreur(s):</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <div class="card">
                <form method="POST" action="{{ route('admin.callibres_cat.update', [$categorieMunition, $callibreCat]) }}">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="calibre_cat" class="form-label">Calibre <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('calibre_cat') is-invalid @enderror"
                                   id="calibre_cat" name="calibre_cat" placeholder="Ex: 5.56 NATO"
                                   value="{{ old('calibre_cat', $callibreCat->calibre_cat) }}" required>
                            @error('calibre_cat')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="obs_cat" class="form-label">Observation</label>
                            <textarea class="form-control @error('obs_cat') is-invalid @enderror"
                                      id="obs_cat" name="obs_cat" placeholder="Observations..." rows="4">{{ old('obs_cat', $callibreCat->obs_cat) }}</textarea>
                            @error('obs_cat')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Enregistrer les modifications
                        </button>
                        <a href="{{ route('admin.callibres_cat.index', $categorieMunition) }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
