<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Panne extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code_panne',
        'service_id',
        'user_id',
        'type_panne',
        'materiel_concerne',
        'description_panne',
        'niveau_urgence',
        'statut',
        'date_declaration',
        'date_constat',
        'date_resolution',
        'diagnostic',
        'solution_appliquee',
        'observations',
        'cout_reel',
        'photos',
        'documents',
    ];

    protected $casts = [
        'date_declaration' => 'datetime',
        'date_constat' => 'datetime',
        'date_resolution' => 'datetime',
        'photos' => 'array',
        'documents' => 'array',
        'cout_reel' => 'decimal:2',
    ];

    /**
     * Relations
     */
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function besoins()
    {
        return $this->hasMany(Besoin::class);
    }

    /**
     * Accesseurs et Mutateurs
     */
    public function getStatutBadgeAttribute()
    {
        $badges = [
            'declaree' => '<span class="badge bg-info">Déclarée</span>',
            'en_analyse' => '<span class="badge bg-warning">En analyse</span>',
            'besoin_cree' => '<span class="badge bg-primary">Besoin créé</span>',
            'en_attente_appro' => '<span class="badge bg-secondary">En attente d\'appro</span>',
            'en_reparation' => '<span class="badge bg-warning">En réparation</span>',
            'resolue' => '<span class="badge bg-success">Résolue</span>',
            'cloturee' => '<span class="badge bg-dark">Clôturée</span>',
        ];

        return $badges[$this->statut] ?? '<span class="badge bg-secondary">Non défini</span>';
    }

    public function getUrgenceBadgeAttribute()
    {
        $badges = [
            'faible' => '<span class="badge bg-success">Faible</span>',
            'moyen' => '<span class="badge bg-info">Moyen</span>',
            'urgent' => '<span class="badge bg-warning">Urgent</span>',
            'critique' => '<span class="badge bg-danger">Critique</span>',
        ];

        return $badges[$this->niveau_urgence] ?? '<span class="badge bg-secondary">Non défini</span>';
    }

    public function getTypePanneLibelleAttribute()
    {
        $types = [
            'electricite' => 'Électricité',
            'plomberie' => 'Plomberie',
            'infrastructure' => 'Infrastructure',
            'batiment' => 'Bâtiment',
            'menuiserie' => 'Menuiserie',
            'climatisation' => 'Climatisation',
            'equipement' => 'Équipement',
            'autre' => 'Autre',
        ];

        return $types[$this->type_panne] ?? 'Non défini';
    }

    /**
     * Scopes
     */
    public function scopeDeclarees($query)
    {
        return $query->where('statut', 'declaree');
    }

    public function scopeEnCours($query)
    {
        return $query->whereIn('statut', ['en_analyse', 'besoin_cree', 'en_attente_appro', 'en_reparation']);
    }

    public function scopeResolues($query)
    {
        return $query->whereIn('statut', ['resolue', 'cloturee']);
    }

    public function scopeUrgentes($query)
    {
        return $query->whereIn('niveau_urgence', ['urgent', 'critique']);
    }

    public function scopeParService($query, $serviceId)
    {
        return $query->where('service_id', $serviceId);
    }

    /**
     * Méthodes métier
     */
    public static function genererCodePanne()
    {
        $annee = date('Y');
        $dernier = static::whereYear('created_at', $annee)
            ->orderBy('id', 'desc')
            ->first();

        $numero = $dernier ? intval(substr($dernier->code_panne, -4)) + 1 : 1;

        return sprintf('PAN-%s-%04d', $annee, $numero);
    }

    public function estResolue()
    {
        return in_array($this->statut, ['resolue', 'cloturee']);
    }

    public function estUrgente()
    {
        return in_array($this->niveau_urgence, ['urgent', 'critique']);
    }

    public function peutCreerBesoin()
    {
        return in_array($this->statut, ['declaree', 'en_analyse']) && $this->besoins()->count() === 0;
    }

    public function dureeDepuisDeclaration()
    {
        $fin = $this->date_resolution ?? now();
        return $this->date_declaration->diffInDays($fin);
    }
}
