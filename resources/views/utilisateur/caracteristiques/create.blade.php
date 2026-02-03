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
            <div id="error-message" class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="card-title m-0">Ajouter les Caractéristiques d'un Matériel</div>
                            <a href="{{ route('utilisateur.caracteristiques.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Retour
                            </a>
                        </div>
                        <hr>

                        <form action="{{ route('utilisateur.caracteristiques.store') }}" method="POST">
                            @csrf

                            <div class="row">
                                <!-- Colonne gauche -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="informatique_id">
                                            Matériel Informatique <span class="text-danger">*</span>
                                        </label>
                                        <select name="informatique_id" id="informatique_id" class="form-control selectpicker" data-live-search="true" required>
                                            <option value="">-- Sélectionnez un matériel --</option>
                                            @foreach ($informatiques as $info)
                                                <option value="{{ $info->id }}" {{ old('informatique_id') == $info->id ? 'selected' : '' }}>
                                                    {{ $info->type ?? 'N/A' }} - {{ $info->marque ?? '' }} - {{ $info->designation ?? '' }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="form-text text-muted">
                                            <i class="fas fa-info-circle"></i> Sélectionnez le matériel pour lequel vous voulez renseigner les caractéristiques
                                        </small>
                                        @error('informatique_id')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="processeur">
                                            <i class="fas fa-microchip"></i> Processeur
                                        </label>
                                        <input type="text" name="processeur" id="processeur"
                                               value="{{ old('processeur') }}"
                                               class="form-control" placeholder="Ex: Intel Core i7-1165G7">
                                        @error('processeur')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="ram">
                                            <i class="fas fa-memory"></i> RAM
                                        </label>
                                        <input type="text" name="ram" id="ram"
                                               value="{{ old('ram') }}"
                                               class="form-control" placeholder="Ex: 16 GO DDR4">
                                        @error('ram')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="disque">
                                            <i class="fas fa-hdd"></i> Disque Dur / SSD
                                        </label>
                                        <input type="text" name="disque" id="disque"
                                               value="{{ old('disque') }}"
                                               class="form-control" placeholder="Ex: SSD 512 GO NVMe">
                                        @error('disque')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>

                                <!-- Colonne droite -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="taille_ecran">
                                            <i class="fas fa-desktop"></i> Taille Écran
                                        </label>
                                        <input type="text" name="taille_ecran" id="taille_ecran"
                                               value="{{ old('taille_ecran') }}"
                                               class="form-control" placeholder="Ex: 15.6 pouces Full HD">
                                        @error('taille_ecran')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="systeme">
                                            <i class="fab fa-windows"></i> Système d'Exploitation
                                        </label>
                                        <input type="text" name="systeme" id="systeme"
                                               value="{{ old('systeme') }}"
                                               class="form-control" placeholder="Ex: Windows 11 Pro">
                                        @error('systeme')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="autres_details">
                                            <i class="fas fa-clipboard-list"></i> Autres Détails
                                        </label>
                                        <textarea name="autres_details" id="autres_details" rows="6"
                                                  class="form-control" placeholder="Carte graphique, ports, connectivité, etc.">{{ old('autres_details') }}</textarea>
                                        <small class="form-text text-muted">
                                            Exemples: Carte graphique NVIDIA, USB-C, Bluetooth 5.0, WiFi 6, etc.
                                        </small>
                                        @error('autres_details')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                            </div>

                            <hr>
                            <div class="text-center">
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="fas fa-save"></i> Enregistrer les Caractéristiques
                                </button>
                                <a href="{{ route('utilisateur.caracteristiques.index') }}" class="btn btn-secondary btn-lg">
                                    <i class="fas fa-times"></i> Annuler
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    'use strict';

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initScript);
    } else {
        initScript();
    }

    function initScript() {
        // Initialiser selectpicker
        if (window.jQuery && typeof $('.selectpicker').selectpicker === 'function') {
            $('.selectpicker').selectpicker();
        }

        // Auto-hide messages
        setTimeout(function() {
            const successMsg = document.getElementById('success-message');
            const errorMsg = document.getElementById('error-message');
            if (successMsg) successMsg.style.display = 'none';
            if (errorMsg) errorMsg.style.display = 'none';
        }, 5000);
    }
})();
</script>

@endsection
