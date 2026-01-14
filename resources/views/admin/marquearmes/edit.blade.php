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
                            <div class="card-title m-0">Modifier la marque</div>
                            <a class="btn btn-primary btn-round" href="{{ route('admin.marquearmes.index') }}">
                                <i class="fa fa-list"></i> Liste des marques
                            </a>
                        </div>
                        <hr>

                        <form action="{{ route('admin.marquearmes.update', $marquearme->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="nomMarquearme">Libelle marque </label>
                                        <input type="text" name="nomMarquearme" id="nomMarquearme" value="{{ old('nomMarquearme', $marquearme->nomMarquearme) }}" class="form-control" placeholder="Entrer le libelle de la marque">
                                        @error('nomMarquearme')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                        
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="obsMarquearme">Observation marque</label>
                                        <input type="text" name="obsMarquearme" id="obsMarquearme" value="{{ old('obsMarquearme', $marquearme->obsMarquearme) }}" class="form-control" placeholder="Entrer l'observation  de la marque">
                                        @error('obsMarquearme')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group py-2">
                                <div class="text-right">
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
