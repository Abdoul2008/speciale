@extends('index')

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/css/messagerie.css') }}">
@endsection

@section('content')

<div class="content-wrapper">
    <div class="container-fluid">
        <div class="row mt-3">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="mb-0"><i class="fas fa-envelope-open"></i> {{ $message->sujet }}</h4>
                                <small>{{ $message->created_at->format('d/m/Y à H:i') }}</small>
                            </div>
                            <div>
                                @if($message->destinataire_id === auth()->id() && !is_null($message->lu_at))
                                    <span class="badge badge-light">
                                        <i class="fas fa-check-double"></i> Lu
                                    </span>
                                @elseif($message->destinataire_id === auth()->id())
                                    <span class="badge badge-warning">
                                        <i class="fas fa-envelope"></i> Nouveau
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <!-- Informations expéditeur/destinataire -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle-large mr-3">
                                        {{ strtoupper(substr($message->expediteur->prename, 0, 1) . substr($message->expediteur->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <strong>De :</strong><br>
                                        {{ $message->expediteur->prename . ' ' . $message->expediteur->name }}
                                        <br><small class="text-muted">{{ $message->expediteur->email }}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle-large mr-3 bg-success">
                                        {{ strtoupper(substr($message->destinataire->prename, 0, 1) . substr($message->destinataire->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <strong>À :</strong><br>
                                        {{ $message->destinataire->prename . ' ' . $message->destinataire->name }}
                                        <br><small class="text-muted">{{ $message->destinataire->email }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <!-- Contenu du message -->
                        <div class="message-content p-4 bg-light rounded">
                            {!! nl2br(e($message->contenu)) !!}
                        </div>

                        <!-- Pièce jointe -->
                        @if($message->hasAttachment())
                            <div class="mt-4 p-3 border rounded bg-white">
                                <h5><i class="fas fa-paperclip"></i> Pièce jointe :</h5>
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <i class="fas fa-file fa-2x text-primary mr-2"></i>
                                        <strong>{{ $message->attachment_name }}</strong>
                                        <br>
                                        <small class="text-muted">
                                            @if(Storage::disk('attachments')->exists($message->attachment_path))
                                                Taille: {{ round(Storage::disk('attachments')->size($message->attachment_path) / 1024, 2) }} KB
                                            @else
                                                <span class="text-danger">Fichier introuvable</span>
                                            @endif
                                        </small>
                                    </div>
                                    <a href="{{ $message->getAttachmentUrl() }}"
                                       target="_blank"
                                       class="btn btn-primary">
                                        <i class="fas fa-download"></i> Télécharger
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="card-footer bg-light">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                @if(auth()->id() === $message->expediteur_id)
                                    <span class="text-muted">
                                        <i class="fas fa-paper-plane"></i> Message envoyé
                                        @if(!is_null($message->lu_at))
                                            <br><small>Lu le {{ $message->lu_at->format('d/m/Y à H:i') }}</small>
                                        @else
                                            <br><small class="text-warning">Non encore lu</small>
                                        @endif
                                    </span>
                                @else
                                    <span class="text-muted">
                                        <i class="fas fa-inbox"></i> Message reçu
                                        {{ $message->lu_at ? 'le ' . $message->lu_at->format('d/m/Y à H:i') : '' }}
                                    </span>
                                @endif
                            </div>

                            <div class="btn-group">
                                <a href="{{ route('messages.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Retour
                                </a>
                                <a href="{{ route('messages.create') }}?reply_to={{ $message->id }}"
                                   class="btn btn-primary">
                                   <i class="fas fa-reply"></i> Répondre
                                </a>
                                @if(auth()->id() === $message->destinataire_id || auth()->id() === $message->expediteur_id)
                                    <button type="button" class="btn btn-danger" onclick="deleteMessage({{ $message->id }})">
                                        <i class="fas fa-trash"></i> Supprimer
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="{{ asset('assets/js/messagerie.js') }}"></script>
@endsection
