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
                        <h4 class="mb-0"><i class="fas fa-pen"></i> Composer un nouveau message</h4>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle"></i> {{ session('success') }}
                                <button type="button" class="close" data-dismiss="alert">
                                    <span>&times;</span>
                                </button>
                            </div>
                        @endif

                        <form action="{{ route('messages.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <!-- Destinataire -->
                            <div class="form-group">
                                <label for="destinataire_id">
                                    <i class="fas fa-users"></i> Destinataire(s) *
                                </label>
                                <select name="destinataire_id[]" id="destinataire_id" class="form-control selectpicker"
                                        data-live-search="true" multiple data-actions-box="true" required>
                                    @forelse ($users as $user)
                                        <option value="{{ $user->id }}"
                                                {{ $replyTo && $user->id == ($replyTo->expediteur_id == auth()->id() ? $replyTo->destinataire_id : $replyTo->expediteur_id) ? 'selected' : '' }}>
                                            {{ $user->prename }} {{ $user->name }}
                                            @if($user->services)
                                                - {{ $user->services->libelle }}
                                            @endif
                                        </option>
                                    @empty
                                        <option value="">Aucun utilisateur disponible</option>
                                    @endforelse
                                </select>
                                @error('destinataire_id')
                                    <span class="text-danger small"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                                @enderror
                                <small class="form-text text-muted">
                                    <i class="fas fa-info-circle"></i> Vous pouvez sélectionner plusieurs destinataires
                                </small>
                            </div>

                            <!-- Sujet -->
                            <div class="form-group">
                                <label for="sujet">
                                    <i class="fas fa-tag"></i> Objet *
                                </label>
                                <input type="text" name="sujet" id="sujet" class="form-control" required
                                       value="{{ $replyTo ? 'Re: '.$replyTo->sujet : old('sujet') }}"
                                       placeholder="Entrez l'objet du message">
                                @error('sujet')
                                    <span class="text-danger small"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Message -->
                            <div class="form-group">
                                <label for="contenu">
                                    <i class="fas fa-comment-alt"></i> Message *
                                </label>
                                <textarea name="contenu" id="contenu" rows="8" class="form-control" required
                                          placeholder="Écrivez votre message ici...">{{ old('contenu') }}@if($replyTo){{ "\n\n\n" }}--------------------
Message original de {{ $replyTo->expediteur->prename }} {{ $replyTo->expediteur->name }} :
{{ $replyTo->contenu }}@endif</textarea>
                                @error('contenu')
                                    <span class="text-danger small"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                                @enderror
                                <small class="form-text text-muted">
                                    <i class="fas fa-info-circle"></i> Décrivez clairement le contenu de votre message
                                </small>
                            </div>

                            <!-- Pièce jointe -->
                            <div class="form-group">
                                <label for="attachment">
                                    <i class="fas fa-paperclip"></i> Pièce jointe
                                </label>
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="attachment" name="attachment">
                                    <label class="custom-file-label" for="attachment">Choisir un fichier...</label>
                                </div>
                                <small class="form-text text-muted">
                                    <i class="fas fa-info-circle"></i> Formats acceptés : PDF, Word, Excel, PowerPoint, TXT, ZIP (max 10MB)
                                </small>
                                @error('attachment')
                                    <span class="text-danger small"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Boutons -->
                            <div class="form-group mt-4">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-paper-plane"></i> Envoyer le message
                                </button>
                                <a href="{{ route('messages.index') }}" class="btn btn-secondary btn-lg ml-2">
                                    <i class="fas fa-times"></i> Annuler
                                </a>
                            </div>
                        </form>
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
