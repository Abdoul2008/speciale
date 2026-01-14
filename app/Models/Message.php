<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Message extends Model
{
    use HasFactory;
     protected $fillable = [
        'expediteur_id',
        'destinataire_id',
        'sujet',
        'contenu',
        'attachment_path',
        'attachment_name',
    ];
    protected $casts = ['lu_at' => 'datetime'];


    public function expediteur()
    {
        return $this->belongsTo(User::class, 'expediteur_id');
    }

    public function destinataire()
    {
        return $this->belongsTo(User::class, 'destinataire_id');
    }

    public function marquerCommeLu()
    {
        $this->update(['lu_at' => now()]);
    }
            // Ajoutez ces méthodes
        public function hasAttachment()
        {
            return !is_null($this->attachment_path);
        }

        public function getAttachmentUrl()
        {
            return Storage::url($this->attachment_path);
        }
}
