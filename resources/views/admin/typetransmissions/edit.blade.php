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
                            <div class="card-title m-0">Modifier le type de transmission</div>
                            <a class="btn btn-primary btn-round" href="{{ route('admin.typetransmissions.index') }}">
                                <i class="fa fa-list"></i> Liste des types
                            </a>
                        </div>
                        <hr>

                        <form action="{{ route('admin.typetransmissions.update', $typetransmission->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="nomtype">Libellé type <span class="text-danger">*</span></label>
                                        <input type="text" name="nomtype" id="nomtype" value="{{ old('nomtype', $typetransmission->nomtype) }}" class="form-control" placeholder="Entrer le libellé du type" required>
                                        @error('nomtype')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="observation">Observation</label>
                                        <input type="text" name="observation" id="observation" value="{{ old('observation', $typetransmission->observation) }}" class="form-control" placeholder="Entrer une observation">
                                        @error('observation')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group py-2">
                                <div class="text-right">
                                    <a href="{{ route('admin.typetransmissions.index') }}" class="btn btn-secondary">Annuler</a>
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
