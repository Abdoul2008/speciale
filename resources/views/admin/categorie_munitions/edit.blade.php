@extends('index')
@section('content')

<div class="content-wrapper">
    <div class="container-fluid">
        @if($errors->any())
            <div id="error-message" class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Modifier la Catégorie de Munition</div>
                        </div>
                        <hr>

                        <form action="{{ route('admin.categorie_munitions.update', $categorieMunition) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="nom_cat_munition">Nom de la catégorie <span class="text-danger">*</span></label>
                                        <input type="text" name="nom_cat_munition" id="nom_cat_munition"
                                               value="{{ old('nom_cat_munition', $categorieMunition->nom_cat_munition) }}"
                                               class="form-control @error('nom_cat_munition') is-invalid @enderror"
                                               placeholder="Ex:Categorie Munition" required>
                                        @error('nom_cat_munition')
                                            <span class="text-sm text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="obs_cat_munition">Observation</label>
                                        <textarea name="obs_cat_munition" id="obs_cat_munition"
                                                  rows="4"
                                                  class="form-control @error('obs_cat_munition') is-invalid @enderror"
                                                  placeholder="Entrez une observation (optionnel)">{{ old('obs_cat_munition', $categorieMunition->obs_cat_munition) }}</textarea>
                                        @error('obs_cat_munition')
                                            <span class="text-sm text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Modifier
                                    </button>
                                    <a href="{{ route('admin.categorie_munitions.index') }}" class="btn btn-secondary">Annuler</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    setTimeout(() => {
        const errorMsg = document.getElementById('error-message');
        if (errorMsg) errorMsg.style.display = 'none';
    }, 5000);
</script>
@endsection
