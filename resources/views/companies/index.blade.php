@extends('layouts/default')

{{-- Page title --}}
@section('title')
  Entreprises
  @parent
@stop

{{-- Page content --}}
@section('content')
  <div class="row">
    <div class="col-md-9">
      <div class="box box-default">
        <div class="box-body">
            <table
              data-columns="{{ \App\Presenters\CompanyPresenter::dataTableLayout() }}"
              data-cookie-id-table="companiesTable"
              data-id-table="companiesTable"
              data-side-pagination="server"
              data-sort-order="asc"
              id="companiesTable"
              data-buttons="companyButtons"
              class="table table-striped snipe-table"
              data-url="{{ route('api.companies.index') }}"
              data-export-options='{
                        "fileName": "export-companies-{{ date('Y-m-d') }}",
                        "ignoreColumn": ["actions","image","change","checkbox","checkincheckout","icon"]
                        }'>
            </table>
        </div>
      </div>
    </div>
    <!-- panneau descriptif à droite (sans icônes) -->
    <div class="col-md-3">
      <h2>À propos des entreprises</h2>
      <p>
        Gérez les entreprises associées à vos équipements, utilisateurs et inspections.
        Les entreprises permettent de segmenter l'inventaire et d'appliquer des règles ou filtres par entité.
      </p>
    </div>

@stop

@section('moar_scripts')
  <script>
    window.companyButtons = window.companyButtons || [];
    // Ajoutez ici des boutons personnalisés si nécessaire.
  </script>
  @include ('partials.bootstrap-table')
@stop
