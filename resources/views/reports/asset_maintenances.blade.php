@extends('layouts/default')

{{-- Page title --}}
@section('title')
    Rapport de maintenance des équipements
    @parent
@stop

{{-- Page content --}}
@section('content')
<div class="row">
  <div class="col-md-12">
    <div class="box box-default">
      <div class="box-body">
            <table
                    data-cookie-id-table="maintenancesReport"
                    data-show-footer="true"
                    data-id-table="maintenancesReport"
                    data-side-pagination="server"
                    data-sort-order="asc"
                    id="maintenancesReport"
                    data-url="{{route('api.maintenances.index') }}"
                    class="table table-striped snipe-table"
                    data-export-options='{
                        "fileName": "maintenance-report-{{ date('Y-m-d') }}",
                        "ignoreColumn": ["actions","image","change","checkbox","checkincheckout","icon"]
                        }'>
                <thead>
                <tr>
                    <th data-field="company" data-sortable="false" data-visible="false" data-formatter="companiesLinkObjFormatter">Société</th>
                    <th data-sortable="true" data-field="id" data-visible="false">ID</th>
                    <th data-sortable="true" data-field="asset_tag" data-formatter="assetTagLinkFormatter" data-visible="false">N° d'inventaire</th>
                    <th data-sortable="false" data-field="asset_name" data-formatter="assetNameLinkFormatter">Nom de l'équipement</th>
                    <th data-sortable="false" data-field="supplier" data-formatter="suppliersLinkObjFormatter">Fournisseur</th>
                    <th data-searchable="true" data-sortable="true" data-field="asset_maintenance_type">Type de maintenance</th>
                    <th data-searchable="true" data-sortable="true" data-field="title">Titre</th>
                    <th data-searchable="true" data-sortable="false" data-field="start_date" data-formatter="dateDisplayFormatter">Date de début</th>
                    <th data-searchable="true" data-sortable="true" data-field="completion_date" data-formatter="dateDisplayFormatter">Date de fin</th>
                    <th data-searchable="true" data-sortable="true" data-field="asset_maintenance_time">Durée (jours)</th>
                    <th data-searchable="true" data-sortable="true" data-field="cost" class="text-right" data-footer-formatter="sumFormatter">Coût</th>
                    <th data-sortable="true" data-field="location" data-formatter="deployedLocationFormatter" data-visible="false">Emplacement</th>
                    <th data-sortable="true" data-field="rtd_location" data-formatter="deployedLocationFormatter" data-visible="false">Emplacement par défaut</th>
                    <th data-searchable="true" data-sortable="true" data-field="is_warranty" data-formatter="trueFalseFormatter">Sous garantie</th>
                    <th data-searchable="true" data-sortable="true" data-field="user_id" data-formatter="usersLinkObjFormatter">Créé par</th>
                    <th data-searchable="true" data-sortable="true" data-field="notes" data-visible="false">Notes</th>
                </tr>
                </thead>
            </table>
      </div>
    </div>
  </div>
</div>
@stop

@section('moar_scripts')
    @include ('partials.bootstrap-table')
@stop
