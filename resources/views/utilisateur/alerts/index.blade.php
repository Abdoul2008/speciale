@extends('index')

@section('content')
<!-- Start wrapper-->
<div id="wrapper">

    <div class="clearfix"></div>

    <div class="content-wrapper">
        <div class="container-fluid">
            
            <!-- Header -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3><i class="fas fa-bell"></i> Gestion des Alertes Système</h3>
                        </div>
                        <div class="card-body">
                            <p>Total: {{ $alertes->total() }} alertes</p>
                            
                            <div class="mb-3">
                                <button onclick="refreshAlerts()" class="btn btn-primary">
                                    <i class="fas fa-sync-alt"></i> Actualiser
                                </button>
                                <button onclick="markAllAsRead()" class="btn btn-success">
                                    <i class="fas fa-check-double"></i> Tout marquer comme lu
                                </button>
                            </div>

                            @if($alertes->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Type</th>
                                                <th>Module</th>
                                                <th>Titre</th>
                                                <th>Message</th>
                                                <th>Date</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($alertes as $alerte)
                                                <tr class="{{ $alerte->is_read ? 'table-secondary' : '' }}">
                                                    <td>
                                                        @if($alerte->type === 'critique')
                                                            <span class="badge badge-danger">CRITIQUE</span>
                                                        @elseif($alerte->type === 'alerte')
                                                            <span class="badge badge-warning">ALERTE</span>
                                                        @else
                                                            <span class="badge badge-info">INFO</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $alerte->module }}</td>
                                                    <td>
                                                        @if(!$alerte->is_read)
                                                            <strong>{{ $alerte->titre }}</strong>
                                                        @else
                                                            {{ $alerte->titre }}
                                                        @endif
                                                    </td>
                                                    <td>{{ Str::limit($alerte->message, 100) }}</td>
                                                    <td>{{ $alerte->created_at->format('d/m/Y H:i') }}</td>
                                                    <td>
                                                        @if(!$alerte->is_read)
                                                            <button onclick="markAsRead({{ $alerte->id }})" class="btn btn-sm btn-success" title="Marquer comme lu">
                                                                <i class="fas fa-check"></i>
                                                            </button>
                                                        @endif
                                                        
                                                        @if($alerte->action_url)
                                                            <a href="{{ $alerte->action_url }}" class="btn btn-sm btn-primary" title="Voir le détail">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                        @endif
                                                        
                                                        <button onclick="deactivateAlert({{ $alerte->id }})" class="btn btn-sm btn-danger" title="Désactiver">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Pagination -->
                                <div class="mt-3">
                                    {{ $alertes->links() }}
                                </div>
                            @else
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i> Aucune alerte à afficher
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>
<!-- End wrapper-->

<script>
function markAsRead(id) {
    fetch(`/alertes/${id}/read`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}

function markAllAsRead() {
    if (!confirm('Voulez-vous vraiment marquer toutes les alertes comme lues ?')) {
        return;
    }
    
    fetch('/alertes/read-all', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}

function deactivateAlert(id) {
    if (!confirm('Voulez-vous vraiment désactiver cette alerte ?')) {
        return;
    }
    
    fetch(`/alertes/${id}/deactivate`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}

function refreshAlerts() {
    fetch('/alertes/refresh', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        }
    });
}
</script>
@endsection
