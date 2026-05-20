@extends('layouts/default')
{{-- Page title --}}
@section('title')

    @if (request('status')=='deleted')
        Utilisateurs supprimés
    @elseif (request('admins')=='true')
        Administrateurs
    @elseif (request('superadmins')=='true')
        Super-administrateurs
    @else
        Utilisateurs actuels
    @endif
    @parent

@stop

@section('header_right')

    @can('create', \App\Models\User::class)
        @if ($snipeSettings->ldap_enabled == 1)
            <a href="{{ route('ldap/user') }}" class="btn btn-default pull-right"><span class="fas fa-sitemap"></span> Synchronisation LDAP</a>
        @endif
    @endcan
@stop

{{-- Page content --}}
@section('content')

<div class="row">
  <div class="col-md-12">
    <div class="box box-default">
        <div class="box-body">

            <!-- Actions groupées pour les utilisateurs -->
            @include('partials.users-bulk-actions')

            <table
                    data-columns="{{ \App\Presenters\UserPresenter::dataTableLayout() }}"
                    data-cookie-id-table="usersTable"
                    data-id-table="usersTable"
                    data-side-pagination="server"
                    data-toolbar="#userBulkEditToolbar"
                    data-bulk-button-id="#bulkUserEditButton"
                    data-bulk-form-id="#usersBulkForm"
                    id="usersTable"
                    data-buttons="userButtons"
                    class="table table-striped snipe-table"
                    data-url="{{ route('api.users.index',
                        [
                            'status' => e(request('status')),
                            'deleted'=> (request('status')=='deleted') ? 'true' : 'false',
                            'company_id' => e(request('company_id')),
                            'manager_id' => e(request('manager_id')),
                            'admins' => e(request('admins')),
                            'superadmins' => e(request('superadmins'))
                       ]) }}"
                    data-export-options='{
                "fileName": "export-users-{{ date('Y-m-d') }}",
                "ignoreColumn": ["actions","image","change","checkbox","checkincheckout","icon"]
                }'>
                    </table>
                </div><!-- /.box-body -->
            </div><!-- /.box -->
        </div>
    </div>


@stop

@section('moar_scripts')

  <script nonce="{{ csrf_token() }}">
    // Fonctions de boutons pour Bootstrap Table (placeholders)
    // Évite les erreurs si data-buttons fait référence à userButtons
    window.userButtons = function () { return []; };
    // On définit aussi les autres au cas où des extensions les appelleraient
    window.assetButtons = function () { return []; };
    window.licenseButtons = function () { return []; };
    window.accessoryButtons = function () { return []; };
    window.consumableButtons = function () { return []; };
    window.locationButtons = function () { return []; };
  </script>

@include ('partials.bootstrap-table')


@stop
