<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApprovisionChargeur extends Model
{
    use HasFactory;

        protected $fillable=[
        'chargeur_id',
        'date_approv',
        'quant_approv',
        'obs_approv',
        'created_by',
    ];

        public function chargeur()
    {
        return $this->belongsTo(Chargeur::class, 'chargeur_id');
    }
        public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
