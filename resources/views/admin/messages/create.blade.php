@extends('index')
@section('content')

<div class="content-wrapper">
<div class="container-fluid">
<div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
    <h2>Boîte de dialogue</h2>
    
    <form action="{{ route('messages.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        
            <div class="form-group" id="destinataire_select_container">
                <label for="destinataire_id">Destinataire</label>
                <select name="destinataire_id[]" id="destinataire_id" class="form-control selectpicker" data-live-search="true" multiple data-actions-box="true">
                    @forelse ($users as $user)
                        <option value="{{ $user->id }}" {{ $replyTo && $user->id == ($replyTo->expediteur_id == auth()->id() ? $replyTo->destinataire_id : $replyTo->expediteur_id) ? 'selected' : '' }}>
                            {{ $user->name }} {{ $user->prename }}
                        </option>
                    @empty
                        <option value="">Aucun utilisateur disponible</option>
                    @endforelse
                </select>
                @error('destinataire_id')
                    <span class="text-sm text-danger">{{ $message }}</span>
                @enderror
            </div>
        
        <div class="form-group">
            <label for="sujet">Objet</label>
            <input type="text" name="sujet" id="sujet" class="form-control" required
                value="{{ $replyTo ? 'Re: '.$replyTo->sujet : old('sujet') }}" placeholder="Entrer une brêve description de l'objet du message">
        </div>

        <div class="form-group">
            <label for="contenu">Message</label>
            <textarea name="contenu" id="contenu" rows="5" class="form-control" required>
        @if($replyTo)
        {{ "\n\n\n--------------------\n" }}
        {{ "Message original de ".$replyTo->expediteur->name.":\n" }}
        {{ $replyTo->contenu }}
        @endif
            </textarea>
        </div>
<div class="form-group">
    <label for="attachment">Pièce jointe</label>
    <input type="file" class="form-control-file" id="attachment" name="attachment">
    <small class="form-text text-muted">
        Formats acceptés : PDF, Word, Excel, PowerPoint, TXT, ZIP (max 10MB)
    </small>
    @error('attachment')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>
        <button type="submit" class="btn btn-primary">Envoyer</button>
    </form>
</div>
</div>
</div>
</div>
</div>
</div>
@endsection

<script>
    $(document).ready(function() {
    // Initialiser le selectpicker
    $('.selectpicker').selectpicker();
    
    // Gestion du "Tout sélectionner"
    $('#destinataire_id').on('changed.bs.select', function(e, clickedIndex, isSelected, previousValue) {
        if (clickedIndex === 0) { // Si c'est l'option "Tout sélectionner"
            if (isSelected) {
                // Sélectionner toutes les options sauf "Tout sélectionner"
                $(this).find('option').prop('selected', true);
                $(this).find('option[value="select-all"]').prop('selected', false);
            } else {
                // Désélectionner toutes les options
                $(this).find('option').prop('selected', false);
            }
            $(this).selectpicker('refresh');
        }
        
        // Empêcher la désélection de "Tout sélectionner" quand d'autres options sont sélectionnées
        const selectedOptions = $(this).find('option:selected').not('[value="select-all"]');
        if (selectedOptions.length > 0) {
            $(this).find('option[value="select-all"]').prop('selected', false);
        }
        $(this).selectpicker('refresh');
    });
});
</script>
<script>
    document.querySelector('.custom-file-input').addEventListener('change', function (e) {
        var fileName = e.target.files[0].name;
        var label = e.target.nextElementSibling;
        label.innerText = fileName;
    });
</script>