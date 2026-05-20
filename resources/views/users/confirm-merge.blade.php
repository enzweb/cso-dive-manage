@extends('layouts/default')
{{-- Page title --}}
@section('title')
    Fusion d'utilisateurs
    @parent
@stop

{{-- Page content --}}
@section('content')
    
    <div class="row">
        <div class="col-md-10 col-md-offset-1">
            <div class="box box-default">
                <form class="form-horizontal" role="form" method="post" action="{{ route('users.merge.save') }}">
                    <div class="box-body">

                        <div class="col-md-12">
                            <p style="padding:10px">
                                Vous êtes sur le point de fusionner {{ count($users) }} utilisateurs. Sélectionnez l'utilisateur dans lequel les autres profils seront fusionnés. Tous les équipements, licences et l'historique des utilisateurs fusionnés seront déplacés vers l'utilisateur sélectionné.
                            </p>
                        </div>
                        <!-- CSRF Token -->
                        {{csrf_field()}}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="callout callout-danger">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    Attention : cette action est irréversible. Une fois la fusion terminée, seuls les comptes non fusionnés resteront actifs. Les comptes fusionnés seront marqués comme inactifs et ne pourront plus se connecter.
                                </div>
                            </div>
                        </div>

                        @if (config('app.lock_passwords'))
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="callout callout-info">
                                        <p>Cette fonctionnalité a été désactivée dans la configuration.</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table class="display table table-hover">
                                    <thead>
                                    <tr>
                                        <th class="col-md-3">Nom</th>
                                        <th class="col-md-3">Email</th>
                                        <th class="col-md-3">Nom d'utilisateur</th>
                                        <th class="col-md-3">N° employé</th>
                                        <th class="col-md-3">Groupes</th>
                                        <th class="col-md-1 text-right">
                                            <i class="fas fa-barcode fa-fw" aria-hidden="true" style="font-size: 17px;"></i>
                                            <span class="sr-only">Actifs</span>
                                        </th>
                                        <th class="col-md-1 text-right">
                                            <i class="far fa-keyboard fa-fw" aria-hidden="true" style="font-size: 17px;"></i>
                                            <span class="sr-only">Accessoires</span>
                                        </th>
                                        <th class="col-md-1 text-right">
                                            <i class="far fa-save fa-fw" aria-hidden="true" style="font-size: 17px;"></i>
                                            <span class="sr-only">Licences</span>
                                        </th>
                                        <th class="col-md-1 text-right">
                                            <i class="fas fa-tint fa-fw" aria-hidden="true" style="font-size: 17px;"></i>
                                            <span class="sr-only">Consommables</span>
                                        </th>
                                        <th class="col-md-1 text-right">
                                            <i class="fas fa-paperclip fa-fw" aria-hidden="true" style="font-size: 17px;"></i>
                                            <span class="sr-only">Fichiers</span>
                                        </th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach ($users as $user)
                                        <tr {!! ($user->isSuperUser() ? ' class="danger"':'') !!}>
                                            <td>
                                                <label class="form-control" for="{{ $user->id }}"><input type="radio" name="merge_into_id" id="{{ $user->id }}" value="{{ $user->id }}">  {{ $user->present()->fullName() }}</label>
                                            </td>
                                            <td>
                                                {{ $user->email }}

                                            </td>
                                            <td>
                                                {{ $user->username }}
                                            </td>
                                            <td>
                                                {{ $user->employee_num }}
                                            </td>

                                            <td>
                                                @foreach ($user->groups as $group)
                                                    <a href=" {{ route('groups.update', $group->id) }}" class="label  label-default">
                                                        {{ $group->name  }}
                                                    </a>&nbsp;
                                                @endforeach
                                            </td>
                                            <td class="text-right">
                                                {{ number_format($user->assets->count())  }}
                                            </td>
                                            <td class="text-right">
                                                {{ number_format($user->accessories->count())  }}
                                            </td>
                                            <td class="text-right">
                                                {{ number_format($user->licenses->count())  }}
                                            </td>
                                            <td class="text-right">
                                                {{ number_format($user->consumables->count())  }}
                                            </td>
                                            <td class="text-right">
                                                {{ number_format($user->uploads->count())  }}
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>

                                </table>
                            </div> <!--/table-responsive-->
                        </div><!--/col-md-12-->
                    </div> <!--/box-body-->
                    <div class="box-footer text-right">
                        <a class="btn btn-link pull-left" href="{{ URL::previous() }}">Annuler</a>
                        <button type="submit" class="btn btn-success"{{ (config('app.lock_passwords') ? ' disabled' : '') }} disabled title="Sélectionnez un utilisateur cible pour activer ce bouton"><x-icon type="checkmark" /> Confirmer la fusion</button>
                    </div><!-- /.box-footer -->

                    @foreach ($users as $user)
                        <input type="hidden" name="ids_to_merge[]" value="{{ $user->id }}">
                    @endforeach

                </form>
            </div>
        </div>
    </div>

@stop

@section('moar_scripts')

    @if (!(config('app.lock_passwords')))

    <script>

        $('button[type="submit"]').prop("disabled", true);

        $("input[type='radio']").click(function () {
            if($(this).is(':enabled')) {
                $("button[type='submit']").prop("disabled", false);
                $("button[type='submit']").removeAttr("disabled");
            }
        });




    </script>
    @endif

@stop