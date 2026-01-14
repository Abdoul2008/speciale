	<nav class="pcoded-navbar  ">
		<div class="navbar-wrapper  ">
			<div class="navbar-content scroll-div " >

				<div class="">
					<div class="main-menu-header">
						<img class="img-radius" src="{{asset('assets/images/user/avatar-2.jpg')}}" alt="User-Profile-Image">

						<div class="user-details">
							<span>{{ Auth::user()->name }}</span>
                            <p class="user-subtitle">{{ Auth::user()->getRoleNames()->first() }}</p>
							<div id="more-details">Option<i class="fa fa-chevron-down m-l-5"></i></div>
						</div>
					</div>
					<div class="collapse" id="nav-user-link">
						<ul class="list-unstyled">
							<li class="list-group-item"><a href="{{ route('admin.profil.create') }}"><i class="feather icon-user m-r-5"></i>View Profile</a></li>
							<li class="list-group-item"><a href="#!"><i class="feather icon-settings m-r-5"></i>Settings</a></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="list-group-item" style="background: transparent; color: #fff; border: none;">
                                        <i class="feather icon-log-out m-r-5" style="color: #fff;"></i> Logout
                                    </button>
                                </form>
                            </li>



						</ul>
					</div>
				</div>

				<ul class="nav pcoded-inner-navbar ">
					<li class="nav-item pcoded-menu-caption">
						<label>Navigation</label>
					</li>
					<li class="nav-item">
					    <a href="{{route('dashboard')}}" class="nav-link "><span class="pcoded-micon"><i class="feather icon-home"></i></span><span class="pcoded-mtext">Dashboard</span></a>
					</li>
                    @can('Gestion Parc Autos')
					<li class="nav-item pcoded-menu-caption">
						<label>Parc automobile</label>
					</li>
                    @can('Gestion vehicules')
					<li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link "><span class="pcoded-micon"><i class="fas fa-car me-2 mr-2 text-lg"></i></span><span class="pcoded-mtext">Véhicules</span></a>
						<ul class="pcoded-submenu">
                            @can('créer vehicules')
							<li><a href="{{ route('utilisateur.vehicules.create') }}">Créer</a></li>
                            @endcan
                            @can('liste vehicules')
							<li><a href="{{ route('utilisateur.vehicules.index') }}">Liste</a></li>
                            @endcan
						</ul>
					</li>
                    @endcan
                    @can('Gestion maintenances')
					<li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link "><span class="pcoded-micon"><i class="fas fa-tools mr-2 text-lg"></i></span><span class="pcoded-mtext">Maintenances</span></a>
						<ul class="pcoded-submenu">
                            @can('créer maintenances')
							<li><a href="{{ route('utilisateur.maintenances.create') }}">Créer</a></li>
                            @endcan
                            @can('liste maintenances')
							<li><a href="{{ route('utilisateur.maintenances.index') }}">Liste</a></li>
                            @endcan
						</ul>
					</li>
                    @endcan
                    @can('Gestion conducteurs')
					<li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link "><span class="pcoded-micon"><i class="fas fa-user-tie mr-2 text-lg"></i></span><span class="pcoded-mtext">Conducteurs</span></a>
						<ul class="pcoded-submenu">
                            @can('créer conducteurs')
							<li><a href="{{ route('utilisateur.conducteurs.create') }}">Créer</a></li>
                            @endcan
                            @can('liste conducteurs')
							<li><a href="{{ route('utilisateur.conducteurs.index') }}">Liste</a></li>
                            @endcan
						</ul>
					</li>
                    @endcan
                    @can('Gestion affectations')
					<li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link "><span class="pcoded-micon"><i class="fas fa-sync-alt mr-2 text-lg"></i></span><span class="pcoded-mtext">Affectations</span></a>
						<ul class="pcoded-submenu">
                            @can('créer affectations')
							<li><a href="{{ route('utilisateur.affectations.create') }}">Créer</a></li>
                            @endcan
                            @can('liste affectations')
							<li><a href="{{ route('utilisateur.affectations.index') }}">Liste</a></li>
                            @endcan
						</ul>
					</li>
                    @endcan
                    @can('Gestion bons')
					<li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link "><span class="pcoded-micon"><i class="fas fa-receipt mr-2 text-lg"></i></span><span class="pcoded-mtext">Bons</span></a>
						<ul class="pcoded-submenu">
                            @can('créer bons')
							<li><a href="{{ route('utilisateur.bons.create') }}">Créer</a></li>
                            @endcan
                            @can('liste bons')
							<li><a href="{{ route('utilisateur.bons.index') }}">Liste</a></li>
                            @endcan
						</ul>
					</li>
                    @endcan
                    @can('Gestion etat_besoins')
					<li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link "><span class="pcoded-micon"><i class="fas fa-clipboard-list mr-2 text-lg"></i></span><span class="pcoded-mtext">Etat de Besoins</span></a>
						<ul class="pcoded-submenu">
                            @can('créer etat_besoins')
							<li><a href="{{ route('utilisateur.besoins.create') }}">Créer</a></li>
                            @endcan
                            @can('liste etat_besoins')
							<li><a href="{{ route('utilisateur.besoins.index') }}">Liste</a></li>
                            @endcan
						</ul>
					</li>
                    @endcan
                    @endcan
                    @can('Gestion Parc Informatiques')
                    <li class="nav-item pcoded-menu-caption">
						<label>Parc Informatique</label>
					</li>
                    @can('Materiel Informatique')
					<li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link "><span class="pcoded-micon"><i class="fas fa-clipboard-list mr-2 text-lg"></i></span><span class="pcoded-mtext">Materiel Informatique</span></a>
						<ul class="pcoded-submenu">
                            @can('créer Materiel Informatique')
							<li><a href="{{ route('utilisateur.informatiques.create') }}">Créer</a></li>
                            @endcan
                            @can('liste Materiel Informatique')
							<li><a href="{{ route('utilisateur.informatiques.index') }}">Liste</a></li>
                            @endcan
						</ul>
					</li>
                    @endcan
                    @endcan
                    @can('Gestion Parc Armements')
                    <li class="nav-item pcoded-menu-caption">
						<label>Parc Armement</label>
					</li>
                    @can('Gestion armes')
					<li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link "><span class="pcoded-micon"><i class="fas fa-gun mr-2 text-lg"></i></span><span class="pcoded-mtext">Armes</span></a>
						<ul class="pcoded-submenu">
                            @can('créer Armes')
							<li><a href="{{ route('utilisateur.armes.create') }}">Créer</a></li>
                            @endcan
                            @can('liste Armes')
							<li><a href="{{ route('utilisateur.armes.index') }}">Liste</a></li>
                            @endcan
						</ul>
					</li>
                    @endcan
                    @can('Gestion materiel specifique')
					<li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link "><span class="pcoded-micon"><i class="fas fa-binoculars mr-2 text-lg"></i></span><span class="pcoded-mtext">Mteriel Specifique</span></a>
						<ul class="pcoded-submenu">
                            @can('créer matériel spécifique')
							<li><a href="{{ route('utilisateur.materielspecifiques.create') }}">Créer</a></li>
                            @endcan
                            @can('liste matériel spécifique')
							<li><a href="{{ route('utilisateur.materielspecifiques.index') }}">Liste</a></li>
                            @endcan
						</ul>
					</li>
                    @endcan
                    @can('Gestion munition')
					<li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link "><span class="pcoded-micon"><i class="fas fa-explosion mr-2 text-lg"></i></span><span class="pcoded-mtext">Munitions</span></a>
						<ul class="pcoded-submenu">
                            @can('créer Munitions')
							<li><a href="{{ route('utilisateur.munitions.create') }}">Créer</a></li>
                            @endcan
                            @can('liste Munitions')
							<li><a href="{{ route('utilisateur.munitions.index') }}">Liste</a></li>
                            @endcan
                            @can('Gestion approvisionement Munition')
							<li><a href="{{ route('utilisateur.munitions.approve') }}">➕ Approvisionner</a></li>
                            @endcan
						</ul>
					</li>
                    @endcan
                    @can('Gestion chargeurs')
					<li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link "><span class="pcoded-micon"><i class="fas fa-box-open mr-2 text-lg"></i></span><span class="pcoded-mtext">Chargeurs</span></a>
						<ul class="pcoded-submenu">
                            @can('créer Chargeurs')
							<li><a href="{{ route('utilisateur.chargeurs.create') }}">Créer</a></li>
                            @endcan
                            @can('liste Chargeurs')
							<li><a href="{{ route('utilisateur.chargeurs.index') }}">Liste</a></li>
                            @endcan
                            @can('liste approvisionement chargeurs')
							<li><a href="{{ route('utilisateur.chargeurs.approve') }}">➕ Approvisionner</a></li>
                            @endcan
						</ul>
					</li>
                    @endcan
                    @can('Gestion bons armement')
					<li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link "><span class="pcoded-micon"><i class="fas fa-receipt mr-2 text-lg"></i></span><span class="pcoded-mtext">Bons</span></a>
						<ul class="pcoded-submenu">
                            @can('créer Bon armes')
							<li><a href="{{ route('utilisateur.bonarmements.create') }}">Créer</a></li>
                            @endcan
                            @can('liste Bon armes')
							<li><a href="{{ route('utilisateur.bonarmements.index') }}">Liste</a></li>
                            @endcan
						</ul>
					</li>
                    @endcan
                    @can('Gestion affectation armement')
					<li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link "><span class="pcoded-micon"><i class="fas fa-exchange-alt mr-2 text-lg"></i></span><span class="pcoded-mtext">Affectation</span></a>
						<ul class="pcoded-submenu">
                            @can('créer Affectation armes')
							<li><a href="{{ route('utilisateur.affectarmes.create') }}">Créer</a></li>
                            @endcan
                            @can('liste Affectation armes')
							<li><a href="{{ route('utilisateur.affectarmemas.index') }}">Liste</a></li>
                            @endcan
						</ul>
					</li>
                    @endcan
                    @can('Gestion etat_besoins armement')
					<li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link "><span class="pcoded-micon"><i class="fas fa-clipboard-list mr-2 text-lg"></i></span><span class="pcoded-mtext">Etats Besoins</span></a>
						<ul class="pcoded-submenu">
                            @can('créer Etat besoins armes')
							<li><a href="{{ route('utilisateur.besoinarmemas.create') }}">Créer</a></li>
                            @endcan
                            @can('liste Etat besoins armes')
							<li><a href="{{ route('utilisateur.besoinarmemas.index') }}">Liste</a></li>
                            @endcan
						</ul>
					</li>
                    @endcan
                    @endcan

                    @auth
					<li class="nav-item pcoded-menu-caption">
					    <label>BOITE DE DIALOGUE</label>
					</li>
					<li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link "><span class="pcoded-micon"><i class="fas fa-envelope"></i></span><span class="pcoded-mtext">Messagerie</span>@if($unreadCount = auth()->user()->unreadMessagesCount())
                        <span class="badge badge-danger">{{ $unreadCount }}</span>
                        @endif</a>
						<ul class="pcoded-submenu">
							<li><a href="{{ route('messages.index') }}">Boîte de réception</a></li>
							<li><a href="{{ route('messages.create') }}">Nouveau message</a></li>
						</ul>
					</li>
                    @endauth

                    @can('Gestion options')
					<li class="nav-item pcoded-menu-caption">
					    <label>OPTION GENERALE</label>
					</li>
                    @can('Gestion etat_besoins armement')
					<li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link "><span class="pcoded-micon"><i class="fas fa-file-alt me-2 mr-2 text-lg"></i></span><span class="pcoded-mtext">Options</span></a>
						<ul class="pcoded-submenu">
                            @can('Gerer services')
							<li><a href="{{ route('admin.services.index') }}">Services</a></li>
                            @endcan
                            @can('Gerer permis')
							<li><a href="{{ route('admin.permis.index') }}">Permis Conduire</a></li>
                            @endcan
                            @can('Gerer modeles')
							<li><a href="{{ route('admin.modeles.index') }}">Modeles Véhicules</a></li>
                            @endcan
                            @can('Gerer marques')
							<li><a href="{{ route('admin.marques.index') }}">Marques Véhicules</a></li>
                            @endcan
                            @can('Gerer types')
							<li><a href="{{ route('admin.types.index') }}">Types Véhicules</a></li>
                            @endcan
                            @can('Gerer types informatique')
							<li><a href="{{ route('admin.typeinfos.index') }}">Types Materiel Informatique</a></li>
                            @endcan
                            @can('Gerer typearmes')
							<li><a href="{{ route('admin.typearmes.index') }}">Types Armes</a></li>
                            @endcan
                            @can('Gerer marquearmes')
							<li><a href="{{ route('admin.marquearmes.index') }}">Marques Armes</a></li>
                            @endcan
                            @can('Gerer calibrearmes')
							<li><a href="{{ route('admin.calibres.index') }}">Calibres Armes</a></li>
                            @endcan
                            @can('Gerer categories')
							<li><a href="{{ route('admin.categories.index') }}">Categorie Armes</a></li>
                            @endcan
                            @can('Gerer grades')
							<li><a href="{{ route('admin.grades.index') }}">Grades</a></li>
                            @endcan
                            @can('Gerer initiales')
							<li><a href="{{ route('admin.initiales.index') }}">Initiales</a></li>
                            @endcan
						</ul>
					</li>
                    @endcan
                    @endcan

                    @can('Gestion parametres')
					<li class="nav-item pcoded-menu-caption">
					    <label>PARAMETRE</label>
					</li>
                    <li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link "><span class="pcoded-micon"><i class="zmdi zmdi-settings mr-2 text-lg"></i></span><span class="pcoded-mtext">Paramètres</span></a>
						<ul class="pcoded-submenu">
                            @can('Gerer roles')
							<li><a href="{{ route('admin.roles.index') }}">Roles</a></li>
                            @endcan
                            @can('Gerer permissions')
							<li><a href="{{ route('admin.permissions.index') }}">Premissions</a></li>
                            @endcan
                            @can('Gerer utilisateurs')
							<li><a href="{{ route('admin.users.index') }}">Utilisateurs</a></li>
                            @endcan
                            @can('Historiques activite')
							<li><a href="{{ route('admin.users.index') }}">Historiques</a></li>
                            @endcan
                        </ul>
                    </li>
                    @endcan
					<li class="nav-item pcoded-menu-caption">
						<label>Pages</label>
					</li>
					<li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link "><span class="pcoded-micon"><i class="fas fa-file-alt me-2 mr-2 text-lg"></i></span><span class="pcoded-mtext">Pages</span></a>
						<ul class="pcoded-submenu">
					        <li><a href="admin.profil.create">Mon profil</a></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" style="background: none; border: none; color: inherit; padding: 0; font: inherit; cursor: pointer;">
                                        &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp Se déconnecter
                                    </button>
                                </form>
                            </li>
					    </ul>
					</li>
					{{-- <li class="nav-item"><a href="sample-page.html" class="nav-link "><span class="pcoded-micon"><i class="feather icon-sidebar"></i></span><span class="pcoded-mtext">Sample page</span></a></li> --}}

				</ul>

				{{-- <div class="card text-center">
					<div class="card-block">
						<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
						<i class="feather icon-sunset f-40"></i>
						<h6 class="mt-3">Upgrade To Pro</h6>
						<p>Please contact us on our email for need any support</p>
						<a href="https://1.envato.market/PgJNQ" target="_blank" class="btn btn-primary btn-sm text-white m-0">Upgrade</a>
					</div>
				</div> --}}

			</div>
		</div>
	</nav>
