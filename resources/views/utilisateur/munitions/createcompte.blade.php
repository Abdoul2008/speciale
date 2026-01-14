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
                            <div class="card-title m-0">Ajouter unité de mesure</div>
                        </div>
                        <hr>

                        <form action="{{ route('utilisateur.munitioncomptes.store') }}" method="POST">
                            @csrf
                            <!-- Champ caché pour l'id de la munition -->
                                <input type="hidden" name="munition_id" class="form-control" value="{{ $munition->id }}">

                             <div id="unitesContainer">
                                <div class="row mb-2 unite-row">
                                    <div class="col-md-5">
                                        <input type="text" name="cat_nom[]" class="form-control" placeholder="Ex : Nom unité de mesure">
                                    </div>
                                    <div class="col-md-5">
                                        <input type="number" name="nombre[]" class="form-control" placeholder="Quantité par">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-danger btn-sm" onclick="retirerUnite(this)">➖</button>
                                    </div>
                                </div>
                            </div>

                            <button type="button" class="btn btn-primary btn-sm my-2" onclick="ajouterUnite()">➕ Ajouter une unité</button>


                            <div class="text-right py-2">
                                <button type="submit" class="btn btn-primary">Enregistrer</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection

<script>
    function ajouterUnite() {
        const container = document.getElementById('unitesContainer');
        const row = document.createElement('div');
        row.classList.add('row', 'mb-2', 'unite-row');
        row.innerHTML = `
            <div class="col-md-5">
                <input type="text" name="cat_nom[]" class="form-control" placeholder="Ex : Nom unité de mesure">
            </div>
            <div class="col-md-5">
                <input type="number" name="nombre[]" class="form-control" placeholder="Quantité par">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger btn-sm" onclick="retirerUnite(this)">➖</button>
            </div>
        `;
        container.appendChild(row);
    }

    function retirerUnite(button) {
        const row = button.closest('.unite-row');
        if (row) row.remove();
    }
</script>