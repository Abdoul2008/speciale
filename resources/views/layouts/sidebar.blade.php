	<nav class="pcoded-navbar  ">
		<div class="navbar-wrapper  ">
			<div class="navbar-content scroll-div " >

				<div class="">
					<div class="main-menu-header">
						<img class="img-radius" src="{{asset('assets/images/unite.JPG')}}" alt="User-Profile-Image">

						<div class="user-details">
							<span>{{ Auth::user()->name }}</span>
                            <p class="user-subtitle">{{ Auth::user()->getRoleNames()->first() }}</p>
							<div id="more-details">Option<i class="fa fa-chevron-down m-l-5"></i></div>
						</div>
					</div>
					<div class="collapse" id="nav-user-link">
						<ul class="list-unstyled">
							<li class="list-group-item"><a href="{{ route('admin.profil.create') }}"><i class="feather icon-user m-r-5"></i>Profile</a></li>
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
					<li class="nav-item">
					    <a href="{{ route('utilisateur.parc-auto.recherche') }}" class="nav-link">
					        <span class="pcoded-micon"><i class="fas fa-search"></i></span>
					        <span class="pcoded-mtext">Recherche Avancée</span>
					    </a>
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
                    @can('CDU')
                    <li class="nav-item pcoded-menu-caption">
						<label>Commandant Unité</label>
					</li>

					<li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link ">
                            <span class="pcoded-micon"><i class="fas fa-check-double mr-2 text-lg"></i></span>
                            <span class="pcoded-mtext">CDU - Validation</span>
                            @if(isset($besoinsEnAttenteCDU) && $besoinsEnAttenteCDU > 0)
                                <span class="badge badge-danger ml-2">{{ $besoinsEnAttenteCDU }}</span>
                            @endif
                        </a>
						<ul class="pcoded-submenu">
                            @can('voir CDU')
							<li>
                                <a href="{{ route('cdu.besoins.index') }}">
                                    États de Besoins
                                    @if(isset($besoinsEnAttenteCDU) && $besoinsEnAttenteCDU > 0)
                                        <span class="badge badge-danger float-right">{{ $besoinsEnAttenteCDU }}</span>
                                    @endif
                                </a>
                            </li>
                            @endcan
						</ul>
					</li>
                    @endcan
                    @can('Trésorier')
                    <li class="nav-item pcoded-menu-caption">
						<label>Trésorier</label>
					</li>

					<li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link ">
                            <span class="pcoded-micon"><i class="fas fa-money-check-alt mr-2 text-lg"></i></span>
                            <span class="pcoded-mtext">Trésorier - Besoins</span>
                            @if(isset($besoinsValidesTresorier) && $besoinsValidesTresorier > 0)
                                <span class="badge badge-danger ml-2">{{ $besoinsValidesTresorier }}</span>
                            @endif
                        </a>
						<ul class="pcoded-submenu">
                            @can('voir besoins validés')
							<li>
                                <a href="{{ route('tresorier.besoins.index') }}">
                                    États Validés
                                </a>
                            </li>
                            @endcan
                            @can('voir paiements validés')
							<li>
                                <a href="{{ route('tresorier.paiements.valides') }}">
                                    Paiements Validés
                                </a>
                            </li>
                            @endcan
						</ul>
					</li>

                    @can('Gestion Clôture Exercice')
                    <li class="nav-item">
                        <a href="{{ route('cloture-annee.index') }}" class="nav-link ">
                            <span class="pcoded-micon"><i class="fas fa-lock mr-2 text-lg"></i></span>
                            <span class="pcoded-mtext">Clôture d'Année</span>
                        </a>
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
                    @can('Maintenance Informatique')
					<li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link "><span class="pcoded-micon"><i class="fas fa-tools mr-2 text-lg"></i></span><span class="pcoded-mtext">Maintenance Informatique</span></a>
						<ul class="pcoded-submenu">
                            @can('créer Maintenance Informatique')
							<li><a href="{{ route('utilisateur.maintenance-informatique.create') }}">Nouvelle Maintenance</a></li>
                            @endcan
                            @can('liste Maintenance Informatique')
							<li><a href="{{ route('utilisateur.maintenance-informatique.index') }}">Historique</a></li>
                            @endcan
						</ul>
					</li>
                    @endcan
                    @can('Caractéristiques Matériel Informatique')
					<li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link "><span class="pcoded-micon"><i class="fas fa-microchip mr-2 text-lg"></i></span><span class="pcoded-mtext">Caractéristiques PC</span></a>
						<ul class="pcoded-submenu">
                            @can('créer Caractéristiques Matériel Informatique')
							<li><a href="{{ route('utilisateur.caracteristiques.create') }}">Ajouter</a></li>
                            @endcan
                            @can('liste Caractéristiques Matériel Informatique')
							<li><a href="{{ route('utilisateur.caracteristiques.index') }}">Liste</a></li>
                            @endcan
						</ul>
					</li>
                    @endcan
                    @can('Affectations Informatique')
					<li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link "><span class="pcoded-micon"><i class="fas fa-exchange-alt mr-2 text-lg"></i></span><span class="pcoded-mtext">Affectations</span></a>
						<ul class="pcoded-submenu">
                            @can('créer Affectations Informatique')
							<li><a href="{{ route('utilisateur.affectation-informatiques.create') }}">Créer</a></li>
                            @endcan
                            @can('liste Affectations Informatique')
							<li><a href="{{ route('utilisateur.affectation-informatiques.index') }}">Liste</a></li>
                            @endcan
						</ul>
					</li>
                    @endcan
                    @can('Gestion Etat besoins informatiques')
					<li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link "><span class="pcoded-micon"><i class="fas fa-file-alt mr-2 text-lg"></i></span><span class="pcoded-mtext">État de Besoins</span></a>
						<ul class="pcoded-submenu">
                            @can('créer Etat besoins informatiques')
							<li><a href="{{ route('utilisateur.besoinsinformatiques.create') }}">Créer</a></li>
                            @endcan
                            @can('liste Etat besoins informatiques')
							<li><a href="{{ route('utilisateur.besoinsinformatiques.index') }}">Liste</a></li>
                            @endcan
						</ul>
					</li>
                    @endcan                    @endcan

                    @can('Gestion Parc Transmission')
                    <li class="nav-item pcoded-menu-caption">
						<label>Parc Transmission</label>
					</li>
                    @can('Materiel Transmission')
					<li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link "><span class="pcoded-micon"><i class="fas fa-broadcast-tower mr-2 text-lg"></i></span><span class="pcoded-mtext">Matériel Transmission</span></a>
						<ul class="pcoded-submenu">
                            @can('créer Materiel Transmission')
							<li><a href="{{ route('utilisateur.transmissions.create') }}">Créer</a></li>
                            @endcan
                            @can('liste Materiel Transmission')
							<li><a href="{{ route('utilisateur.transmissions.index') }}">Liste</a></li>
                            @endcan
						</ul>
					</li>
                    @endcan
                    @can('Affectations Transmission')
					<li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link "><span class="pcoded-micon"><i class="fas fa-exchange-alt mr-2 text-lg"></i></span><span class="pcoded-mtext">Affectations</span></a>
						<ul class="pcoded-submenu">
                            @can('créer Affectations Transmission')
							<li><a href="{{ route('utilisateur.affectation-transmissions.create') }}">Créer</a></li>
                            @endcan
                            @can('liste Affectations Transmission')
							<li><a href="{{ route('utilisateur.affectation-transmissions.index') }}">Liste</a></li>
                            @endcan
						</ul>
					</li>
                    @endcan
                    @can('Maintenance Transmission')
					<li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link "><span class="pcoded-micon"><i class="fas fa-tools mr-2 text-lg"></i></span><span class="pcoded-mtext">Maintenance Transmission</span></a>
						<ul class="pcoded-submenu">
                            @can('créer Maintenance Transmission')
							<li><a href="{{ route('utilisateur.maintenance-transmission.create') }}">Nouvelle Maintenance</a></li>
                            @endcan
                            @can('liste Maintenance Transmission')
							<li><a href="{{ route('utilisateur.maintenance-transmission.index') }}">Historique</a></li>
                            @endcan
						</ul>
					</li>
                    @endcan
                    @can('Etat Besoin Transmission')
					<li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link "><span class="pcoded-micon"><i class="fas fa-clipboard-list mr-2 text-lg"></i></span><span class="pcoded-mtext">État de Besoin</span></a>
						<ul class="pcoded-submenu">
                            @can('créer Etat Besoin Transmission')
							<li><a href="{{ route('utilisateur.besoins-transmissions.create') }}">Créer</a></li>
                            @endcan
                            @can('liste Etat Besoin Transmission')
							<li><a href="{{ route('utilisateur.besoins-transmissions.index') }}">Liste</a></li>
                            @endcan
						</ul>
					</li>
                    @endcan
                    @endcan

                    @can('Gestion Parc Armements')
                    <li class="nav-item pcoded-menu-caption">
						<label>Parc Armement</label>
					</li>
                    <li class="nav-item">
						<a href="{{ route('utilisateur.parc-armement.recherche') }}" class="nav-link">
							<span class="pcoded-micon"><i class="fas fa-search"></i></span>
							<span class="pcoded-mtext">Recherche Avancée</span>
						</a>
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
                    @can('Gestion accessoires')
					<li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link "><span class="pcoded-micon"><i class="fas fa-puzzle-piece mr-2 text-lg"></i></span><span class="pcoded-mtext">Accessoires</span></a>
						<ul class="pcoded-submenu">
                            @can('créer accessoires')
							<li><a href="{{ route('utilisateur.accessoires.create') }}">Créer</a></li>
                            @endcan
                            @can('liste accessoires')
							<li><a href="{{ route('utilisateur.accessoires.index') }}">Liste</a></li>
                            @endcan
                            @can('Approvisionement Accessoires')
							<li><a href="{{ route('utilisateur.accessoires.approve') }}">➕ Approvisionner</a></li>
                            @endcan
						</ul>
					</li>
                    @endcan
                    @can('Gestion materiel specifique')
					<li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link "><span class="pcoded-micon"><i class="fas fa-binoculars mr-2 text-lg"></i></span><span class="pcoded-mtext">Optiques</span></a>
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
                    @can('Gestion maintenances armes')
					<li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link "><span class="pcoded-micon"><i class="fas fa-tools mr-2 text-lg"></i></span><span class="pcoded-mtext">Maintenances</span></a>
						<ul class="pcoded-submenu">
							<li><a href="{{ route('utilisateur.maintenance-armes.create') }}">Créer</a></li>
							<li><a href="{{ route('utilisateur.maintenance-armes.index') }}">Liste</a></li>
						</ul>
					</li>
                    @endcan
                    @endcan

                    @can('Gestion Parc Casernement')
                    <li class="nav-item pcoded-menu-caption">
						<label>Parc Casernement</label>
					</li>
                    <li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link ">
                            <span class="pcoded-micon"><i class="fas fa-exclamation-triangle mr-2 text-lg"></i></span>
                            <span class="pcoded-mtext">Gestion des Pannes</span>
                        </a>
						<ul class="pcoded-submenu">
                            @can('créer Panne')
							<li><a href="{{ route('pannes.create') }}">➕ Déclarer une Panne</a></li>
                            @endcan
                            @can('liste Panne')
							<li><a href="{{ route('pannes.index') }}">📋 Liste des Pannes</a></li>
                            @endcan
						</ul>
					</li>
                    <li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link ">
                            <span class="pcoded-micon"><i class="fas fa-clipboard-list mr-2 text-lg"></i></span>
                            <span class="pcoded-mtext">Besoins Casernement</span>
                        </a>
						<ul class="pcoded-submenu">
                            @can('créer Besoins Casernement')
							<li><a href="{{ route('utilisateur.besoins-casernement.create') }}">➕ Créer</a></li>
                            @endcan
                            @can('liste Besoins Casernement')
							<li><a href="{{ route('utilisateur.besoins-casernement.index') }}">📋 Liste</a></li>
                            @endcan
						</ul>
					</li>
                    @endcan

                    @canany(['mission.view', 'mission.create'])
                    <li class="nav-item pcoded-menu-caption">
						<label>Gestion des Missions</label>
					</li>
                    <li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link ">
                            <span class="pcoded-micon"><i class="fas fa-tasks mr-2"></i></span>
                            <span class="pcoded-mtext">Missions</span>
                        </a>
						<ul class="pcoded-submenu">
                            @can('mission.view')
							<li><a href="{{ route('missions.index') }}">📋 Liste des Missions</a></li>
                            @endcan
                            @can('mission.create')
							<li><a href="{{ route('missions.create') }}">➕ Nouvelle Mission</a></li>
                            @endcan

						</ul>
					</li>
                    @endcanany
                    @can('mission.mes-demandes')
							<li>
                                <a href="{{ route('missions.mes-demandes') }}">
                                    📦 Demandes Mission
                                    @php
                                        $typeParc = null;
                                        if (auth()->user()->hasRole('Admin_parc_informatique')) {
                                            $typeParc = 'informatique';
                                        } elseif (auth()->user()->hasRole('Admin_parc_auto')) {
                                            $typeParc = 'auto';
                                        } elseif (auth()->user()->hasRole('Admin_parc_armement')) {
                                            $typeParc = 'armement';
                                        } elseif (auth()->user()->hasRole('Admin_parc_transmission')) {
                                            $typeParc = 'transmission';
                                        } elseif (auth()->user()->hasRole('Admin_parc_casernement')) {
                                            $typeParc = 'casernement';
                                        }

                                        $demandesEnAttente = 0;
                                        if ($typeParc) {
                                            $demandesEnAttente = \App\Models\MissionDemande::where('type_parc', $typeParc)
                                                ->where('statut', 'en_attente')
                                                ->count();
                                        }
                                    @endphp
                                    @if($demandesEnAttente > 0)
                                        <span class="badge badge-danger">{{ $demandesEnAttente }}</span>
                                    @endif
                                </a>
                            </li>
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
                    {{-- @can('Gestion etat_besoins armement') --}}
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
                            @can('Gerer types transmission')
							<li><a href="{{ route('admin.typetransmissions.index') }}">Types Materiel Transmission</a></li>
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
                            @can('Gerer categories munitions')
							<li><a href="{{ route('admin.categorie_munitions.index') }}">Categorie Munitions</a></li>
                            @endcan
                            @can('Gerer grades')
							<li><a href="{{ route('admin.grades.index') }}">Grades</a></li>
                            @endcan
                            @can('Gerer initiales')
							<li><a href="{{ route('admin.initiales.index') }}">Initiales</a></li>
                            @endcan
						</ul>
					</li>
                    {{-- @endcan --}}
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
							<li><a href="{{ route('admin.activities.index') }}">Historiques</a></li>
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
					        <li><a href="{{ route('admin.profil.create') }}">Mon profil</a></li>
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

	<script>
		// Gérer les clics sur les liens de menu pour ouvrir/fermer
		document.querySelectorAll('.pcoded-hasmenu > .nav-link').forEach(link => {
			link.addEventListener('click', function(e) {
				e.preventDefault();
				e.stopPropagation(); // Empêcher le click de remonter au document

				const parent = this.closest('.pcoded-hasmenu');
				const submenu = parent.querySelector('.pcoded-submenu');

				// Fermer les autres menus
				document.querySelectorAll('.pcoded-hasmenu').forEach(item => {
					if (item !== parent) {
						item.classList.remove('pcoded-trigger', 'active');
						const subm = item.querySelector('.pcoded-submenu');
						if (subm) subm.style.display = 'none';
					}
				});

				// Ouvrir/Fermer le menu actuel
				if (parent.classList.contains('pcoded-trigger')) {
					parent.classList.remove('pcoded-trigger', 'active');
					if (submenu) submenu.style.display = 'none';
				} else {
					parent.classList.add('pcoded-trigger', 'active');
					if (submenu) submenu.style.display = 'block';
				}
			});
		});

		// Fermer le menu déroulant du sidebar quand on clique ailleurs
		document.addEventListener('click', function(event) {
			// Ne fermer que si le clic n'est pas dans la navbar
			const navbar = document.querySelector('.pcoded-navbar');
			if (navbar && navbar.contains(event.target)) {
				return;
			}

			// Fermer tous les menus ouverts
			document.querySelectorAll('.pcoded-hasmenu.pcoded-trigger').forEach(item => {
				item.classList.remove('pcoded-trigger', 'active');
				const submenu = item.querySelector('.pcoded-submenu');
				if (submenu) submenu.style.display = 'none';
			});
		});
	</script>


