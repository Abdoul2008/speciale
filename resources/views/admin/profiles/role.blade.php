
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
                                    <a class="btn btn-primary btn-round" href="{{ route('admin.users.index') }}">
                                        <i class="fa fa-plus"></i> Liste des users
                                    </a>
                                </div>
                                
                                <hr>
                    {{-- <form action="{{ route('admin.roles.update', $role->id) }}" method="POST">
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
                    </form> --}}
                    <div>Nom d'utilisation : {{$user->name}}</div>
                    <div>Compte : {{$user->email}}</div>
            </div>
        </div>
    </div>
 </div>

  {{-- Assigner un role               --}}
  <div class="row mt-3">
    <div class="col-12"> <!-- Pleine largeur -->
        <div class="card">
            <div class="card-body">
    <h2 class="text-2xl font-semibold text-gray-800 text-white mb-4">Rôles assignés</h2>

    <div class="flex flex-wrap gap-3">
        @if ($user->roles)
            @foreach ($user->roles as $user_role)
                <form method="POST" 
                    action="{{ route('admin.users.roles.remove', [$user->id, $user_role->id]) }}"
                    onsubmit="return confirm('Voulez-vous vraiment retirer ce rôle ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="px-3 py-1 bg-pink-600 text-white rounded-full hover:bg-pink-500 transition text-sm">
                        {{ $user_role->name }} &times;
                    </button>
                </form>
            @endforeach
        @endif
    </div>

    <hr class="my-6 border-gray-300 dark:border-gray-600">

    <h3 class="text-xl font-medium text-gray-700 text-white mb-2">Assigner de nouveaux rôles</h3>
    
    <form action="{{ route('admin.users.roles', $user->id) }}" method="POST">
        @csrf

        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            @foreach ($roles as $role)
                @if (!$user->roles->contains('name', $role->name))
                    <label class="flex items-center space-x-2 text-gray-800 text-white">
                        <input type="checkbox" name="roles[]" value="{{ $role->name }}"
                            class="text-blue-600 focus:ring-blue-500 border-gray-300 rounded shadow-sm">
                        <span>{{ $role->name }}</span>
                    </label>
                @endif
            @endforeach
        </div>

        @error('roles')
            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
        @enderror

        <div class="flex justify-end mt-6">
            <button type="submit"
                class="px-6 py-2 bg-green-600 text-white rounded-md hover:bg-green-500 transition">
                Assigner les rôles
            </button>
        </div>
    </form>
</div>
</div>
</div>
</div>
</div>
    

 {{-- Assigner permissions --}}

 <div class="row mt-3">
    <div class="col-12"> <!-- Pleine largeur -->
        <div class="card">
            <div class="card-body">
    <h2 class="text-2xl font-semibold text-gray-800 text-white mb-4">Permissions assignées</h2>

    <div class="flex flex-wrap gap-3">
            <form method="POST" action="{{ route('admin.users.permissions.revokeMultiple', $user->id) }}"
                onsubmit="return confirm('Voulez-vous vraiment retirer les permissions sélectionnées ?');">
                @csrf
                @method('DELETE')

                <div class="flex flex-wrap gap-3">
                    @foreach ($user->getAllPermissions() as $user_permission)
                        <label class="flex items-center gap-2 bg-pink-100 text-pink-800 px-3 py-1 rounded-full">
                            <input type="checkbox" name="permissions[]" value="{{ $user_permission->id }}">
                            {{ $user_permission->name }}
                        </label>
                    @endforeach
                </div>

                <div class="mt-4">
                    <button type="submit" class="bg-red-600 hover:bg-red-500 text-white px-4 py-2 rounded">
                        Retirer les permissions sélectionnées
                    </button>
                </div>
            </form>
    </div>
    
    


    <hr class="my-6 border-gray-300 dark:border-gray-600">

    <h3 class="text-xl font-medium text-gray-700 text-white mb-2">Assigner de nouvelles permissions</h3>
    
    <form action="{{ route('admin.users.permissions', $user->id) }}" method="POST" class="space-y-3 text-xs">
        @csrf
    
        @foreach ($permissions as $group => $groupPermissions)
            <div>
                <h3 class="font-semibold text-gray-600 text-green-500 mb-1">{{ $group }}</h3>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-1">
                    @foreach ($groupPermissions as $permission)
                        <label class="flex items-center space-x-1 text-gray-700 text-white">
                            <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                                @checked($user->hasPermissionTo($permission->name))
                                class="h-3 w-3 text-blue-600 border-gray-300 rounded">
                            <span>{{ $permission->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endforeach
    
        @error('permissions')
            <p class="text-[10px] text-red-600">{{ $message }}</p>
        @enderror
    
        <div class="text-right">
            <button type="submit" class="px-3 py-1 bg-green-600 text-white text-xs rounded hover:bg-green-500">
                Mettre à jour
            </button>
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
    setTimeout(() => {
        const success = document.getElementById('success-message');
        const error = document.getElementById('error-message');
        const customError = document.getElementById('custom-error-message');

        if (success) success.style.display = 'none';
        if (error) error.style.display = 'none';
        if (customError) customError.style.display = 'none';
    }, 5000); // 1000ms = 1 seconde
</script>


