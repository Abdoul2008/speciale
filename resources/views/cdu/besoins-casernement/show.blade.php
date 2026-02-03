@extends('index')

@section('title', 'Validation Besoin Casernement')

@section('content')
<div class="pcoded-inner-content">
    <div class="main-body">
        <div class="page-wrapper">
            <div class="page-body">
                <div class="card">
                    <div class="card-header">
                        <h5>Détails État de Besoin - {{ $besoinGroupe->numero_groupe }}</h5>
                        <div class="card-header-right">
                            <a href="{{ route('cdu.besoins-casernement.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> Retour
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show">
                                {{ session('success') }}
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show">
                                {{ session('error') }}
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                            </div>
                        @endif

                        <!-- Informations -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <table class="table table-bordered">
                                    <tr>
                                        <th>Numéro</th>
                                        <td><strong>{{ $besoinGroupe->numero_groupe }}</strong></td>
                                    </tr>
                                    <tr>
                                        <th>Libellé</th>
                                        <td>{{ $besoinGroupe->libelle_etat }}</td>
                                    </tr>
                                    <tr>
                                        <th>Service</th>
                                        <td>{{ $besoinGroupe->service->nom ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Créé par</th>
                                        <td>{{ $besoinGroupe->users->name ?? 'N/A' }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-bordered">
                                    <tr>
                                        <th>Statut</th>
                                        <td>
                                            @if($besoinGroupe->statut == 'en_attente')
                                                <span class="badge badge-warning">En attente</span>
                                            @elseif($besoinGroupe->statut == 'en_cours')
                                                <span class="badge badge-info">En cours</span>
                                            @elseif($besoinGroupe->statut == 'valide')
                                                <span class="badge badge-success">Validé</span>
                                            @else
                                                <span class="badge badge-danger">Rejeté</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Panne Liée</th>
                                        <td>
                                            @if($besoinGroupe->panne)
                                                <span class="badge badge-info">{{ $besoinGroupe->panne->code_panne }}</span>
                                                <br><small>{{ $besoinGroupe->panne->materiel_concerne }}</small>
                                            @else
                                                Aucune
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Date</th>
                                        <td>{{ $besoinGroupe->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        @if($besoinGroupe->motif_rejet)
                        <div class="alert alert-danger">
                            <strong>Motif de rejet:</strong> {{ $besoinGroupe->motif_rejet }}
                        </div>
                        @endif

                        <!-- Articles -->
                        <h5>Articles Demandés</h5>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Désignation</th>
                                    <th>Quantité</th>
                                    <th>Prix Unit.</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $total = 0; @endphp
                                @foreach($besoins as $k => $b)
                                    <tr>
                                        <td>{{ $k + 1 }}</td>
                                        <td>{{ $b->designation }}</td>
                                        <td>{{ $b->quantite }}</td>
                                        <td>{{ number_format($b->prix_unit, 0, ',', ' ') }} F</td>
                                        <td>{{ number_format($b->prix_total, 0, ',', ' ') }} F</td>
                                    </tr>
                                    @php $total += $b->prix_total; @endphp
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="4" class="text-right">TOTAL</th>
                                    <th>{{ number_format($total, 0, ',', ' ') }} F</th>
                                </tr>
                            </tfoot>
                        </table>

                        @if($besoinGroupe->observeB)
                        <div class="alert alert-secondary">
                            <strong>Observations:</strong> {{ $besoinGroupe->observeB }}
                        </div>
                        @endif

                        <!-- Formulaire validation -->
                        @if(in_array($besoinGroupe->statut, ['en_attente', 'en_cours']))
                        <hr>
                        <div class="card border-primary">
                            <div class="card-header bg-primary text-white">
                                <h5>Décision du Commandant d'Unité</h5>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('cdu.besoins-casernement.valider', $besoinGroupe->libelle_etat_id) }}" method="POST">
                                    @csrf
                                    <div class="form-group">
                                        <label>Décision <span class="text-danger">*</span></label>
                                        <select name="statut" id="statut" class="form-control" required onchange="toggleMotif()">
                                            <option value="">-- Choisir --</option>
                                            <option value="en_cours">⏳ Mettre en cours</option>
                                            <option value="valide">✓ Valider</option>
                                            <option value="rejete">✗ Rejeter</option>
                                        </select>
                                    </div>
                                    <div class="form-group" id="motif-group" style="display:none;">
                                        <label>Motif de rejet <span class="text-danger">*</span></label>
                                        <textarea name="motif_rejet" id="motif_rejet" class="form-control" rows="3"></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-check"></i> Enregistrer
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleMotif() {
    const statut = document.getElementById('statut').value;
    const motifGroup = document.getElementById('motif-group');
    const motifTextarea = document.getElementById('motif_rejet');

    if (statut === 'rejete') {
        motifGroup.style.display = 'block';
        motifTextarea.required = true;
    } else {
        motifGroup.style.display = 'none';
        motifTextarea.required = false;
        motifTextarea.value = '';
    }
}
</script>
@endsection
