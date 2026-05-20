@extends('layouts/default')

{{-- Page title --}}
@section('title')
Inspections
@parent
@stop

{{-- Page content --}}
@section('content')
<div class="row">
  <div class="col-md-12">
    <div class="box box-default">
      <div class="box-header with-border">
        @can('create', \App\Models\Inspection::class)
          <a href="{{ route('inspections.create') }}" class="btn btn-primary">Nouvelle inspection</a>
        @endcan
      </div>
      <div class="box-body">
        <table
                data-columns="{{ \App\Presenters\InspectionPresenter::dataTableLayout() }}"
                data-cookie-id-table="inspectionsTable"
                data-id-table="inspectionsTable"
                data-side-pagination="server"
                data-sort-order="desc"
                data-sort-name="date"
                id="inspectionsTable"
                class="table table-striped snipe-table"
                data-url="{{ route('api.inspections.index') }}"
                data-export-options='{
                    "fileName": "export-inspections-{{ date('Y-m-d') }}",
                    "ignoreColumn": ["actions","image","change","checkbox","checkincheckout","icon"]
                }'>
        </table>
      </div>
    </div>
  </div>
</div>
@stop

@section('moar_scripts')
@include ('partials.bootstrap-table', ['exportFile' => 'inspections-export', 'search' => true, 'showFooter' => false, 'columns' => \App\Presenters\InspectionPresenter::dataTableLayout()])
@stop
