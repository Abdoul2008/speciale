<?php

namespace Database\Factories;

use App\Models\ClotureAnnee;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ClotureAnnee>
 */
class ClotureAnneeFactory extends Factory
{
    protected $model = ClotureAnnee::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $annee = $this->faker->numberBetween(2020, 2025);
        
        return [
            'annee' => $annee,
            'date_cloture' => $this->faker->dateTimeBetween($annee . '-12-01', $annee . '-12-31'),
            'cloture_par' => User::factory(),
            'stats_vehicules' => [
                'total_nombre' => $this->faker->numberBetween(0, 100),
                'total_montant' => $this->faker->numberBetween(0, 500000000),
            ],
            'stats_armement' => [
                'total_nombre' => $this->faker->numberBetween(0, 80),
                'total_montant' => $this->faker->numberBetween(0, 300000000),
            ],
            'stats_informatique' => [
                'total_nombre' => $this->faker->numberBetween(0, 60),
                'total_montant' => $this->faker->numberBetween(0, 200000000),
            ],
            'stats_transmission' => [
                'total_nombre' => $this->faker->numberBetween(0, 40),
                'total_montant' => $this->faker->numberBetween(0, 150000000),
            ],
            'besoins_mensuels' => [
                'vehicules' => $this->generateMonthlyData($annee),
                'armement' => $this->generateMonthlyData($annee),
                'informatique' => $this->generateMonthlyData($annee),
                'transmission' => $this->generateMonthlyData($annee),
            ],
            'commentaire' => $this->faker->optional()->sentence(),
        ];
    }

    /**
     * Générer des données mensuelles aléatoires
     */
    private function generateMonthlyData($annee): array
    {
        $data = [];
        $nombreMois = $this->faker->numberBetween(6, 12);
        
        for ($i = 0; $i < $nombreMois; $i++) {
            $mois = $this->faker->numberBetween(1, 12);
            $moisFormat = sprintf('%04d-%02d', $annee, $mois);
            
            // Éviter les doublons de mois
            if (!isset($data[$moisFormat])) {
                $data[] = [
                    'mois' => $moisFormat,
                    'nombre' => $this->faker->numberBetween(1, 15),
                    'montant' => $this->faker->numberBetween(1000000, 50000000),
                ];
            }
        }
        
        return $data;
    }

    /**
     * Créer une clôture avec des statistiques élevées
     */
    public function withHighStats(): static
    {
        return $this->state(fn (array $attributes) => [
            'stats_vehicules' => [
                'total_nombre' => $this->faker->numberBetween(80, 150),
                'total_montant' => $this->faker->numberBetween(400000000, 800000000),
            ],
            'stats_armement' => [
                'total_nombre' => $this->faker->numberBetween(60, 120),
                'total_montant' => $this->faker->numberBetween(300000000, 600000000),
            ],
            'stats_informatique' => [
                'total_nombre' => $this->faker->numberBetween(50, 100),
                'total_montant' => $this->faker->numberBetween(200000000, 400000000),
            ],
            'stats_transmission' => [
                'total_nombre' => $this->faker->numberBetween(30, 80),
                'total_montant' => $this->faker->numberBetween(150000000, 300000000),
            ],
        ]);
    }

    /**
     * Créer une clôture sans activité
     */
    public function withNoActivity(): static
    {
        return $this->state(fn (array $attributes) => [
            'stats_vehicules' => [
                'total_nombre' => 0,
                'total_montant' => 0,
            ],
            'stats_armement' => [
                'total_nombre' => 0,
                'total_montant' => 0,
            ],
            'stats_informatique' => [
                'total_nombre' => 0,
                'total_montant' => 0,
            ],
            'stats_transmission' => [
                'total_nombre' => 0,
                'total_montant' => 0,
            ],
            'besoins_mensuels' => [
                'vehicules' => [],
                'armement' => [],
                'informatique' => [],
                'transmission' => [],
            ],
        ]);
    }

    /**
     * Créer une clôture pour une année spécifique
     */
    public function forYear(int $year): static
    {
        return $this->state(fn (array $attributes) => [
            'annee' => $year,
            'date_cloture' => $this->faker->dateTimeBetween($year . '-12-01', $year . '-12-31'),
        ]);
    }
}
