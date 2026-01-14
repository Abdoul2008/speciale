<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MunitionCompte extends Model
{
    use HasFactory;
      protected $table = 'munition_comptes';

            protected $fillable = [
        'munition_id',
        'cat_nom',
        'nombre',
    ];

        public function munition()
    {
        return $this->belongsTo(Munition::class);
    }
}
