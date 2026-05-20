@extends('layouts/default')

@section('title')
Audit du kit - {{ $audit->kit->name }}
@stop

@section('content')
<div class="row">
  <div class="col-md-12">
    <h2>Audit du kit: {{ $audit->kit->name }}</h2>
    <p>
      Statut: <strong>{{ strtoupper($audit->status) }}</strong>
      @if($audit->started_at)
        • Début: {{ $audit->started_at }}
      @endif
      @if($audit->completed_at)
        • Fin: {{ $audit->completed_at }}
      @endif
    </p>

    <div class="mb-3">
      <a class="btn btn-secondary" href="{{ route('audits.export.csv', $audit->id) }}">Exporter CSV</a>
      @if($audit->status !== 'completed')
      <form action="{{ route('audits.complete', $audit->id) }}" method="POST" class="d-inline">
        @csrf
        <button class="btn btn-success" type="submit">Terminer l'audit</button>
      </form>
      @endif
    </div>

    @php
      $grouped = $audit->lines->groupBy('item_type');
      $types = ['model' => 'Modèles', 'accessory' => 'Accessoires', 'consumable' => 'Consommables', 'component' => 'Composants'];
    @endphp

    @foreach($types as $typeKey => $typeLabel)
      <div class="card mb-4">
        <div class="card-header"><strong>{{ $typeLabel }}</strong></div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-striped mb-0">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Attendu</th>
                  <th>Réel</th>
                  <th>Statut</th>
                  <th>Commentaire</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
              @forelse(($grouped[$typeKey] ?? collect()) as $line)
                <tr>
                  <td>{{ $line->item_id }}</td>
                  <td>{{ $line->expected_qty }}</td>
                  <td>
                    @if($audit->status === 'completed')
                      {{ $line->actual_qty }}
                    @else
                      <form action="{{ route('audits.lines.update', [$audit->id, $line->id]) }}" method="POST" class="form-inline">
                        @csrf
                        <input type="number" min="0" name="actual_qty" value="{{ $line->actual_qty }}" class="form-control form-control-sm" style="width:100px;"/>
                        <button type="submit" class="btn btn-primary btn-sm ms-2">Mettre à jour</button>
                      </form>
                    @endif
                  </td>
                  <td>
                    <span class="badge bg-{{ $line->status === 'match' ? 'success' : ($line->status === 'missing' ? 'danger' : ($line->status === 'extra' ? 'warning text-dark' : 'secondary')) }}">
                      {{ $line->status }}
                    </span>
                  </td>
                  <td>{{ $line->comment }}</td>
                  <td>
                    <!-- Espace pour actions futures: confirmer, résoudre, etc. -->
                  </td>
                </tr>
              @empty
                <tr><td colspan="6" class="text-center text-muted">Aucune ligne</td></tr>
              @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    @endforeach

  </div>
</div>
@stop
