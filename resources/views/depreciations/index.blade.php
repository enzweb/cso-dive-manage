@extends('layouts/default')

{{-- Page title --}}
@section('title')
  Amortissements
@parent
@stop

{{-- Page content --}}
@section('content')

<div class="row">
  <div class="col-md-9">
    <div class="box box-default">
      <div class="box-body">
          <table
                  data-columns="{{ \App\Presenters\DepreciationPresenter::dataTableLayout() }}"
                  data-cookie-id-table="depreciationsTable"
                  data-id-table="depreciationsTable"
                  data-side-pagination="server"
                  data-sort-order="asc"
                  id="depreciationsTable"
                  data-buttons="depreciationButtons"
                  class="table table-striped snipe-table"
                  data-url="{{ route('api.depreciations.index') }}"
                  data-export-options='{
                    "fileName": "export-depreciations-{{ date('Y-m-d') }}",
                    "ignoreColumn": ["actions","image","change","checkbox","checkincheckout","icon"]
                    }'>
          </table>
      </div>
    </div>
  </div> <!-- /.col-md-9-->


  <!-- side address column -->
  <div class="col-md-3">
    <h2>À propos des amortissements d'équipements</h2>
    <p>Les amortissements vous permettent de répartir le coût d'un équipement sur une durée déterminée. Définissez des durées en mois et, si nécessaire, un minimum d'amortissement en montant ou en pourcentage.</p>
  </div>

</div>

@stop

@section('moar_scripts')
<script>
  window.depreciationButtons = window.depreciationButtons || [];
  // Définissez ici des boutons personnalisés si nécessaire, sinon laissez vide
</script>
@include ('partials.bootstrap-table', ['exportFile' => 'depreciations-export', 'search' => true])
@stop
