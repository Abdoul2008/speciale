<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrap();
        Carbon::setLocale('fr');
        // Schema::defaultStringLength(191);

        // Partager le nombre de besoins en attente pour le CDU
        view()->composer('layouts.sidebar', function ($view) {
            $besoinsEnAttente = 0;
            $besoinsValidesTresorier = 0;

            if (auth()->check()) {
                // Compter les besoins auto non validés ET non vus par le CDU
                $besoinsAuto = \App\Models\Besoin::whereNotIn('statut', ['valide', 'validé'])
                    ->where('vu_cdu', false)
                    ->count();

                // Compter les besoins armement non validés ET non vus par le CDU
                $besoinsArmement = \App\Models\EtatbesoinArmema::whereNotIn('etat', ['valide', 'validé'])
                    ->where('vu_cdu', false)
                    ->count();

                // Compter les besoins informatique non validés ET non vus par le CDU
                $besoinsInfo = \App\Models\BesoinInformatique::whereNotIn('statut', ['valide', 'validé'])
                    ->where('vu_cdu', false)
                    ->count();

                // Compter les besoins transmission non validés ET non vus par le CDU
                $besoinsTransmission = \App\Models\BesoinTransmission::whereNotIn('statut', ['valide', 'validé'])
                    ->where('vu_cdu', false)
                    ->count();

                $besoinsEnAttente = $besoinsAuto + $besoinsArmement + $besoinsInfo + $besoinsTransmission;

                // Compter les besoins validés pour le Trésorier (non encore payés)
                $besoinsAutoValides = \App\Models\Besoin::whereIn('statut', ['valide', 'validé'])
                    ->where('paiement_valide', false)
                    ->count();

                $besoinsArmementValides = \App\Models\EtatbesoinArmema::whereIn('etat', ['valide', 'validé'])
                    ->where('paiement_valide', false)
                    ->count();

                $besoinsInfoValides = \App\Models\BesoinInformatique::whereIn('statut', ['valide', 'validé'])
                    ->where('paiement_valide', false)
                    ->count();

                $besoinsTransmissionValides = \App\Models\BesoinTransmission::whereIn('statut', ['valide', 'validé'])
                    ->where('paiement_valide', false)
                    ->count();

                $besoinsValidesTresorier = $besoinsAutoValides + $besoinsArmementValides + $besoinsInfoValides + $besoinsTransmissionValides;
            }

            $view->with('besoinsEnAttenteCDU', $besoinsEnAttente);
            $view->with('besoinsValidesTresorier', $besoinsValidesTresorier);
        });
    }
}
