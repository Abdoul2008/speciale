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
                                    <div class="card-title m-0">Formulaire Roles</div>
                                    <a class="btn btn-primary btn-round" href="{{ route('admin.roles.index') }}">
                                        <i class="fa fa-plus"></i> Liste des roles
                                    </a>
                                </div>
                                
                                <hr>
                    <form action="{{ route('admin.roles.update', $role->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                    
                        <div class="form-group">
                            <label for="name">Nom du role</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $role->name) }}" class="form-control" placeholder="Modifier le nom du role">
                    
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
                        <div class="card-title m-0">Permissions</div>
                    </div>

                    <div class="form-group py-2 text-end">
                        @if ($role->permissions)
                            @foreach ($role->permissions as $role_permission)
                                <form method="POST" action="{{route('admin.roles.permissions.revoke', [$role->id, $role_permission->id])}}" class="d-inline-block" onsubmit="return confirm('Voulez-vous vraiment retirer ?');">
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
                                        {{$role_permission->name}}
                                    </button>
                                </form>
                            @endforeach
                        @endif
                    </div>

                    <div class="max-w-xl mt-6">
                        <form action="{{ route('admin.roles.permissions', $role->id) }}" method="POST">
                            @csrf
                    
                            <div class="mb-4">
                                <div class="flex flex-wrap gap-3">
                                    @foreach ($permissions as $permission)
                                        <div class="flex items-center space-x-2">
                                            <input 
                                                type="checkbox" 
                                                name="permissions[]" 
                                                value="{{ $permission->name }}" 
                                                id="permission_{{ $permission->id }}"
                                                class="h-4 w-4 text-indigo-600 border-gray-300 rounded dark:bg-gray-700 dark:border-gray-600"
                                                {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}
                                            >
                                            <label for="permission_{{ $permission->id }}" class="text-sm text-gray-700 dark:text-gray-300">
                                                {{ $permission->name }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                    
                                @error('permissions')
                                    <span class="text-sm text-red-600">{{ $message }}</span>
                                @enderror
                            </div>
                    
                            <div class="flex justify-end">
                                <button type="submit" class="btn" style="
                                    background-color: rgb(213, 235, 19);
                                    color: rgb(0, 0, 0);
                                    font-size: 0.65rem;
                                    padding: 2px 6px;
                                    border-radius: 1rem;
                                    line-height: 3;
                                    margin: 2px;
                                    border: none;">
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
