        @extends('index')

@section('content')

<style>
    /* Animations et transitions */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    .animate-fade-in {
        animation: fadeInUp 0.6s ease-out forwards;
    }

    .card {
        transition: all 0.3s ease;
        border: none;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        border-radius: 15px;
        overflow: hidden;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }

    .order-card {
        position: relative;
        overflow: hidden;
    }

    .order-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 100%);
        pointer-events: none;
    }

    .bg-c-blue {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .bg-c-green {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }

    .bg-c-yellow {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    }

    .bg-c-pink {
        background: linear-gradient(135deg, #30cfd0 0%, #330867 100%);
    }

    .stats-icon {
        font-size: 3rem;
        opacity: 0.3;
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
    }

    .dashboard-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 30px;
        border-radius: 15px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
    }

    .section-title {
        position: relative;
        padding-left: 20px;
        margin-bottom: 25px;
    }

    .section-title::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 5px;
        height: 30px;
        background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
        border-radius: 10px;
    }

    .stat-card {
        position: relative;
        padding: 25px;
        border-radius: 15px;
        color: white;
        overflow: hidden;
    }

    .stat-card .icon-wrapper {
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 3.5rem;
        opacity: 0.2;
    }

    .badge-modern {
        padding: 8px 15px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.85rem;
    }

    .progress {
        border-radius: 10px;
        overflow: hidden;
        background: rgba(0,0,0,0.1);
    }

    .progress-bar {
        border-radius: 10px;
        transition: width 1s ease-in-out;
    }

    .table-modern {
        border-radius: 10px;
        overflow: hidden;
    }

    .table-modern thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .table-modern tbody tr {
        transition: all 0.3s ease;
    }

    .table-modern tbody tr:hover {
        background: rgba(102, 126, 234, 0.05);
        transform: scale(1.01);
    }

    .info-box {
        background: white;
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 20px;
        border-left: 5px solid #667eea;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
    }

    .info-box:hover {
        border-left-width: 8px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.12);
    }

    .gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .gradient-success {
        background: linear-gradient(135deg, #56ab2f 0%, #a8e063 100%);
    }

    .gradient-danger {
        background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
    }

    .gradient-warning {
        background: linear-gradient(135deg, #f2994a 0%, #f2c94c 100%);
    }

    .gradient-info {
        background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%);
    }

    .number-display {
        font-size: 2.5rem;
        font-weight: 700;
        line-height: 1;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
    }

    .card-header-custom {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        border-bottom: 2px solid #667eea;
        padding: 20px;
        font-weight: 600;
    }

    .btn-modern {
        border-radius: 25px;
        padding: 10px 25px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .btn-modern:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }

    .stagger-animation > * {
        opacity: 0;
        animation: fadeInUp 0.6s ease-out forwards;
    }

    .stagger-animation > *:nth-child(1) { animation-delay: 0.1s; }
    .stagger-animation > *:nth-child(2) { animation-delay: 0.2s; }
    .stagger-animation > *:nth-child(3) { animation-delay: 0.3s; }
    .stagger-animation > *:nth-child(4) { animation-delay: 0.4s; }
    .stagger-animation > *:nth-child(5) { animation-delay: 0.5s; }
    .stagger-animation > *:nth-child(6) { animation-delay: 0.6s; }
</style>

@php
    // Calculer le nombre de sections visibles pour adapter la largeur des colonnes
    $visibleSections = 0;
    if(auth()->user()->can('Acceuil Parc Auto')) $visibleSections++;
    if(auth()->user()->can('Acceuil Parc Armement')) $visibleSections++;
    if(auth()->user()->can('Acceuil Parc Informatique')) $visibleSections++;
    if(auth()->user()->can('Acceuil Transmission')) $visibleSections++;
    if(auth()->user()->can('Gestion Parc Casernement')) $visibleSections++;
    if(auth()->user()->can('Acceuil Utilisateur')) $visibleSections++;

    // Déterminer la classe de colonne en fonction du nombre de sections
    $colClass = match($visibleSections) {
        1 => 'col-xl-12 col-md-12',  // Si 1 section, pleine largeur
        2 => 'col-xl-6 col-md-6',     // Si 2 sections, moitié
        3 => 'col-xl-4 col-md-6',     // Si 3 sections, tiers
        default => 'col-xl-3 col-md-6' // Si 4+ sections, quart
    };
@endphp

        <!-- En-tête Dashboard -->
        <div class="dashboard-header animate-fade-in">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="mb-2 text-white"><i class="fas fa-chart-line mr-2"></i>Tableau de Bord Général</h2>
                    <p class="mb-0 opacity-75 text-white">Vue d'ensemble de tous les systèmes et statistiques</p>
                </div>
                <div class="col-md-4 text-right">
                    <h4 class="mb-0 text-white"><i class="far fa-calendar-alt mr-2 text-white"></i>{{ \Carbon\Carbon::now()->isoFormat('DD MMMM YYYY') }}</h4>
                    <small class="opacity-75 text-white">{{ \Carbon\Carbon::now()->isoFormat('HH:mm') }}</small>
                </div>
            </div>
        </div>

        <!-- SECTION: PARC AUTOMOBILE DÉTAILLÉ -->
        @can('Acceuil Parc Auto')
        <div class="section-title">
            <h4 style="font-size: 45px;"><i class="fas fa-car mr-2" style="font-size: 45px;"></i>Parc Automobile</h4>
        </div>
        <div class="row stagger-animation">
            <div class="{{ $colClass }}">
                <div class="card order-card bg-c-blue">
                    <div class="card-body position-relative">
                        <h6 class="text-white mb-3 font-weight-bold" style="font-size: 25px;">Total Véhicules</h6>
                        <div class="number-display text-white mb-3">{{ $stats['totalVehicules'] ?? 0 }}</div>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-white" style="font-size: 20px;"><i class="fas fa-check-circle mr-1"></i>Disponibles</small>
                            <span class="badge badge-light badge-modern">{{ $stats['vehiculesDisponibles'] ?? 0 }}</span>
                        </div>
                        <i class="fa fa-car stats-icon"></i>
                    </div>
                </div>
            </div>

            <div class="{{ $colClass }}">
                <div class="card order-card bg-c-green">
                    <div class="card-body position-relative">
                        <h6 class="text-white mb-3 font-weight-bold" style="font-size: 25px;">Affectations</h6>
                        <div class="number-display text-white mb-3">{{ $stats['vehiculesAffectes'] ?? 0 }}</div>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-white" style="font-size: 20px;"><i class="fas fa-shield-alt mr-1"></i>En Bons</small>
                            <span class="badge badge-light badge-modern">{{ $stats['vehiculesEnBons'] ?? 0 }}</span>
                        </div>
                        <i class="fa fa-check-circle stats-icon"></i>
                    </div>
                </div>
            </div>

            <div class="{{ $colClass }}">
                <div class="card order-card bg-c-yellow">
                    <div class="card-body position-relative">
                        <h6 class="text-white mb-3 font-weight-bold" style="font-size: 25px;">Maintenances</h6>
                        <div class="number-display text-white mb-3">{{ $stats['vehiculesActuellementEnMaintenance'] ?? 0 }}</div>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-white" style="font-size: 20px;"><i class="fas fa-tools mr-1"></i>Réparés</small>
                            <span class="badge badge-light badge-modern">{{ $vehiculesRepares ?? 0 }}</span>
                        </div>
                        <i class="fa fa-wrench stats-icon"></i>
                    </div>
                </div>
            </div>

            <div class="{{ $colClass }}">
                <div class="card order-card bg-c-pink">
                    <div class="card-body position-relative">
                        <h6 class="text-white mb-3 font-weight-bold" style="font-size: 25px;">Conducteurs</h6>
                        <div class="number-display text-white mb-3">{{ $stats['totalConducteurs'] ?? 0 }}</div>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-white" style="font-size: 20px;"><i class="fas fa-clipboard-list mr-1"></i>Maintenances</small>
                            <span class="badge badge-light badge-modern">{{ $stats['totalMaintenances'] ?? 0 }}</span>
                        </div>
                        <i class="fa fa-users stats-icon"></i>
                    </div>
                </div>
            </div>
        </div>
        @endcan

        <!-- SECTION: ARMEMENT -->
        @can('Acceuil Parc Armement')
        <div class="section-title mt-5">
            <h4 style="font-size: 45px;"><i class="fas fa-shield-alt mr-2" style="font-size: 45px;"></i>Parc Armement</h4>
        </div>

        <div class="row stagger-animation">
            <div class="{{ $colClass }}">
                <div class="card gradient-danger text-white" style="background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%) !important;">
                    <div class="card-body position-relative">
                        <h6 class="mb-3 font-weight-bold text-white" style="font-size: 25px;">Armes</h6>
                        <div class="number-display mb-3">{{ $stats['totalArmes'] ?? 0 }}</div>
                        <div class="row small">
                            <div class="col-6">
                                <div class="info-box bg-white bg-opacity-25 text-white p-2 rounded">
                                    <i class="fas fa-check mr-1 text-gray-900" style="font-size: 15px;"></i><strong class="text-gray-900" style="font-size: 15px;">En Bons</strong><br>
                                    <strong class="text-gray-900" style="font-size: 15px;">{{ $BilanGeneral['armesEnBons'] ?? 0 }}</strong>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="info-box bg-white bg-opacity-25 text-white p-2 rounded">
                                    <i class="fas fa-user-check mr-1 text-gray-900" style="font-size: 15px;"></i><strong class="text-gray-900" style="font-size: 15px;">Affectées</strong><br>
                                    <strong class="text-gray-900" style="font-size: 15px;">{{ $BilanGeneral['armesAffectees'] ?? 0 }}</strong>
                                </div>
                            </div>
                        </div>
                        <i class="fas fa-gun stats-icon"></i>
                    </div>
                </div>
            </div>

            <div class="{{ $colClass }}">
                <div class="card gradient-warning text-white">
                    <div class="card-body position-relative">
                        <h6 class="mb-3 font-weight-bold text-white" style="font-size: 25px;">Munitions</h6>
                        <div class="number-display mb-3">{{ number_format($stats['totalMunitions'] ?? 0) }}</div>
                        <div class="row small">
                            <div class="col-6">
                                <div class="info-box bg-white bg-opacity-25 text-white p-2 rounded">
                                    <i class="fas fa-check mr-1 text-gray-900" style="font-size: 15px;"></i><strong class="text-gray-900" style="font-size: 15px;">En Bons</strong><br>
                                    <strong class="text-gray-900" style="font-size: 15px;">{{ number_format($BilanGeneral['munitionsEnBons'] ?? 0) }}</strong>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="info-box bg-white bg-opacity-25 text-white p-2 rounded">
                                    <i class="fas fa-user-check mr-1 text-gray-900" style="font-size: 15px;"></i><strong class="text-gray-900" style="font-size: 15px;">Affectées</strong><br>
                                    <strong class="text-gray-900" style="font-size: 15px;">{{ number_format($BilanGeneral['munitionsAffectees'] ?? 0) }}</strong>
                                </div>
                            </div>
                        </div>
                        <i class="fas fa-circle stats-icon"></i>
                    </div>
                </div>
            </div>

            <div class="{{ $colClass }}">
                <div class="card gradient-info text-white">
                    <div class="card-body position-relative">
                        <h6 class="mb-3 font-weight-bold text-white" style="font-size: 25px;">Chargeurs</h6>
                        <div class="number-display mb-3">{{ $stats['totalChargeurs'] ?? 0 }}</div>
                        <div class="row small">
                            <div class="col-6">
                                <div class="info-box bg-white bg-opacity-25 text-white p-2 rounded">
                                    <i class="fas fa-check mr-1 text-gray-900" style="font-size: 15px;"></i><strong class="text-gray-900" style="font-size: 15px;">En Bons</strong><br>
                                    <strong class="text-gray-900" style="font-size: 15px;">{{ $BilanGeneral['chargeursEnBons'] ?? 0 }}</strong>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="info-box bg-white bg-opacity-25 text-white p-2 rounded">
                                    <i class="fas fa-user-check mr-1 text-gray-900" style="font-size: 15px;"></i><strong class="text-gray-900" style="font-size: 15px;">Affectés</strong><br>
                                    <strong class="text-gray-900" style="font-size: 15px;">{{ $BilanGeneral['chargeursAffectes'] ?? 0 }}</strong>
                                </div>
                            </div>
                        </div>
                        <i class="fas fa-box stats-icon"></i>
                    </div>
                </div>
            </div>

            <div class="{{ $colClass }}">
                <div class="card gradient-success text-white">
                    <div class="card-body position-relative">
                        <h6 class="mb-3 font-weight-bold text-white" style="font-size: 25px;">Optiques</h6>
                        <div class="number-display mb-3">{{ $stats['totalSpecifiques'] ?? 0 }}</div>
                        <div class="row small">
                            <div class="col-6">
                                <div class="info-box bg-white bg-opacity-25 text-white p-2 rounded">
                                    <i class="fas fa-check mr-1 text-gray-900" style="font-size: 15px;"></i><strong class="text-gray-900" style="font-size: 15px;">En Bons</strong><br>
                                    <strong class="text-gray-900" style="font-size: 15px;">{{ $BilanGeneral['materielSpecifiqueEnBons'] ?? 0 }}</strong>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="info-box bg-white bg-opacity-25 text-white p-2 rounded">
                                    <i class="fas fa-user-check mr-1 text-gray-900" style="font-size: 15px;"></i><strong class="text-gray-900" style="font-size: 15px;">Affectés</strong><br>
                                    <strong class="text-gray-900" style="font-size: 15px;">{{ $BilanGeneral['materielSpecifiqueAffecte'] ?? 0 }}</strong>
                                </div>
                            </div>
                        </div>
                        <i class="fas fa-tools stats-icon"></i>
                    </div>
                </div>
            </div>
        </div>
        @endcan

        @can('Acceuil Parc Informatique')
        <!-- SECTION: INFORMATIQUE -->
        <div class="section-title mt-5">
            <h4 style="font-size: 45px;"><i class="fas fa-desktop mr-2" style="font-size: 45px;"></i>Parc Informatique</h4>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header card-header-custom">
                        <h5 class="mb-0"><i class="fas fa-laptop-code mr-2"></i>Statistiques Matériel Informatique</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center stagger-animation">
                            <div class="{{ $colClass }} mb-3">
                                <div class="info-box" style="border-left-color: #667eea;">
                                    <i class="fas fa-microchip text-primary fa-3x mb-3"></i>
                                    <div class="number-display text-primary">{{ $informatique['totalMateriels'] ?? 0 }}</div>
                                    <p class="mb-0 text-muted font-weight-bold" style="font-size: 25px;">Total Matériels</p>
                                </div>
                            </div>
                            <div class="{{ $colClass }} mb-3">
                                <div class="info-box" style="border-left-color: #56ab2f;">
                                    <i class="fas fa-check-circle text-success fa-3x mb-3"></i>
                                    <div class="number-display text-success">{{ $informatique['materielsFonctionnels'] ?? 0 }}</div>
                                    <p class="mb-0 text-muted font-weight-bold" style="font-size: 25px;">Fonctionnels</p>
                                </div>
                            </div>
                            <div class="{{ $colClass }} mb-3">
                                <div class="info-box" style="border-left-color: #8B4513;">
                                    <i class="fas fa-exclamation-triangle fa-3x mb-3" style="color: #8B4513;"></i>
                                    <div class="number-display" style="color: #8B4513;">{{ $informatique['materielsEnPanne'] ?? 0 }}</div>
                                    <p class="mb-0 text-muted font-weight-bold" style="font-size: 25px;">En Panne</p>
                                </div>
                            </div>
                            <div class="{{ $colClass }} mb-3">
                                <div class="info-box" style="border-left-color: #f2994a;">
                                    <i class="fas fa-tools text-warning fa-3x mb-3"></i>
                                    <div class="number-display text-warning">{{ $informatique['materielsEnMaintenance'] ?? 0 }}</div>
                                    <p class="mb-0 text-muted font-weight-bold" style="font-size: 25px;">En Maintenance</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endcan

        @can('Acceuil Transmission')
        <!-- SECTION: PARC TRANSMISSION -->
        <div class="row mt-3">
            <div class="col-12">
                <h5 class="mb-3" style="font-size: 45px;"><i class="fas fa-broadcast-tower" style="font-size: 45px;"></i> Parc Transmission</h5>
            </div>
        </div>

        <div class="row">
            <div class="{{ $colClass }}">
                <div class="card bg-c-blue order-card">
                    <div class="card-body">
                        <h6 class="text-white" style="font-size: 25px;">Total Matériels</h6>
                        <h2 class="text-right text-white">
                            <i class="fas fa-broadcast-tower float-left"></i>
                            <span style="font-size: 25px;">{{ $transmission['totalTransmissions'] ?? 0 }}</span>
                        </h2>
                        <p class="m-b-0 text-white" style="font-size: 25px;">
                            Disponibles: <span class="float-right" style="font-size: 25px;">{{ $transmission['transmissionsDisponibles'] ?? 0 }}</span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="{{ $colClass }}">
                <div class="card bg-c-green order-card">
                    <div class="card-body">
                        <h6 class="text-white" style="font-size: 25px;">Affectations</h6>
                        <h2 class="text-right text-white">
                            <i class="fas fa-user-check float-left"></i>
                            <span style="font-size: 25px;">{{ $transmission['transmissionsAffectees'] ?? 0 }}</span>
                        </h2>
                        <p class="m-b-0 text-white" style="font-size: 25px;">
                            En service actif
                        </p>
                    </div>
                </div>
            </div>

            <div class="{{ $colClass }}">
                <div class="card bg-c-yellow order-card">
                    <div class="card-body">
                        <h6 class="text-white" style="font-size: 25px;">Maintenances</h6>
                        <h2 class="text-right text-white">
                            <i class="fas fa-tools float-left"></i>
                            <span style="font-size: 25px;">{{ $transmission['transmissionsEnMaintenance'] ?? 0 }}</span>
                        </h2>
                        <p class="m-b-0 text-white" style="font-size: 25px;">
                            En cours: <span class="float-right" style="font-size: 25px;">{{ $transmission['maintenancesEnCours'] ?? 0 }}</span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="{{ $colClass }}">
                <div class="card bg-c-pink order-card">
                    <div class="card-body">
                        <h6 class="text-white" style="font-size: 25px;">États de Besoin</h6>
                        <h2 class="text-right text-white" style="font-size: 25px;">
                            <i class="fas fa-clipboard-list float-left"></i>
                            <span style="font-size: 25px;">{{ $transmission['totalBesoinsTransmission'] ?? 0 }}</span>
                        </h2>
                        <p class="m-b-0 text-white" style="font-size: 25px;">
                            Validés: {{ $transmission['besoinsTransmissionValides'] ?? 0 }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Détails Maintenances Transmission -->
        <div class="row mt-3">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0 text-white" style="font-size: 15px;"><i class="fas fa-wrench text-white" style="font-size: 15px;"></i> Statistiques de Maintenance Transmission</h6>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-3 mb-3">
                                <div class="border rounded p-3">
                                    <h2 class="text-primary" style="font-size: 25px;">{{ $transmission['totalMaintenances'] ?? 0 }}</h2>
                                    <p class="mb-0"><small style="font-size: 25px;">Total Maintenances</small></p>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="border rounded p-3 bg-warning">
                                    <h2 class="text-white" style="font-size: 25px;">{{ $transmission['maintenancesEnCours'] ?? 0 }}</h2>
                                    <p class="mb-0 text-white"><small style="font-size: 25px;">En Cours</small></p>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="border rounded p-3 bg-success">
                                    <h2 class="text-white" style="font-size: 25px;">{{ $transmission['maintenancesReparees'] ?? 0 }}</h2>
                                    <p class="mb-0 text-white"><small style="font-size: 25px;">Réparées</small></p>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="border rounded p-3" style="background-color: #8B4513;">
                                    <h2 class="text-white" style="font-size: 25px;">{{ $transmission['maintenancesDeclassees'] ?? 0 }}</h2>
                                    <p class="mb-0 text-white"><small style="font-size: 25px;">Déclassées</small></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endcan

        @can('Gestion Parc Casernement')
        <!-- SECTION: PARC CASERNEMENT -->
        <div class="section-title mt-5">
            <h4 style="font-size: 45px;"><i class="fas fa-building mr-2" style="font-size: 45px;"></i>Parc Casernement</h4>
        </div>

        <!-- Statistiques Pannes -->
        <div class="row stagger-animation">
            <div class="col-md-3 mb-3">
                <div class="card gradient-primary text-white">
                    <div class="card-body position-relative">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-tools fa-2x mr-3"></i>
                            <div>
                                <small class="d-block opacity-75" style="font-size: 25px;">Total Pannes</small>
                                <div class="number-display" style="font-size: 25px;">{{ $stats['totalPannes'] ?? 0 }}</div>
                            </div>
                        </div>
                        <hr class="bg-white opacity-50">
                        <div class="d-flex justify-content-between align-items-center">
                            <small><i class="fas fa-clock mr-1" style="font-size: 25px;"></i>En attente</small>
                            <span class="badge badge-light badge-modern" style="font-size: 25px;">{{ $stats['pannesEnAttente'] ?? 0 }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card gradient-warning text-white">
                    <div class="card-body position-relative">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-spinner fa-2x mr-3"></i>
                            <div>
                                <small class="d-block opacity-75" style="font-size: 25px;">En Cours</small>
                                <div class="number-display" style="font-size: 25px;">{{ $stats['pannesEnCours'] ?? 0 }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card gradient-success text-white">
                    <div class="card-body position-relative">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-check-circle fa-2x mr-3"></i>
                            <div>
                                <small class="d-block opacity-75" style="font-size: 25px;">Résolues</small>
                                <div class="number-display" style="font-size: 25px;">{{ $stats['pannesResolues'] ?? 0 }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card gradient-info text-white">
                    <div class="card-body position-relative">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-clipboard-list fa-2x mr-3"></i>
                            <div>
                                <small class="d-block opacity-75" style="font-size: 25px;">Total Besoins</small>
                                <div class="number-display" style="font-size: 25px;">{{ $stats['totalBesoinsCasernement'] ?? 0 }}</div>
                            </div>
                        </div>
                        <hr class="bg-white opacity-50">
                        <div class="d-flex justify-content-between align-items-center">
                            <small><i class="fas fa-check mr-1" style="font-size: 25px;"></i>Validés</small>
                            <span class="badge badge-light badge-modern" style="font-size: 25px;">{{ $stats['besoinsCasernementValides'] ?? 0 }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Détails Besoins Casernement -->
        <div class="row mt-3">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header gradient-success text-white">
                        <h6 class="mb-0 text-white" style="font-size: 15px;"><i class="fas fa-chart-bar mr-2 text-white" style="font-size: 15px;"></i>États de Besoins Casernement</h6>
                    </div>
                    <div class="card-body">
                        <div class="row text-center stagger-animation">
                            <div class="col-md-3 mb-3">
                                <div class="info-box" style="border-left-color: #56ab2f;">
                                    <div class="number-display text-success" style="font-size: 25px;">{{ $stats['totalBesoinsCasernement'] ?? 0 }}</div>
                                    <p class="mb-0"><small class="font-weight-bold" style="font-size: 25px;">Total Besoins</small></p>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="info-box" style="border-left-color: #f2994a; background: linear-gradient(135deg, rgba(242, 153, 74, 0.1) 0%, rgba(242, 201, 76, 0.1) 100%);">
                                    <div class="number-display text-warning" style="font-size: 25px;">{{ $stats['besoinsCasernementEnAttente'] ?? 0 }}</div>
                                    <p class="mb-0"><small class="font-weight-bold text-warning" style="font-size: 25px;">En Attente</small></p>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="info-box" style="border-left-color: #2193b0; background: linear-gradient(135deg, rgba(33, 147, 176, 0.1) 0%, rgba(109, 213, 237, 0.1) 100%);">
                                    <div class="number-display text-info" style="font-size: 25px;">{{ $stats['besoinsCasernementEnCours'] ?? 0 }}</div>
                                    <p class="mb-0"><small class="font-weight-bold text-info" style="font-size: 25px;">En Cours</small></p>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="info-box" style="border-left-color: #56ab2f; background: linear-gradient(135deg, rgba(86, 171, 47, 0.1) 0%, rgba(168, 224, 99, 0.1) 100%);">
                                    <div class="number-display text-success" style="font-size: 25px;">{{ $stats['besoinsCasernementValides'] ?? 0 }}</div>
                                    <p class="mb-0"><small class="font-weight-bold text-success" style="font-size: 25px;">Validés</small></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endcan

        <div class="row mt-5">

            <!-- COL 1 : BESOINS -->
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card h-100 animate-fade-in">
                    <div class="card-header gradient-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-clipboard-list mr-2"></i>Besoins & Demandes</h5>
                    </div>

                    <div class="card-body">

                        @can('Acceuil Parc Auto')
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div>
                                <i class="fas fa-car text-primary mr-2"></i>
                                <span class="font-weight-bold">Besoins Véhicules</span>
                            </div>
                            <span class="badge badge-primary badge-modern px-3 py-2">{{ $stats['totalBesoins'] ?? 0 }}</span>
                        </div>
                        @endcan

                        @can('Acceuil Parc Armement')
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div>
                                <i class="fas fa-shield-alt mr-2" style="color: #8B4513;"></i>
                                <span class="font-weight-bold">Besoins Armement</span>
                            </div>
                            <span class="badge badge-modern px-3 py-2" style="background-color: #8B4513; color: white;">{{ $stats['totalBesoinsArmement'] ?? 0 }}</span>
                        </div>
                        @endcan

                        @can('Acceuil Parc Informatique')
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div>
                                <i class="fas fa-laptop text-info mr-2"></i>
                                <span class="font-weight-bold">Besoins Informatiques</span>
                            </div>
                            <span class="badge badge-info badge-modern px-3 py-2">{{ $stats['totalBesoinsInformatiques'] ?? 0 }}</span>
                        </div>
                        @endcan

                        @can('Acceuil Transmission')
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div>
                                <i class="fas fa-broadcast-tower text-success mr-2"></i>
                                <span class="font-weight-bold">Besoins Transmission</span>
                            </div>
                            <span class="badge badge-success badge-modern px-3 py-2">{{ $transmission['totalBesoinsTransmission'] ?? 0 }}</span>
                        </div>
                        @endcan

                        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                            <div>
                                <i class="fas fa-file-invoice text-warning mr-2"></i>
                                <span class="font-weight-bold">Total Bons</span>
                            </div>
                            <span class="badge badge-warning badge-modern px-3 py-2">{{ $stats['totalBons'] ?? 0 }}</span>
                        </div>

                    </div>
                </div>
            </div>

            <!-- COL 2 : UTILISATEURS -->
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card h-100 animate-fade-in" style="animation-delay: 0.1s;">
                    <div class="card-header gradient-success text-white">
                        <h5 class="mb-0"><i class="fas fa-users mr-2"></i>Utilisateurs</h5>
                    </div>

                    <div class="card-body">

                        @can('Acceuil Utilisateur')
                        <div class="row text-center mb-4">
                            <div class="col-4">
                                <div class="info-box" style="border-left-color: #667eea;">
                                    <div class="number-display text-primary" style="font-size: 2rem;">{{ $totalUsers ?? 0 }}</div>
                                    <small class="text-muted font-weight-bold">Total</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="info-box" style="border-left-color: #56ab2f;">
                                    <div class="number-display text-success" style="font-size: 2rem;">{{ $totalActifs ?? 0 }}</div>
                                    <small class="text-muted font-weight-bold">Actifs</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="info-box" style="border-left-color: #8B4513;">
                                    <div class="number-display" style="font-size: 2rem; color: #8B4513;">{{ $totalInactifs ?? 0 }}</div>
                                    <small class="text-muted font-weight-bold">Inactifs</small>
                                </div>
                            </div>
                        </div>

                        <div class="text-center p-3 rounded" style="background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);">
                            <i class="fas fa-chart-line text-primary fa-2x mb-2"></i>
                            <h4 class="text-primary mb-0">{{ number_format($growth ?? 0, 1) }}%</h4>
                            <small class="text-muted">Croissance cette semaine</small>
                        </div>
                        @else
                        <div class="alert alert-secondary text-center mb-0">
                            <i class="fas fa-lock fa-3x mb-3"></i>
                            <p class="mb-0">Accès non autorisé</p>
                        </div>
                        @endcan

                    </div>
                </div>
            </div>

            <!-- COL 3 : MESSAGERIE -->
            <div class="col-xl-4 col-md-12 mb-4">
                <div class="card h-100 animate-fade-in" style="animation-delay: 0.2s;">
                    <div class="card-header gradient-info text-white">
                        <h5 class="mb-0"><i class="fas fa-envelope mr-2"></i>Messagerie</h5>
                    </div>

                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div>
                                <i class="fas fa-inbox text-primary mr-2"></i>
                                <span class="font-weight-bold">Total Messages</span>
                            </div>
                            <span class="badge badge-primary badge-modern px-3 py-2">{{ $messagerie['totalMessages'] ?? 0 }}</span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div>
                                <i class="fas fa-paper-plane text-success mr-2"></i>
                                <span class="font-weight-bold">Messages Envoyés</span>
                            </div>
                            <span class="badge badge-success badge-modern px-3 py-2">{{ $messagerie['messagesEnvoyes'] ?? 0 }}</span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div>
                                <i class="fas fa-envelope-open text-info mr-2"></i>
                                <span class="font-weight-bold">Messages Reçus</span>
                            </div>
                            <span class="badge badge-info badge-modern px-3 py-2">{{ $messagerie['messagesRecus'] ?? 0 }}</span>
                        </div>

                        @if(($messagerie['messagesNonLus'] ?? 0) > 0)
                            <div class="alert mb-0 text-center p-3 rounded" style="background: linear-gradient(135deg, rgba(242, 153, 74, 0.2) 0%, rgba(242, 201, 76, 0.2) 100%); border: 2px solid #f2994a;">
                                <i class="fas fa-envelope fa-2x text-warning mb-2"></i>
                                <h4 class="text-warning mb-0">{{ $messagerie['messagesNonLus'] }}</h4>
                                <small class="text-muted font-weight-bold">message(s) non lu(s)</small>
                            </div>
                        @else
                            <div class="alert mb-0 text-center p-3 rounded" style="background: linear-gradient(135deg, rgba(86, 171, 47, 0.2) 0%, rgba(168, 224, 99, 0.2) 100%); border: 2px solid #56ab2f;">
                                <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                                <p class="mb-0 text-success font-weight-bold">Aucun message non lu</p>
                            </div>
                        @endif

                    </div>
                </div>
            </div>

        </div>


        <!-- SECTION: BILAN DÉTAILLÉ DES ÉTATS DE BESOINS PAR STATUT -->
        <div class="section-title mt-5">
            <h4><i class="fas fa-tasks mr-2"></i>Bilan des États de Besoins par Statut</h4>
        </div>

        <div class="row stagger-animation">

            @canany(['Acceuil Trésorié', 'Acceuil Parc Auto'])
            <!-- Besoins Véhicules -->
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card" style="border-top: 5px solid #667eea;">
                    <div class="card-header gradient-primary text-white">
                        <h6 class="mb-0"><i class="fas fa-car mr-2"></i>Besoins Véhicules</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div><i class="fas fa-check-circle text-success mr-2"></i><span class="font-weight-bold">Validés</span></div>
                            <span class="badge badge-success badge-modern px-3 py-2">{{ $stats['besoinsVehiculesValides'] ?? 0 }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div><i class="fas fa-clock text-secondary mr-2"></i><span class="font-weight-bold">En attente</span></div>
                            <span class="badge badge-secondary badge-modern px-3 py-2">{{ $stats['besoinsVehiculesEnAttente'] ?? 0 }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div><i class="fas fa-spinner text-warning mr-2"></i><span class="font-weight-bold">En cours</span></div>
                            <span class="badge badge-warning badge-modern px-3 py-2">{{ $stats['besoinsVehiculesEnCours'] ?? 0 }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div><i class="fas fa-times-circle mr-2" style="color: #8B4513;"></i><span class="font-weight-bold">Rejetés</span></div>
                            <span class="badge badge-modern px-3 py-2" style="background-color: #8B4513; color: white;">{{ $stats['besoinsVehiculesRejetes'] ?? 0 }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @endcanany

            @canany(['Acceuil Trésorié', 'Acceuil Parc Armement'])
            <!-- Besoins Armement -->
            <div class="col-xl-4 col-md-6">
                <div class="card" style="border-color: #8B4513; border-width: 1px; border-style: solid;">
                    <div class="card-header text-white" style="background-color: #8B4513;">
                        <h6 class="mb-0"><i class="fas fa-gun"></i> Besoins Armement</h6>
                    </div>
                    <div class="card-body">
                        <div class="row mb-2 border-bottom pb-2">
                            <div class="col-8">
                                <i class="fas fa-check-circle text-success"></i> Validés
                            </div>
                            <div class="col-4 text-right">
                                <span class="badge badge-success">{{ $stats['besoinsArmementValides'] ?? 0 }}</span>
                            </div>
                        </div>
                        <div class="row mb-2 border-bottom pb-2">
                            <div class="col-8">
                                <i class="fas fa-clock text-secondary"></i> En attente
                            </div>
                            <div class="col-4 text-right">
                                <span class="badge badge-secondary">{{ $stats['besoinsArmementEnAttente'] ?? 0 }}</span>
                            </div>
                        </div>
                        <div class="row mb-2 border-bottom pb-2">
                            <div class="col-8">
                                <i class="fas fa-spinner text-warning"></i> En cours
                            </div>
                            <div class="col-4 text-right">
                                <span class="badge badge-warning">{{ $stats['besoinsArmementEnCours'] ?? 0 }}</span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-8">
                                <i class="fas fa-times-circle" style="color: #8B4513;"></i> Rejetés
                            </div>
                            <div class="col-4 text-right">
                                <span class="badge" style="background-color: #8B4513; color: white;">{{ $stats['besoinsArmementRejetes'] ?? 0 }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endcanany

            @canany(['Acceuil Trésorié', 'Acceuil Parc Informatique'])
            <!-- Besoins Informatiques -->
            <div class="col-xl-4 col-md-6">
                <div class="card border-info">
                    <div class="card-header bg-info text-white">
                        <h6 class="mb-0"><i class="fas fa-laptop"></i> Besoins Informatiques</h6>
                    </div>
                    <div class="card-body">
                        <div class="row mb-2 border-bottom pb-2">
                            <div class="col-8">
                                <i class="fas fa-check-circle text-success"></i> Validés
                            </div>
                            <div class="col-4 text-right">
                                <span class="badge badge-success">{{ $stats['besoinsInformatiquesValides'] ?? 0 }}</span>
                            </div>
                        </div>
                        <div class="row mb-2 border-bottom pb-2">
                            <div class="col-8">
                                <i class="fas fa-clock text-secondary"></i> En attente
                            </div>
                            <div class="col-4 text-right">
                                <span class="badge badge-secondary">{{ $stats['besoinsInformatiquesEnAttente'] ?? 0 }}</span>
                            </div>
                        </div>
                        <div class="row mb-2 border-bottom pb-2">
                            <div class="col-8">
                                <i class="fas fa-spinner text-warning"></i> En cours
                            </div>
                            <div class="col-4 text-right">
                                <span class="badge badge-warning">{{ $stats['besoinsInformatiquesEnCours'] ?? 0 }}</span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-8">
                                <i class="fas fa-times-circle" style="color: #8B4513;"></i> Rejetés
                            </div>
                            <div class="col-4 text-right">
                                <span class="badge" style="background-color: #8B4513; color: white;">{{ $stats['besoinsInformatiquesRejetes'] ?? 0 }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endcanany

            @canany(['Acceuil Trésorié', 'Acceuil Transmission'])
            <!-- Besoins Transmission -->
            <div class="col-xl-4 col-md-6">
                <div class="card border-success">
                    <div class="card-header bg-success text-white">
                        <h6 class="mb-0"><i class="fas fa-broadcast-tower"></i> Besoins Transmission</h6>
                    </div>
                    <div class="card-body">
                        <div class="row mb-2 border-bottom pb-2">
                            <div class="col-8">
                                <i class="fas fa-check-circle text-success"></i> Validés
                            </div>
                            <div class="col-4 text-right">
                                <span class="badge badge-success">{{ $transmission['besoinsTransmissionValides'] ?? 0 }}</span>
                            </div>
                        </div>
                        <div class="row mb-2 border-bottom pb-2">
                            <div class="col-8">
                                <i class="fas fa-clock text-secondary"></i> En attente
                            </div>
                            <div class="col-4 text-right">
                                <span class="badge badge-secondary">{{ $transmission['besoinsTransmissionEnAttente'] ?? 0 }}</span>
                            </div>
                        </div>
                        <div class="row mb-2 border-bottom pb-2">
                            <div class="col-8">
                                <i class="fas fa-spinner text-warning"></i> En cours
                            </div>
                            <div class="col-4 text-right">
                                <span class="badge badge-warning">{{ $transmission['besoinsTransmissionEnCours'] ?? 0 }}</span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-8">
                                <i class="fas fa-times-circle" style="color: #8B4513;"></i> Rejetés
                            </div>
                            <div class="col-4 text-right">
                                <span class="badge" style="background-color: #8B4513; color: white;">{{ $transmission['besoinsTransmissionRejetes'] ?? 0 }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endcanany

            @canany(['Acceuil Trésorié', 'Gestion Parc Casernement'])
            <!-- Besoins Casernement -->
            <div class="col-xl-4 col-md-6">
                <div class="card border-warning">
                    <div class="card-header bg-warning text-white">
                        <h6 class="mb-0"><i class="fas fa-building"></i> Besoins Casernement</h6>
                    </div>
                    <div class="card-body">
                        <div class="row mb-2 border-bottom pb-2">
                            <div class="col-8">
                                <i class="fas fa-check-circle text-success"></i> Validés
                            </div>
                            <div class="col-4 text-right">
                                <span class="badge badge-success">{{ $stats['besoinsCasernementValides'] ?? 0 }}</span>
                            </div>
                        </div>
                        <div class="row mb-2 border-bottom pb-2">
                            <div class="col-8">
                                <i class="fas fa-clock text-secondary"></i> En attente
                            </div>
                            <div class="col-4 text-right">
                                <span class="badge badge-secondary">{{ $stats['besoinsCasernementEnAttente'] ?? 0 }}</span>
                            </div>
                        </div>
                        <div class="row mb-2 border-bottom pb-2">
                            <div class="col-8">
                                <i class="fas fa-spinner text-warning"></i> En cours
                            </div>
                            <div class="col-4 text-right">
                                <span class="badge badge-warning">{{ $stats['besoinsCasernementEnCours'] ?? 0 }}</span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-8">
                                <i class="fas fa-times-circle" style="color: #8B4513;"></i> Rejetés
                            </div>
                            <div class="col-4 text-right">
                                <span class="badge" style="background-color: #8B4513; color: white;">{{ $stats['besoinsCasernementRejetes'] ?? 0 }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endcanany

        </div>

        @can('Acceuil Trésorié')
        <!-- SECTION: TABLEAU ÉTATS BESOINS PAR MOIS -->
        <div class="row mt-3">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-table"></i> États des Besoins par Mois</h5>
                        @can('Gestion Clôture Exercice')
                        <a href="{{ route('cloture-annee.index') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-lock"></i> Clôture d'Année
                        </a>
                        @endcan
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-sm">
                                <thead class="thead-dark">
                                    <tr>
                                        <th class="text-center" style="min-width: 120px;">Mois</th>
                                        <th class="text-center" colspan="2">Véhicules</th>
                                        <th class="text-center" colspan="2">Casernement</th>
                                        <th class="text-center" colspan="2">Armement</th>
                                        <th class="text-center" colspan="2">Informatiques</th>
                                        <th class="text-center" colspan="2">Transmission</th>
                                    </tr>
                                    <tr class="bg-light">
                                        <th></th>
                                        <th class="text-center" style="min-width: 70px;">Nb</th>
                                        <th class="text-center" style="min-width: 110px;">Montant</th>
                                        <th class="text-center" style="min-width: 70px;">Nb</th>
                                        <th class="text-center" style="min-width: 110px;">Montant</th>
                                        <th class="text-center" style="min-width: 70px;">Nb</th>
                                        <th class="text-center" style="min-width: 110px;">Montant</th>
                                        <th class="text-center" style="min-width: 70px;">Nb</th>
                                        <th class="text-center" style="min-width: 110px;">Montant</th>
                                        <th class="text-center" style="min-width: 70px;">Nb</th>
                                        <th class="text-center" style="min-width: 110px;">Montant</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $statesArray = isset($states) ? $states->keyBy('mois') : collect();
                                        $casernementArray = isset($stateCasernements) ? $stateCasernements->keyBy('mois') : collect();
                                        $armementArray = isset($stateArmemas) ? $stateArmemas->keyBy('mois') : collect();
                                        $informatiqueArray = isset($stateInformatiques) ? $stateInformatiques->keyBy('mois') : collect();
                                        $transmissionArray = isset($stateTransmissions) ? $stateTransmissions->keyBy('mois') : collect();
                                        $allMonths = $statesArray->keys()->merge($casernementArray->keys())->merge($armementArray->keys())->merge($informatiqueArray->keys())->merge($transmissionArray->keys())->unique()->sort()->reverse();
                                    @endphp

                                    @forelse($allMonths as $mois)
                                    <tr>
                                        <td class="font-weight-bold">
                                            {{ \Carbon\Carbon::parse($mois . '-01')->locale('fr')->isoFormat('MMMM YYYY') }}
                                        </td>
                                        <td class="text-center">
                                            @if($statesArray->has($mois))
                                                <span class="badge badge-primary">
                                                    {{ $statesArray[$mois]->designations ?? 0 }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            @if($statesArray->has($mois))
                                                <strong class="text-primary">
                                                    {{ number_format($statesArray[$mois]->montant_total ?? 0, 0, ',', ' ') }}
                                                </strong>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($casernementArray->has($mois))
                                                <span class="badge badge-warning">
                                                    {{ $casernementArray[$mois]->designations ?? 0 }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            @if($casernementArray->has($mois))
                                                <strong class="text-warning">
                                                    {{ number_format($casernementArray[$mois]->montant_total ?? 0, 0, ',', ' ') }}
                                                </strong>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($armementArray->has($mois))
                                                <span class="badge" style="background-color: #8B4513; color: white;">
                                                    {{ $armementArray[$mois]->designations ?? 0 }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            @if($armementArray->has($mois))
                                                <strong style="color: #8B4513;">
                                                    {{ number_format($armementArray[$mois]->montant_total ?? 0, 0, ',', ' ') }}
                                                </strong>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($informatiqueArray->has($mois))
                                                <span class="badge badge-info">
                                                    {{ $informatiqueArray[$mois]->designations ?? 0 }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            @if($informatiqueArray->has($mois))
                                                <strong class="text-info">
                                                    {{ number_format($informatiqueArray[$mois]->montant_total ?? 0, 0, ',', ' ') }}
                                                </strong>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($transmissionArray->has($mois))
                                                <span class="badge badge-success">
                                                    {{ $transmissionArray[$mois]->designations ?? 0 }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            @if($transmissionArray->has($mois))
                                                <strong class="text-success">
                                                    {{ number_format($transmissionArray[$mois]->montant_total ?? 0, 0, ',', ' ') }}
                                                </strong>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="11" class="text-center text-muted">
                                            <i class="fas fa-info-circle"></i> Aucune donnée disponible
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                                @if($allMonths->count() > 0)
                                <tfoot class="bg-light font-weight-bold">
                                    <tr>
                                        <td>TOTAL</td>
                                        <td class="text-center">
                                            <span class="badge badge-primary">
                                                {{ $statesArray->sum('designations') }}
                                            </span>
                                        </td>
                                        <td class="text-right text-primary">
                                            {{ number_format($statesArray->sum('montant_total'), 0, ',', ' ') }}
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-warning">
                                                {{ $casernementArray->sum('designations') }}
                                            </span>
                                        </td>
                                        <td class="text-right text-warning">
                                            {{ number_format($casernementArray->sum('montant_total'), 0, ',', ' ') }}
                                        </td>
                                        <td class="text-center">
                                            <span class="badge" style="background-color: #8B4513; color: white;">
                                                {{ $armementArray->sum('designations') }}
                                            </span>
                                        </td>
                                        <td class="text-right" style="color: #8B4513;">
                                            {{ number_format($armementArray->sum('montant_total'), 0, ',', ' ') }}
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-info">
                                                {{ $informatiqueArray->sum('designations') }}
                                            </span>
                                        </td>
                                        <td class="text-right text-info">
                                            {{ number_format($informatiqueArray->sum('montant_total'), 0, ',', ' ') }}
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-success">
                                                {{ $transmissionArray->sum('designations') }}
                                            </span>
                                        </td>
                                        <td class="text-right text-success">
                                            {{ number_format($transmissionArray->sum('montant_total'), 0, ',', ' ') }}
                                        </td>
                                    </tr>
                                </tfoot>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endcan

        <!-- SECTION: ÉVOLUTIONS MENSUELLES -->
        <div class="row mt-3">
            @can('Acceuil Parc Auto')
            <div class="col-xl-6">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-chart-bar"></i> Évolution Besoins Véhicules (6 mois)</h5>
                    </div>
                    <div class="card-body">
                        @if(isset($states) && $states->count() > 0)
                            @foreach($states as $state)
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <span>{{ \Carbon\Carbon::parse($state->mois . '-01')->format('M Y') }}</span>
                                    <strong>{{ number_format($state->montant_total ?? 0, 0, ',', ' ') }} FCFA</strong>
                                </div>
                                <div class="progress" style="height: 20px;">
                                    @php
                                        $percentage = $maxMontant > 0 ? ($state->montant_total / $maxMontant) * 100 : 0;
                                    @endphp
                                    <div class="progress-bar bg-primary" role="progressbar"
                                         style="width: {{ $percentage }}%">
                                        {{ number_format($percentage, 0) }}%
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <p class="text-muted text-center">Aucune donnée disponible</p>
                        @endif
                    </div>
                </div>
            </div>
            @endcan

            @can('Acceuil Parc Armement')
            <div class="col-xl-6">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-chart-bar"></i> Évolution Besoins Armement (6 mois)</h5>
                    </div>
                    <div class="card-body">
                        @if(isset($stateArmemas) && $stateArmemas->count() > 0)
                            @foreach($stateArmemas as $state)
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <span>{{ \Carbon\Carbon::parse($state->mois . '-01')->format('M Y') }}</span>
                                    <strong>{{ number_format($state->montant_total ?? 0, 0, ',', ' ') }} FCFA</strong>
                                </div>
                                <div class="progress" style="height: 20px;">
                                    @php
                                        $percentage = $maxMontantArmement > 0 ? ($state->montant_total / $maxMontantArmement) * 100 : 0;
                                    @endphp
                                    <div class="progress-bar" role="progressbar" style="background-color: #8B4513;"
                                         style="width: {{ $percentage }}%">
                                        {{ number_format($percentage, 0) }}%
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <p class="text-muted text-center">Aucune donnée disponible</p>
                        @endif
                    </div>
                </div>
            </div>
            @endcan

            @can('Acceuil Parc Informatique')
        <!-- SECTION: ÉVOLUTION BESOINS INFORMATIQUES -->
            <div class="col-xl-6">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-chart-bar"></i> Évolution Besoins Informatiques (6 mois)</h5>
                    </div>
                    <div class="card-body">
                        @if(isset($stateInformatiques) && $stateInformatiques->count() > 0)
                            @foreach($stateInformatiques as $state)
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <span>{{ \Carbon\Carbon::parse($state->mois . '-01')->format('M Y') }}</span>
                                    <strong>{{ number_format($state->montant_total ?? 0, 0, ',', ' ') }} FCFA</strong>
                                </div>
                                <div class="progress" style="height: 20px;">
                                    @php
                                        $percentage = $maxMontantInformatique > 0 ? ($state->montant_total / $maxMontantInformatique) * 100 : 0;
                                    @endphp
                                    <div class="progress-bar bg-info" role="progressbar"
                                         style="width: {{ $percentage }}%">
                                        {{ number_format($percentage, 0) }}%
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <p class="text-muted text-center">Aucune donnée disponible</p>
                        @endif
                    </div>
                </div>
            </div>
            @endcan

            @can('Acceuil Transmission')
        <!-- SECTION: ÉVOLUTION BESOINS TRANSMISSION -->
            <div class="col-xl-6">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-chart-bar"></i> Évolution Besoins Transmission (6 mois)</h5>
                    </div>
                    <div class="card-body">
                        @if(isset($stateTransmissions) && $stateTransmissions->count() > 0)
                            @foreach($stateTransmissions as $state)
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <span>{{ \Carbon\Carbon::parse($state->mois . '-01')->format('M Y') }}</span>
                                    <strong>{{ number_format($state->montant_total ?? 0, 0, ',', ' ') }} FCFA</strong>
                                </div>
                                <div class="progress" style="height: 20px;">
                                    @php
                                        $percentage = $maxMontantTransmission > 0 ? ($state->montant_total / $maxMontantTransmission) * 100 : 0;
                                    @endphp
                                    <div class="progress-bar bg-success" role="progressbar"
                                         style="width: {{ $percentage }}%">
                                        {{ number_format($percentage, 0) }}%
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <p class="text-muted text-center">Aucune donnée disponible</p>
                        @endif
                    </div>
                </div>
            </div>
            @endcan
        </div>

        @can('Acceuil Utilisateur')
        <!-- SECTION: DERNIÈRES CONNEXIONS -->
        <div class="row mt-3 mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-history"></i> Dernières Connexions (Cette semaine)</h5>
                    </div>
                    <div class="card-body">
                        @if(isset($logins) && $logins->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Utilisateur</th>
                                            <th>Service</th>
                                            <th>Date/Heure</th>
                                            <th>Il y a</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($logins as $login)
                                        <tr>
                                            <td>
                                                <strong>{{ $login->user->prename ?? '' }} {{ $login->user->name ?? '' }}</strong>
                                            </td>
                                            <td>{{ $login->user->services->libelle ?? 'N/A' }}</td>
                                            <td>{{ \Carbon\Carbon::parse($login->logged_in_at)->format('d/m/Y H:i') }}</td>
                                            <td>
                                                <span class="badge badge-info">
                                                    {{ \Carbon\Carbon::parse($login->logged_in_at)->diffForHumans() }}
                                                </span>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-3">
                                {{ $logins->links() }}
                            </div>
                        @else
                            <p class="text-muted text-center">Aucune connexion cette semaine</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endcan
@endsection
