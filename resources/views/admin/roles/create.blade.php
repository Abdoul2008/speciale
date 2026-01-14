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
            <div class="col-12"> <!-- Pleine largeur -->
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Vertical Form</div>
                            <a class="btn btn-primary btn-round" href="{{ route('admin.roles.index') }}">
                                <i class="fa fa-plus"></i> Liste des Roles
                            </a>
                        </div>
                        
                        <hr>
                        <form action="{{ route('admin.roles.store') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="name">Nom Role</label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" class="form-control"  placeholder="Entrer le nom du Role">

                                @error('name')
                                    <span class="text-sm text-red-600">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <div class="form-group py-2">
                                <label class="col-lg-3 col-form-label form-control-label"></label>
                                <div class="col-lg-9">
                                    <input type="submit" class="btn btn-primary" value="Save Changes">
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
