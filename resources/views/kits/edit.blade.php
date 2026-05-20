@extends('layouts/edit-form', [
    'createText' =>  trans('admin/kits/general.create'),
    'updateText' =>   trans('admin/kits/general.update'),
    'helpTitle' => trans('admin/kits/general.about_kits_title'),
    'helpText' => trans('admin/kits/general.about_kits_text'),
    'formAction' => (isset($item->id)) ? route('kits.update', ['kit' => $item->id]) : route('kits.store'),
])

{{-- Page content --}}
@section('inputFields')
@include ('partials.forms.edit.name', ['translated_name' => trans('general.name')])
@stop

@section('content')
@parent
<div class="row">
    <div class="col-md-12">
        <div class="mb-3 text-end">
            <form action="{{ route('audits.start', $item->id) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-clipboard-check"></i> Lancer un audit
                </button>
            </form>
        </div>
    </div>
 </div>
{{-- Assets by model --}}
<div class="row">
    <div class="col-md-12">
        <div class="box box-default">
            <div class="box-header with-border">
                <h3 class="box-title"><span>Modèles d’équipements</span></h3>
            </div>
            <div class="box-body">
                <div class="table-responsive">
                <table
                data-cookie-id-table="kitModelsTable"
                data-columns="{{ \App\Presenters\PredefinedKitPresenter::dataTableModels() }}"


                data-side-pagination="server"



                data-sort-order="asc"
                data-sort-name="name"
                id="kitModelsTable"
                class="table table-striped snipe-table"
                data-url="{{ route('api.kits.models.index', $item->id) }}"
                data-export-options='{
                "fileName": "export-kit-modeles-{{ date('Y-m-d') }}",
                "ignoreColumn": ["actions","image","change","checkbox","checkincheckout","icon"]
                }'>
                </table>
                <a href="{{ route('modal.show', ['type' => 'kit-model', 'itemId' => $item->id]) }}" data-refresh="kitModelsTable" data-toggle="modal" data-target="#createModal" class="btn btn-primary pull-right"><i class="fas fa-plus icon-white"></i> Ajouter</a>
                </div>
            </div> <!--.box-body-->
        </div> <!-- /.box.box-default-->
    </div> <!-- .col-md-12-->
</div>
{{-- Consommables --}}
<div class="row">
        <div class="col-md-12">
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title">Consommables</h3>
                </div>
                <div class="box-body">
                    <div class="table-responsive">
                    <table
                    data-cookie-id-table="kitConsumablesTable"
                    data-columns="{{ \App\Presenters\PredefinedKitPresenter::dataTableConsumables() }}"


                    data-side-pagination="server"



                    data-sort-order="asc"
                    data-sort-name="name"
                    id="kitConsumablesTable"
                    class="table table-striped snipe-table"
                    data-url="{{ route('api.kits.consumables.index', $item->id) }}"
                    data-export-options='{
                    "fileName": "export-kit-consommables-{{ date('Y-m-d') }}",
                    "ignoreColumn": ["actions","image","change","checkbox","checkincheckout","icon"]
                    }'>
                    </table>
                    <a href="{{ route('modal.show', ['type' => 'kit-consumable', 'itemId' => $item->id]) }}" data-refresh="kitConsumablesTable" data-toggle="modal" data-target="#createModal" class="btn btn-primary pull-right"><i class="fas fa-plus icon-white"></i> Ajouter</a>
                    </div>
                </div> <!--.box-body-->
            </div> <!-- /.box.box-default-->
        </div> <!-- .col-md-12-->
    </div>
{{-- Accessoires --}}
<div class="row">
        <div class="col-md-12">
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title">Accessoires</h3>
                </div>
                <div class="box-body">
                    <div class="table-responsive">
                    <table
                    data-cookie-id-table="kitAccessoriesTable"
                    data-columns="{{ \App\Presenters\PredefinedKitPresenter::dataTableAccessories() }}"


                    data-side-pagination="server"



                    data-sort-order="asc"
                    data-sort-name="name"
                    id="kitAccessoriesTable"
                    class="table table-striped snipe-table"
                    data-url="{{ route('api.kits.accessories.index', $item->id) }}"
                    data-export-options='{
                    "fileName": "export-kit-accessoires-{{ date('Y-m-d') }}",
                    "ignoreColumn": ["actions","image","change","checkbox","checkincheckout","icon"]
                    }'>
                    </table>
                    <a href="{{ route('modal.show', ['type' => 'kit-accessory', 'itemId' => $item->id]) }}" data-refresh="kitAccessoriesTable" data-toggle="modal" data-target="#createModal" class="btn btn-primary pull-right"><i class="fas fa-plus icon-white"></i> Ajouter</a>
                    </div>
                </div> <!--.box-body-->
            </div> <!-- /.box.box-default-->
        </div> <!-- .col-md-12-->
    </div>
{{-- Composants --}}
<div class="row">
        <div class="col-md-12">
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title">Composants</h3>
                </div>
                <div class="box-body">
                    <div class="table-responsive">
                    <table
                    data-cookie-id-table="kitComponentsTable"
                    data-columns="{{ \App\Presenters\PredefinedKitPresenter::dataTableComponents() }}"


                    data-side-pagination="server"



                    data-sort-order="asc"
                    data-sort-name="name"
                    id="kitComponentsTable"
                    class="table table-striped snipe-table"
                    data-url="{{ route('api.kits.components.index', $item->id) }}"
                    data-export-options='{
                    "fileName": "export-kit-composants-{{ date('Y-m-d') }}",
                    "ignoreColumn": ["actions","image","change","checkbox","checkincheckout","icon"]
                    }'>
                    </table>
                    <a href="{{ route('modal.show', ['type' => 'kit-component', 'itemId' => $item->id]) }}" data-refresh="kitComponentsTable" data-toggle="modal" data-target="#createModal" class="btn btn-primary pull-right"><i class="fas fa-plus icon-white"></i> Ajouter</a>
                    </div>
                </div> <!--.box-body-->
            </div> <!-- /.box.box-default-->
        </div> <!-- .col-md-12-->
    </div>
@stop

@section('moar_scripts')
@include ('partials.bootstrap-table')
@stop
