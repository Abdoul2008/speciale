<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApprovisionAccessoire extends Model
{
    use HasFactory;

    protected $table = 'approvision_accessoires';

    protected $fillable = [
        'accessoire_id',
        'date_approve',
        'quant_approve',
        'obs_approve',
        'created_by',
    ];

    public function accessoire()
    {
        return $this->belongsTo(Accessoire::class, 'accessoire_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
