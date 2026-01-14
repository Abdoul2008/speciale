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
                                    <div class="card-title m-0">Formulaire Permission</div>
                                    <a class="btn btn-primary btn-round" href="{{ route('admin.permissions.index') }}">
                                        <i class="fa fa-plus"></i> Liste des Permissions
                                    </a>
                                </div>
                                
                                <hr>
                    <form action="{{ route('admin.permissions.update', $permission->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                    
                        <div class="form-group">
                            <label for="name">Nom de la permission</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $permission->name) }}" class="form-control" placeholder="Modifier le nom de la permission">
                    
                            @error('name')
                                <span class="text-sm text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    
                        <div class="form-group py-2 text-end">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Mettre à jour
                            </button>
                        </div>
                    </form>
            </div>
        </div>
    </div>
 </div>



            <div class="mt-6 p-2 bg-slate-100 bg-gray-100 dark:bg-gray-100 rounded-md shadow">
                
                <div class="row mt-3">
                    <div class="col-12"> <!-- Pleine largeur -->
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="card-title m-0">Roles</div>
                                </div>
                                <div class="form-group py-2 text-end">
                                    @if ($permission->roles)
                                        @foreach ($permission->roles as $permission_role)
                                            <form method="POST" action="{{ route('admin.permissions.roles.remove', [$permission->id, $permission_role->id]) }}" class="d-inline-block" onsubmit="return confirm('Voulez-vous vraiment retirer ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn" style="
                                                    background-color: purple;
                                                    color: white;
                                                    font-size: 0.65rem;
                                                    padding: 2px 6px;
                                                    border-radius: 1rem;
                                                    line-height: 1;
                                                    margin: 2px;
                                                    border: none;
                                                ">
                                                    {{ $permission_role->name }}
                                                </button>
                                            </form>
                                        @endforeach
                                    @endif
                                </div>
                                
                                
                <div class="max-w-xl mt-6" >
                    <form action="{{ route('admin.permissions.roles', $permission->id) }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <div class="flex flex-wrap gap-3">
                            @foreach ($roles as $role)
                            @if (!$permission->hasRole($role->name))
                                <div class="flex items-center space-x-2">
                                    <input 
                                        type="checkbox" 
                                        name="roles[]" 
                                        value="{{ $role->name }}" 
                                        id="role_{{ $role->id }}"
                                        class="h-4 w-4 text-indigo-600 border-gray-300 rounded dark:bg-gray-700 dark:border-gray-600"
                                    >
                                    <label for="role_{{ $role->id }}" class="text-sm text-gray-700 dark:text-gray-300">
                                        {{ $role->name }}
                                    </label>
                                </div>
                            @endif
                        @endforeach
                        
                        </div>
                        @error('roles')
                            <span class="text-sm text-red-600">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    

                    <div class="flex justify-end">
                        <button type="submit"
                        class="btn" style="
                                                    background-color: rgb(213, 235, 19);
                                                    color: rgb(0, 0, 0);
                                                    font-size: 0.65rem;
                                                    padding: 2px 6px;
                                                    border-radius: 1rem;
                                                    line-height: 3;
                                                    margin: 2px;
                                                    border: none;
                                                ">
                            <i class="fas fa-check-circle mr-2"></i> Assigner
                        </button>
                    </div>
                    
                </form>
                </div>
            </div>
        </div>
    </div>
        </div>
    </div>
        </div>
    </div>
        
@endsection
