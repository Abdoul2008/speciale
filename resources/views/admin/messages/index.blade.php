@extends('index')
@section('content')
<div class="content-wrapper">
    <div class="container-fluid">
        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
    <div class="row">
        <div class="col-md-6">
            <h3>Messages Réçus</h3>

            @php
                $conversations = $messagesRecus->groupBy('expediteur_id');
            @endphp

            @forelse($conversations as $expediteurId => $messages)
                @php
                    $expediteur = $messages->first()->expediteur;
                    $lastMessage = $messages->sortByDesc('created_at')->first();
                @endphp

                <div class="card mb-3 {{ is_null($lastMessage->lu_at) ? 'border-primary' : '' }}">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-subtitle mb-2 text-muted">
                                De : {{ $expediteur->prename . ' ' . $expediteur->name }}
                            </h6>
                            <a class="card-link" data-toggle="collapse" href="#conversation-{{ $expediteurId }}">
                                Voir la conversation
                            </a>

                            <span class="ml-2 read-indicator {{ is_null($lastMessage->lu_at) ? 'unread' : 'read' }}"></span>
                        </div>
                        <span class="text-muted small">
                            {{ $lastMessage->created_at->diffForHumans() }}
                        </span>
                    </div>

                    <div class="collapse px-3 pb-3" id="conversation-{{ $expediteurId }}">
                        @foreach($messages->sortByDesc('created_at') as $message)
                            <div class="border rounded p-2 mb-2 d-flex justify-content-between align-items-end {{ is_null($message->lu_at) ? 'bg-light' : '' }}">
                                <div>
                                    <small class="text-muted">
                                        {{ $message->created_at->format('d/m/Y H:i') }}
                                        @if(is_null($message->lu_at)) - <strong>Non lu</strong> @endif
                                    </small>
                                    <p class="mb-1">{{ Str::limit($message->contenu, 150) }}</p>
                                </div>
                                <a href="{{ route('messages.show', $message->id) }}" class="card-link">Lire</a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <p>Aucun message reçu.</p>
            @endforelse

            {{ $messagesRecus->links() }}
        </div>

        <div class="col-md-6">
            <h3>Messages envoyés</h3>

            @php
                $conversationsEnvoyees = $messagesEnvoyes->groupBy('destinataire_id');
            @endphp

            @forelse($conversationsEnvoyees as $destinataireId => $messages)
                @php
                    $destinataire = $messages->first()->destinataire;
                    $lastMessage = $messages->sortByDesc('created_at')->first();
                @endphp

                <div class="card mb-3 {{ is_null($lastMessage->lu_at) ? 'border-warning' : '' }}">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-subtitle mb-2 text-muted">
                                À : {{ $destinataire->prename . ' ' . $destinataire->name }}
                            </h6>
                            <a class="card-link" data-toggle="collapse" href="#conversation-envoyee-{{ $destinataireId }}">
                                Messages envoyés
                            </a>

                            <span class="ml-2 read-indicator {{ is_null($lastMessage->lu_at) ? 'unread' : 'read' }}"></span>
                        </div>
                        <span class="text-muted small">
                            {{ $lastMessage->created_at->diffForHumans() }}
                        </span>
                    </div>

                    <div class="collapse px-3 pb-3" id="conversation-envoyee-{{ $destinataireId }}">
                        @foreach($messages->sortByDesc('created_at') as $message)
                            <div class="border rounded p-2 mb-2 {{ is_null($message->lu_at) ? 'bg-light' : '' }}">
                                <small class="text-muted">
                                    {{ $message->created_at->format('d/m/Y H:i') }}
                                    @if(is_null($message->lu_at)) - <strong>Non lu</strong> @else - Lu @endif
                                </small>
                                <p class="mb-1">{{ Str::limit($message->contenu, 150) }}</p>
                                <a href="{{ route('messages.show', $message->id) }}" class="card-link">Voir</a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <p>Aucun message envoyé.</p>
            @endforelse

            {{ $messagesEnvoyes->links() }}
        </div>
    </div>
</div>

</div>
</div>
</div>
</div>
</div>

@endsection
