@extends('index')

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/css/messagerie.css') }}">
@endsection

@section('content')
<div class="content-wrapper">
    <div class="container-fluid">
        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0"><i class="fas fa-envelope"></i> Messagerie</h4>
                        <div>
                            <a href="{{ route('messages.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Nouveau message
                            </a>
                            <button class="btn btn-secondary" onclick="location.reload()">
                                <i class="fas fa-sync-alt"></i> Actualiser
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Barre de recherche -->
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <input type="text" id="searchMessages" class="form-control" placeholder="Rechercher dans les messages...">
                            </div>
                        </div>

                        <!-- Onglets pour Messages Reçus et Envoyés -->
                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="recus-tab" data-toggle="tab" href="#recus" role="tab">
                                    <i class="fas fa-inbox"></i> Messages Reçus
                                    @if($messagesRecus->where('lu_at', null)->count() > 0)
                                        <span class="badge badge-danger">{{ $messagesRecus->where('lu_at', null)->count() }}</span>
                                    @endif
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="envoyes-tab" data-toggle="tab" href="#envoyes" role="tab">
                                    <i class="fas fa-paper-plane"></i> Messages Envoyés
                                </a>
                            </li>
                        </ul>

                        <div class="tab-content mt-3">
                            <!-- Onglet Messages Reçus -->
                            <div class="tab-pane fade show active" id="recus" role="tabpanel">
                                <h5 class="mb-3">Boîte de réception</h5>

                                <h5 class="mb-3">Boîte de réception</h5>

            @php
                $conversations = $messagesRecus->groupBy('expediteur_id');
            @endphp

            @forelse($conversations as $expediteurId => $messages)
                @php
                    $expediteur = $messages->first()->expediteur;
                    $lastMessage = $messages->sortByDesc('created_at')->first();
                    $unreadCount = $messages->where('lu_at', null)->count();
                @endphp

                <div class="card mb-2 message-card {{ is_null($lastMessage->lu_at) ? 'border-primary shadow-sm' : '' }}"
                     data-expediteur="{{ strtolower($expediteur->prename . ' ' . $expediteur->name) }}"
                     style="cursor: pointer;">
                    <div class="card-body p-3" onclick="window.location.href='{{ route('messages.show', $lastMessage->id) }}'">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="avatar-circle mr-2">
                                        {{ strtoupper(substr($expediteur->prename, 0, 1) . substr($expediteur->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <h6 class="mb-0 {{ $unreadCount > 0 ? 'font-weight-bold' : '' }}">
                                            {{ $expediteur->prename . ' ' . $expediteur->name }}
                                            @if($unreadCount > 0)
                                                <span class="badge badge-danger ml-2">{{ $unreadCount }}</span>
                                            @endif
                                        </h6>
                                        <small class="text-muted">{{ $lastMessage->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>

                                <div class="message-preview">
                                    <small class="text-muted"><i class="fas fa-envelope"></i> {{ $lastMessage->sujet }}</small>
                                    <p class="mb-1">{{ Str::limit($lastMessage->contenu, 100) }}</p>
                                </div>
                            </div>

                            <div class="text-right ml-2">
                                @if($unreadCount > 0)
                                    <span class="badge badge-primary">Nouveau</span>
                                @endif
                                @if($lastMessage->hasAttachment())
                                    <i class="fas fa-paperclip text-info" title="Pièce jointe"></i>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Aucun message reçu.
                </div>
            @endforelse

            <div class="mt-3">
                {{ $messagesRecus->links() }}
            </div>
                            </div>

                            <!-- Onglet Messages Envoyés -->
                            <div class="tab-pane fade" id="envoyes" role="tabpanel">
                                <h5 class="mb-3">Messages envoyés</h5>

                                <h5 class="mb-3">Messages envoyés</h5>

            @php
                $conversationsEnvoyees = $messagesEnvoyes->groupBy('destinataire_id');
            @endphp

            @forelse($conversationsEnvoyees as $destinataireId => $messages)
                @php
                    $destinataire = $messages->first()->destinataire;
                    $lastMessage = $messages->sortByDesc('created_at')->first();
                    $readCount = $messages->where('lu_at', '!=', null)->count();
                @endphp

                <div class="card mb-2 message-card"
                     data-destinataire="{{ strtolower($destinataire->prename . ' ' . $destinataire->name) }}"
                     style="cursor: pointer;">
                    <div class="card-body p-3" onclick="window.location.href='{{ route('messages.show', $lastMessage->id) }}'">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="avatar-circle mr-2 bg-success">
                                        {{ strtoupper(substr($destinataire->prename, 0, 1) . substr($destinataire->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <h6 class="mb-0">
                                            À : {{ $destinataire->prename . ' ' . $destinataire->name }}
                                            <small class="text-muted">({{ $readCount }}/{{ $messages->count() }} lus)</small>
                                        </h6>
                                        <small class="text-muted">{{ $lastMessage->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>

                                <div class="message-preview">
                                    <small class="text-muted"><i class="fas fa-paper-plane"></i> {{ $lastMessage->sujet }}</small>
                                    <p class="mb-1">{{ Str::limit($lastMessage->contenu, 100) }}</p>
                                </div>
                            </div>

                            <div class="text-right ml-2">
                                @if(is_null($lastMessage->lu_at))
                                    <span class="badge badge-warning">Non lu</span>
                                @else
                                    <span class="badge badge-success">Lu</span>
                                @endif
                                @if($lastMessage->hasAttachment())
                                    <i class="fas fa-paperclip text-info" title="Pièce jointe"></i>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Aucun message envoyé.
                </div>
            @endforelse

            <div class="mt-3">
                {{ $messagesEnvoyes->links() }}
            </div>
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
