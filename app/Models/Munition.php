<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Munition extends Model
{
    use HasFactory;

    //   protected $table = 'munitions';

        protected $fillable = [
        'cat_munition',
        'lot_fabrication',
        'calibre_id',
        'marquearme_id',
        'service_id',
        'observe_numition',
        'date_peremption',
        'quant_munition',
        'autre',
        'created_by',
        'updated_by',
    ];

    /**
     * Relation avec le calibre.
     */

     public function service()
    {
        return $this->belongsTo(Service::class);
    }
    public function calibre()
    {
        return $this->belongsTo(Calibre::class);
    }

    /**
     * Relation avec la marque d'arme.
     */
    public function marquearme()
    {
        return $this->belongsTo(Marquearme::class);
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
    public function munitionComptes()
    {
        return $this->hasMany(MunitionCompte::class, 'munition_id');
    }

    public function approvisionmunition()
    {
        return $this->hasMany(ApprovisionMunition::class);
    }

    public static function getComptes($id)
    {
        return static::with('munitionComptes')->find($id)?->munitionComptes ?? collect([]);
    }

        public function reintegrations()
    {
        return $this->hasMany(ReintegrerMunition::class);
    }

    public function categorie()
    {
        return $this->belongsTo(
            CategorieMunition::class,
            'cat_munition', // clé étrangère dans munitions
            'id'            // clé primaire dans categorie_munitions
        );
    }
    public function calibrecat()
    {
        return $this->belongsTo(
            CallibreCat::class,
            'calibre_id', // clé étrangère dans munitions
            'id'            // clé primaire dans categorie_munitions
        );
    }
}
