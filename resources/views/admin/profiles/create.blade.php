@extends('index')
@section('content')

<!-- start loader -->
   <div id="pageloader-overlay" class="visible incoming"><div class="loader-wrapper-outer"><div class="loader-wrapper-inner" ><div class="loader"></div></div></div></div>
   <!-- end loader -->

<!-- Start wrapper-->
 <div id="wrapper">

<div class="clearfix"></div>
	
  <div class="content-wrapper">
    <div class="container-fluid">

      <div class="row mt-3">
        <div class="col-lg-4">
           <div class="card profile-card-2">
            <div class="avatar d-flex justify-content-center" style="margin-top: 20px;">
            <img class="rounded-circle" src="{{ asset('storage/photos/' . Auth::user()->photoUser) }}" alt="a avatar" width="100" height="100">
            </div>
            <div class="card-body pt-5">
                <h5 class="card-title">{{ Auth::user()->name.' '.Auth::user()->prename }}</h5>
                <p class="card-text">Heureux de te retrouver dans ton espace personnel. </p>
            </div>
                <div class="card-body border-top border-light">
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
                    
                    <form method="POST" action="{{ route('admin.passwords.update') }}">
                        @csrf
                        <h5 class="card-title">Changer votre mot de passe</h5>
                        
                        <div class="form-group">
                            <label for="current_password" class="sr-only">Mot de passe actuel</label>
                            <div class="position-relative has-icon-right">
                                <input id="current_password" type="password" class="form-control input-shadow" 
                                    name="current_password" required placeholder="Mot de passe actuel">
                                <div class="form-control-position">
                                    <i class="icon-lock"></i>
                                </div>
                                @error('current_password')
                                    <span class="text-sm text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="new_password" class="sr-only">Nouveau mot de passe</label>
                            <div class="position-relative has-icon-right">
                                <input id="new_password" type="password" class="form-control input-shadow" 
                                    name="new_password" required placeholder="Nouveau mot de passe">
                                <div class="form-control-position">
                                    <i class="icon-lock"></i>
                                </div>
                                @error('new_password')
                                    <span class="text-sm text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="new_password_confirmation" class="sr-only">Confirmer mot de passe</label>
                            <div class="position-relative has-icon-right">
                                <input id="new_password_confirmation" type="password" class="form-control input-shadow" 
                                    name="new_password_confirmation" required placeholder="Confirmer mot de passe">
                                <div class="form-control-position">
                                    <i class="icon-lock"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-9">
                            <input type="reset" class="btn btn-secondary" value="Annuler">
                            <input type="submit" class="btn btn-primary" value="Modifier">
                        </div>
                    </form>
                </div>
            
        </div>

        </div>

        <div class="col-lg-8">
           <div class="card">
            <div class="card-body">
            <ul class="nav nav-tabs nav-tabs-primary top-icon nav-justified">
                <li class="nav-item">
                    <a href="javascript:void();" data-target="#profile" data-toggle="pill" class="nav-link active"><i class="icon-user"></i> <span class="hidden-xs">Profile</span></a>
                </li>
                <li class="nav-item">
                    <a href="javascript:void();" data-target="#messages" data-toggle="pill" class="nav-link"><i class="icon-envelope-open"></i> <span class="hidden-xs">Messages</span>@if($unreadCount = auth()->user()->unreadMessagesCount())
                            <span class="badge badge-success rounded-pill">{{ $unreadCount }}</span>
                        @endif</a>
                </li>
                <li class="nav-item">
                    <a href="javascript:void();" data-target="#edit" data-toggle="pill" class="nav-link"><i class="icon-note"></i> <span class="hidden-xs">Edit</span></a>
                </li>
            </ul>
            <div class="tab-content p-3">
                <div class="tab-pane active" id="profile">
                    <h5 class="mb-3">User Profile</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                 <li class="mr-4"><i class="fa fa-user text-secondary mr-2"></i> {{ Auth::user()->name. ' '.Auth::user()->prename ?? 'Nom non renseigné' }}</li>
                                <li class="mr-4"><i class="fa fa-venus-mars text-warning mr-2"></i> {{ Auth::user()->sexe ?? 'Sexe non renseigné' }}</li>
                                <li><i class="fa fa-briefcase text-primary mr-2"></i> {{ Auth::user()->fonction ?? 'Fonction non renseignée' }}</li>
                                <li><i class="fa fa-music text-success mr-2"></i> {{ Auth::user()->services->nom ?? 'Non renseigné' }}</li>
                                <li><i class="fa fa-envelope text-danger mr-2"></i> {{ Auth::user()->email }}</li>
                                <li><i class="fa fa-phone text-info mr-2"></i> {{ Auth::user()->phone ?? 'Non renseigné' }}</li>
                                <li><i class="fa fa-user-check text-success mr-2"></i> {{ Auth::user()->statut == 'A' ? 'Actif' : 'Inactif' }}</li>
                            </ul>
                        </div>
                        <div class="col-md-12">
                            <h5 class="mt-2 mb-3">
                                <span class="fa fa-clock-o ion-clock float-right"></span>
                                Activités Récentes
                            </h5>
                            <div class="table-responsive">
                                <table class="table table-hover table-striped">
                                    <tbody>
                                        @forelse($recentActivities as $activity)
                                        <tr>
                                            <td>
                                                <strong>{{ $activity->user->name }}</strong> {{ $activity->action }} :
                                                <strong>`{{ $activity->description }}`</strong><br>
                                                <small class="text-muted">{{ $activity->created_at->diffForHumans() }}</small>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td>Aucune activité récente.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!--/row-->
                </div>
                <div class="tab-pane" id="messages">
                    <div class="alert alert-info alert-dismissible" role="alert">
				   <button type="button" class="close" data-dismiss="alert">&times;</button>
				    <div class="alert-icon">
					 <i class="icon-info"></i>
                     
				    </div>
				    @if($dernierMessageRecu && is_null($dernierMessageRecu->lu_at))
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            <strong>De {{ $dernierMessageRecu->expediteur->prename }} {{ $dernierMessageRecu->expediteur->name }} :</strong>
                            {{ Str::limit($dernierMessageRecu->contenu, 100) }}
                            <a href="{{ route('messages.show', $dernierMessageRecu->id) }}" class="ml-2">Lire</a>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Fermer">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                  </div>
                  <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <tbody>                                    
                            <tr>
                                <td>
                                   <span class="float-right font-weight-bold">3 hrs ago</span> Here is your a link to the latest summary report from the..
                                </td>
                            </tr>
                            <tr>
                                <td>
                                   <span class="float-right font-weight-bold">Yesterday</span> There has been a request on your account since that was..
                                </td>
                            </tr>
                            <tr>
                                <td>
                                   <span class="float-right font-weight-bold">9/10</span> Porttitor vitae ultrices quis, dapibus id dolor. Morbi venenatis lacinia rhoncus. 
                                </td>
                            </tr>
                            <tr>
                                <td>
                                   <span class="float-right font-weight-bold">9/4</span> Vestibulum tincidunt ullamcorper eros eget luctus. 
                                </td>
                            </tr>
                            <tr>
                                <td>
                                   <span class="float-right font-weight-bold">9/4</span> Maxamillion ais the fix for tibulum tincidunt ullamcorper eros. 
                                </td>
                            </tr>
                        </tbody> 
                    </table>
                  </div>
                </div>
                <div class="tab-pane" id="edit">
                    <form method="POST" action="{{ route('admin.user.updateProfile') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="form-group row">
                            <label class="col-lg-3 col-form-label form-control-label">Nom</label>
                            <div class="col-lg-9">
                                <input class="form-control" type="text" value="{{ Auth::user()->name }}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-3 col-form-label form-control-label">Prenom</label>
                            <div class="col-lg-9">
                                <input class="form-control" type="text" value="{{ Auth::user()->prename }}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-3 col-form-label form-control-label">Email</label>
                            <div class="col-lg-9">
                                <input class="form-control" type="email" value="{{Auth::user()->email}}" readonly>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="photoUser" class="col-lg-3 col-form-label form-control-label">Photo profile</label>
                            <div class="col-lg-9">
                                <input class="form-control" type="file" name="photoUser" id="photoUser">
                                @error('photoUser')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="fonction" class="col-lg-3 col-form-label form-control-label">Fonction</label>
                            <div class="col-lg-9">
                                <input class="form-control" type="text" name="fonction" id="fonction" value="{{Auth::user()->fonction }}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="adresse" class="col-lg-3 col-form-label form-control-label">Address</label>
                            <div class="col-lg-9">
                                <input class="form-control" type="text" name="adresse" id="adresse" value="{{Auth::user()->adresse }}" placeholder="Province">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="ville" class="col-lg-3 col-form-label form-control-label"></label>
                            <div class="col-lg-6">
                                <input class="form-control" type="text" name="ville" id="ville" value="{{Auth::user()->ville}}" placeholder="Ville">
                            </div>
                            <div class="col-lg-3">
                                <input class="form-control" type="text" name="secteur" id="secteur" value="{{Auth::user()->secteur }}" placeholder="Secteur">
                            </div>
                        </div>
                       
                        <div class="form-group row">
                            <label for="Npren" class="col-lg-3 col-form-label form-control-label">Nom & Prénom Personne à prévenir</label>
                            <div class="col-lg-9">
                                <input class="form-control" type="text" name="Npren" id="Npren" value="{{Auth::user()->Npren}}"  placeholder="Personne à prévenir">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="phone1" class="col-lg-3 col-form-label form-control-label">Numéro 1 Personne à prévenir</label>
                            <div class="col-lg-9">
                                <input class="form-control" type="number" name="phone1" id="phone1" value="{{Auth::user()->phone1 }}"  placeholder="1ère Personne à prévenir">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="phone2" class="col-lg-3 col-form-label form-control-label">Numéro 2 Personne à prévenir</label>
                            <div class="col-lg-9">
                                <input class="form-control" type="number" name="phone2" id="phone2" value="{{Auth::user()->phone2 }}"  placeholder="2em Personne à prévenir">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-3 col-form-label form-control-label"></label>
                            <div class="col-lg-9">
                                <input type="reset" class="btn btn-secondary" value="Cancel">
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

	<!--start overlay-->
		  <div class="overlay toggle-menu"></div>
		<!--end overlay-->
	
    </div>
    <!-- End container-fluid-->
   </div><!--End content-wrapper-->
   <!--Start Back To Top Button-->
    <a href="javaScript:void();" class="back-to-top"><i class="fa fa-angle-double-up"></i> </a>
    <!--End Back To Top Button-->
	

   
  </div><!--End wrapper-->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
@endsection
