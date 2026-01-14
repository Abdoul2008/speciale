@extends('index')
@section('content')

<div class="content-wrapper">
    <div class="container-fluid">
        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0">{{ $message->sujet }}</h4>
                <small class="text-muted">{{ $message->created_at->format('d/m/Y H:i') }}</small>
            </div>
        </div>
        
        <div class="card-body">
            <div class="mb-4">
                <p><strong>De:</strong> {{ $message->expediteur->name }}</p>
                <p><strong>À:</strong> {{ $message->destinataire->name }}</p>
            </div>
            
            <div class="message-content p-3 bg-light rounded">
                {!! nl2br(e($message->contenu)) !!}
            </div>
        </div>
        @if($message->hasAttachment())
            <div class="mt-4">
                <h5>Pièce jointe :</h5>
                <a href="{{ $message->getAttachmentUrl() }}" 
                target="_blank"
                class="btn btn-outline-primary">
                <i class="fas fa-paperclip"></i> {{ $message->attachment_name }}
                </a>
                <small class="text-muted d-block mt-1">
                    @if(Storage::disk('attachments')->exists($message->attachment_path))
                        ({{ round(Storage::disk('attachments')->size($message->attachment_path) / 1024, 2) }} KB)
                    @else
                        (Fichier introuvable)
                    @endif
                </small>
            </div>
        @endif
        <div class="card-footer d-flex justify-content-between">
            @if(auth()->id() === $message->expediteur_id)
                <span class="text-muted">Message envoyé</span>
            @else
                <span class="text-muted">
                    {{ $message->lu_at ? 'Lu le ' . $message->lu_at->format('d/m/Y H:i') : 'Non lu' }}
                </span>
            @endif
            
            <div class="btn-group">
                <a href="{{ route('messages.create') }}?reply_to={{ $message->id }}" 
                   class="btn btn-primary btn-sm">
                   <i class="fas fa-reply"></i> Répondre
                </a>
                
                {{-- @if(auth()->id() === $message->expediteur_id)
                    <form action="{{ route('messages.destroy', $message) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm ml-2">
                            <i class="fas fa-trash"></i> Supprimer
                        </button>
                    </form>
                @endif --}}
            </div>
        </div>
    </div>
    
    <div class="mt-3">
        <a href="{{ route('messages.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour aux messages
        </a>
                </div>
            </div>
        </div>
    </div>
  </div>
</div>
@endsection
