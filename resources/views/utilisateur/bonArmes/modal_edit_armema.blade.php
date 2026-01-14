<!-- Modal Arme -->
<div class="modal fade" id="armeModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Bon Arme</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="form-group border border-dark p-3">
                    <label for="arme" class="text-dark">N° Série</label>
                    <select id="arme" name="armes[]" class="form-control selectpicker" data-live-search="true" multiple>
                        @foreach ($armes as $arme)
                            <option value="{{ $arme->id }}" 
                                {{ in_array($arme->id, $bon->armes->pluck('id')->toArray()) ? 'selected' : '' }}>
                                {{ $arme->numero_serie }} - {{ $arme->marquearmes->nomMarquearme }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Matériel Spécifique -->
<div class="modal fade" id="materielModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title">Bon des Matériels Spécifiques</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="form-group border border-dark p-3">
                    <label for="mat" class="text-dark font-weight-bold">N° Série</label>
                    <select id="mat" name="materielspecifiques[]" class="form-control selectpicker" data-live-search="true" multiple>
                        @foreach ($materielspecifiques as $mat)
                            <option value="{{ $mat->id }}" 
                                {{ in_array($mat->id, $bon->materielspecifiques->pluck('id')->toArray()) ? 'selected' : '' }}>
                                {{ $mat->num_serie }} - {{ $mat->nomMat }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Chargeur -->
<div class="modal fade" id="chargeurModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Bon des Chargeurs</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div id="chargeurContainer">
                        @forelse ($bon->chargeurs as $i => $chargeur)
                            <div class="chargeurLine form-group p-3 d-flex gap-2 align-items-center" style="border: 3px solid black; background-color: white;">
                                <select name="chargeurs[{{ $i }}][chargeur_id]" class="form-control text-success" >
                                    <option value="">-- Sélectionner un chargeur --</option>
                                    @foreach ($chargeurs as $ch)
                                        <option value="{{ $ch->id }}" 
                                            {{ $chargeur->id == $ch->id ? 'selected' : '' }}>
                                            {{ $ch->calibre->nomCalibrearme }} (Qte:{{ $ch->quant_chargeur }})
                                        </option>
                                    @endforeach
                                </select>
                                <input type="number" name="chargeurs[{{ $i }}][quant_bonchargeur]" class="form-control" min="1"
                                    value="{{ $chargeur->pivot->quant_bonchargeur }}"
                                    style="border: 3px solid rgb(40, 74, 187); background-color: black; color: white;">
                                <button type="button" class="btn btn-danger btn-sm btn-remove-line">-</button>
                            </div>
                        @empty
                            <!-- Si aucun chargeur encore, ligne vide -->
                            <div class="chargeurLine form-group p-3 d-flex gap-2 align-items-center" style="border: 3px solid black; background-color: white;">
                                <select name="chargeurs[0][chargeur_id]" class="form-control text-success" >
                                    <option value="">-- Sélectionner un chargeur --</option>
                                    @foreach ($chargeurs as $ch)
                                        <option value="{{ $ch->id }}">{{ $ch->calibre->nomCalibrearme }} (Qte:{{ $ch->quant_chargeur }})</option>
                                    @endforeach
                                </select>
                                <input type="number" name="chargeurs[0][quant_bonchargeur]" class="form-control" min="1"
                                    style="border: 3px solid rgb(40, 74, 187); background-color: black; color: white;">
                                <button type="button" class="btn btn-danger btn-sm btn-remove-line">-</button>
                            </div>
                        @endforelse
                    </div>
                    <button type="button" id="addChargeurBtn" class="btn btn-primary btn-sm mt-2">+ Ajouter</button>
                </div>
            </div>
    </div>
</div>

<!-- Modal Munitions -->
<div class="modal fade" id="munitionModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document" style="max-width: 700px;">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">Bon des Munitions</h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div id="munitionContainer">
                        @forelse ($bon->munitions as $i => $munition)
                            <div class="munitionLine form-group border border-dark p-2 mb-2 d-flex align-items-center gap-2">
                                <select name="munitions[{{ $i }}][munition_id]" class="form-control text-dark munition-select"  style="width: 40%; border: 3px solid black;">
                                    <option value="">-- Sélectionner --</option>
                                    @foreach ($munitions as $m)
                                        <option value="{{ $m->id }}" {{ $munition->id == $m->id ? 'selected' : '' }}>
                                            {{ $m->calibre->nomCalibrearme }} | Nbre: {{ $m->quant_munition }}
                                        </option>
                                    @endforeach
                                </select>

                                <select name="munitions[{{ $i }}][munition_compte_id]" class="form-control text-dark munition-compte-select"  style="width: 30%; border: 3px solid black;">
                                    <option value="">-- Sélectionner --</option>
                                    @foreach ($munition->munitionComptes ?? [] as $compte)
                                        <option value="{{ $compte->id }}" {{ $munition->pivot->munition_compte_id == $compte->id ? 'selected' : '' }}>
                                            {{ $compte->cat_nom }} | Nbre: {{ $compte->nombre }}
                                        </option>
                                    @endforeach
                                </select>

                                <input type="number" name="munitions[{{ $i }}][quant_bonmunition]" min="1" 
                                    value="{{ $munition->pivot->quant_bonmunition }}"
                                    class="form-control text-white" style="width: 15%; background-color: rgb(23, 187, 228); color: white;">

                                <button type="button" class="btn btn-danger btn-sm btn-remove-line" style="background-color: rgb(233, 11, 11);">-</button>
                            </div>
                        @empty
                            <!-- Si aucun, ligne vide -->
                            <div class="munitionLine form-group border border-dark p-2 mb-2 d-flex align-items-center gap-2">
                                <select name="munitions[0][munition_id]" class="form-control text-primary munition-select" style="width: 40%; border: 3px solid black;">
                                    <option value="">-- Sélectionner --</option>
                                    @foreach ($munitions as $m)
                                        <option value="{{ $m->id }}">{{ $m->calibre->nomCalibrearme }} | Nbre: {{ $m->quant_munition }}</option>
                                    @endforeach
                                </select>

                                <select name="munitions[0][munition_compte_id]" class="form-control text-primary munition-compte-select" style="width: 30%; border: 3px solid black;">
                                    <option value="">-- Sélectionnez d'abord un calibre --</option>
                                </select>

                                <input type="number" name="munitions[0][quant_bonmunition]" min="1" 
                                    class="form-control" style="width: 15%; background-color: rgb(23, 187, 228); color: white;">

                                <button type="button" class="btn btn-danger btn-sm btn-remove-line">-</button>
                            </div>
                        @endforelse
                    </div>
                    <button type="button" id="addMunitionBtn" class="btn btn-primary btn-sm" style="background-color: rgb(18, 180, 72);">+ Ajouter</button>
                </div>
            </div>
    </div>
</div>
