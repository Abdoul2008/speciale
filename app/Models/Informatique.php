<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Informatique extends Model
{
    use HasFactory;
        protected $fillable = [
        'numero_serie',
        'designation',
        'dateinfo',
        'tailecran',
        'modelecran',
        'etat',
        'photoinfo',
        'type_info_id',
        'service_id',
        'couleur',
        'provenance',
        'user_id',
        'observation'
    ];

    public function typeinfo()
    {
        return $this->belongsTo(TypeInfo::class, 'type_info_id');
    }
            public function users()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
        public function services()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }
}
