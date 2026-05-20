@extends('layouts/default')
{{-- Page title --}}
@section('title')
    Modification groupée d'utilisateurs
    @parent
@stop


@section('header_right')
    <a href="{{ URL::previous() }}" class="btn btn-sm btn-primary pull-right">
        Retour</a>
@stop

{{-- Page content --}}
@section('content')

    <style>
        .radio {
            margin-left: -20px;
        }
    </style>
    <div class="row">
        <div class="col-md-8 col-md-offset-2">

            <p>Cette page vous permet de modifier les propriétés de plusieurs utilisateurs à la fois. Sélectionnez les champs que vous souhaitez modifier. Les champs laissés vides resteront inchangés.</p>

            <div class="callout callout-warning">
                <i class="fas fa-exclamation-triangle"></i> Vous êtes sur le point de mettre à jour les propriétés de {{ count($users) }} utilisateurs. Cette action est irréversible.
            </div>

            <form class="form-horizontal" method="post" action="{{ route('users/bulkeditsave') }}" autocomplete="off" role="form">
                {{ csrf_field() }}

                <div class="box box-default">
                    <div class="box-body">


                        <!--  Department -->
                        @include ('partials.forms.edit.department-select', ['translated_name' => 'Département', 'fieldname' => 'department_id'])


                        <div class="form-group">
                            <div class=" col-md-9 col-md-offset-3">
                                <label class="form-control">
                                    <input type="checkbox" name="null_department_id" value="1" />
                                    Définir le département sur vide pour {{ count($users) }} utilisateur(s)
                                </label>
                            </div>
                        </div>


                        <!-- Location -->
                        @include ('partials.forms.edit.location-select', ['translated_name' => 'Emplacement', 'fieldname' => 'location_id'])

                        <div class="form-group">
                            <div class=" col-md-9 col-md-offset-3">
                                <label class="form-control">
                                    <input type="checkbox" name="null_location_id" value="1" />
                                    Définir l'emplacement sur vide pour {{ count($users) }} utilisateur(s)
                                </label>
                            </div>
                        </div>


                        <!-- Company -->
                        @if (\App\Models\Company::canManageUsersCompanies())
                            @include ('partials.forms.edit.company-select', ['translated_name' => 'Sélectionner une entreprise', 'fieldname' => 'company_id'])

                            <div class="form-group">
                                <div class=" col-md-9 col-md-offset-3">
                                    <label class="form-control">
                                        <input type="checkbox" name="null_company_id" value="1" />
                                        Définir la société sur vide pour {{ count($users) }} utilisateur(s)
                                    </label>
                                </div>
                            </div>

                        @endif

                        <!-- Manager -->
                    @include ('partials.forms.edit.user-select', ['translated_name' => 'Responsable', 'fieldname' => 'manager_id'])

                        <div class="form-group">
                            <div class=" col-md-9 col-md-offset-3">
                                <label class="form-control">
                                    <input type="checkbox" name="null_manager_id" value="1" />
                                    Supprimer le responsable pour {{ count($users) }} utilisateur(s)
                                </label>
                            </div>
                        </div>


                        <!-- Language -->
                        <div class="form-group {{ $errors->has('locale') ? 'has-error' : '' }}">
                            <label class="col-md-3 control-label" for="locale">Langue</label>
                            <div class="col-md-8">
                                <x-input.locale-select name="locale" :selected="old('locale', '')"/>
                                {!! $errors->first('locale', '<span class="alert-msg" aria-hidden="true">:message</span>') !!}
                            </div>
                        </div>

                        <div class="form-group">
                            <div class=" col-md-9 col-md-offset-3">
                                <label class="form-control">
                                    <input type="checkbox" name="null_locale" value="1" />
                                    Rétablir la langue par défaut pour {{ count($users) }} utilisateur(s)
                                </label>
                            </div>
                        </div>

                        <!-- City -->
                        <div class="form-group{{ $errors->has('city') ? ' has-error' : '' }}">
                            <label class="col-md-3 control-label" for="city">Ville</label>
                            <div class="col-md-4">
                                <input class="form-control" type="text" name="city" id="city" aria-label="city" />
                                {!! $errors->first('city', '<span class="alert-msg" aria-hidden="true">:message</span>') !!}
                            </div>
                        </div>

                         <!-- remote -->
                         <div class="form-group">
                            <div class="col-sm-3 control-label">
                                Télétravail
                            </div>
                            <div class="col-sm-9">

                                    <label for="no_change_remote" class="form-control">
                                        <input type="radio" name="remote" id="no_change_remote" value="" checked aria-label="no_change_remote">
                                        Ne pas modifier
                                    </label>
                                    <label for="remote" class="form-control">
                                        <input type="radio" name="remote" id="remote" value="1" aria-label="remote">
                                        Oui, cet utilisateur travaille à distance
                                    </label>
                                    <label for="not_remote" class="form-control">
                                        <input type="radio" name="remote" id="not_remote" value="0" aria-label="not_remote">
                                        Non, cet utilisateur ne travaille pas à distance
                                    </label>


                            </div>
                        </div> <!--/form-group-->

                        <!-- ldap_sync -->
                        <div class="form-group">
                            <div class="col-sm-3 control-label">
                                Mots de passe gérés par l'utilisateur
                            </div>
                            <div class="col-sm-9">
                                    <label for="no_change_ldap_import" class="form-control">
                                        <input type="radio" name="ldap_import" id="no_change_ldap_import" value="" checked aria-label="no_change_ldap_import">
                                        Ne pas modifier
                                    </label>
                                    <label for="no_ldap_import" class="form-control">
                                        <input type="radio" name="ldap_import" id="no_ldap_import" value="0" aria-label="no_ldap_import">
                                        Autoriser la gestion des mots de passe par l'utilisateur
                                    </label>
                                    <label for="ldap_import" class="form-control">
                                        <input type="radio" name="ldap_import" id="ldap_import" value="1" aria-label="ldap_import">
                                        Désactiver la gestion des mots de passe par l'utilisateur
                                    </label>
                            </div>
                        </div> <!--/form-group-->

                        <!-- activated -->
                        <div class="form-group">
                            <div class="col-sm-3 control-label">
                                Connexion activée
                            </div>
                            <div class="col-sm-9">

                                <label for="no_change_autoassign_licenses" class="form-control">
                                    <input type="radio" name="autoassign_licenses" id="no_change_autoassign_licenses" value="" checked aria-label="no_change_autoassign_licenses">
                                    Ne pas modifier
                                </label>
                                <label for="autoassign_licenses" class="form-control">
                                    <input type="radio" name="autoassign_licenses" id="autoassign_licenses" value="1" aria-label="autoassign_licenses">
                                    Oui, attribuer automatiquement les licences disponibles
                                </label>
                                <label for="dont_autoassign_licenses" class="form-control">
                                    <input type="radio" name="autoassign_licenses" id="dont_autoassign_licenses" value="0" aria-label="dont_autoassign_licenses">
                                    Non, ne pas attribuer automatiquement les licences
                                </label>

                            </div>
                        </div> <!--/form-group-->

                        <!-- activated -->
                        <div class="form-group">
                            <div class="col-sm-3 control-label">
                                Connexion activée
                            </div>
                            <div class="col-sm-9">

                                    <label for="no_change_activated" class="form-control">
                                        <input type="radio" name="activated" id="no_change_activated" value="" checked aria-label="no_change_activated">
                                        Ne pas modifier
                                    </label>
                                    <label for="activated" class="form-control">
                                        <input type="radio" name="activated" id="activated" value="1" aria-label="activated">
                                        Activer le compte
                                    </label>
                                    <label for="deactivated" class="form-control">
                                        <input type="radio" name="activated" id="deactivated" value="0" aria-label="deactivated">
                                        Désactiver le compte
                                    </label>

                            </div>
                        </div> <!--/form-group-->


                        <!--  Groups -->
                        <div class="form-group{{ $errors->has('groups') ? ' has-error' : '' }}">
                            <label class="col-md-3 control-label" for="groups"> Groupes</label>
                            <div class="col-md-6">
                                @if ((config('app.lock_passwords') || (!Auth::user()->isSuperUser())))
                                    <span class="help-block">Les appartenances aux groupes ne peuvent pas être modifiées dans la version de démonstration.</p>
                                @else
                                    <div class="controls">
                                        <select name="groups[]" id="groups[]" multiple="multiple" class="form-control" aria-label="groups">
                                        <option value="">Retirer toutes les appartenances aux groupes </option>

                                  @foreach ($groups as $id => $group)
                                        <option value="{{ $id }}">{{ $group }} </option>
                                    @endforeach
                        </select>

                        <span class="help-block">
                          Sélectionnez les groupes auxquels ces utilisateurs doivent appartenir. Appuyez sur Ctrl+clic (ou Cmd+clic sur Mac) pour sélectionner plusieurs groupes. Laissez vide pour conserver les appartenances actuelles.
                        </span>
                      </div> <!--/controls-->
                        @endif
                    </div> <!--/col-md-5-->
                    </div>


                        <!-- Start Date -->
                        <div class="form-group {{ $errors->has('start_date') ? ' has-error' : '' }}">
                            <label for="start_date" class="col-md-3 control-label">Date de début</label>
                            <div class="col-md-4">
                                <div class="input-group date" data-provide="datepicker" data-date-format="yyyy-mm-dd"  data-autoclose="true">
                                    <input type="text" class="form-control" placeholder="Date de début" name="start_date" id="start_date" value="{{ old('start_date') }}">
                                    <span class="input-group-addon"><x-icon type="calendar" /></span>
                                </div>
                                {!! $errors->first('start_date', '<span class="alert-msg"><i class="fas fa-times"></i> :message</span>') !!}
                            </div>
                            <div class="col-md-5">
                                <label class="form-control">
                                    <input type="checkbox" name="null_start_date" value="1" />
                                    Définir comme vide pour {{ count($users) }} utilisateur(s)
                                </label>
                            </div>
                        </div>

                        <!-- End Date -->
                        <div class="form-group {{ $errors->has('end_date') ? ' has-error' : '' }}">
                            <label for="end_date" class="col-md-3 control-label">Date de fin</label>
                            <div class="col-md-4">
                                <div class="input-group date" data-provide="datepicker" data-date-format="yyyy-mm-dd"  data-autoclose="true">
                                    <input type="text" class="form-control" placeholder="Date de fin" name="end_date" id="end_date" value="{{ old('end_date') }}">
                                    <span class="input-group-addon"><x-icon type="calendar" /></span>
                                </div>
                                {!! $errors->first('end_date', '<span class="alert-msg"><i class="fas fa-times"></i> :message</span>') !!}
                            </div>
                            <div class="col-md-5">
                                <label class="form-control">
                                    <input type="checkbox" name="null_end_date" value="1" />
                                    Définir comme vide pour {{ count($users) }} utilisateur(s)
                                </label>
                            </div>
                        </div>


                        @foreach ($users as $user)
                            <input type="hidden" name="ids[{{ $user->id }}]" value="{{ $user->id }}">
                        @endforeach
                    </div> <!--/.box-body-->

                    <div class="box-footer text-right">
                        <a class="btn btn-link pull-left" href="{{ URL::previous() }}">Annuler</a>

                        <button type="submit" class="btn btn-success"{{ (config('app.lock_passwords') ? ' disabled' : '') }}>
                            <x-icon type="checkmark" />
                            Mettre à jour
                        </button>

                    </div><!-- /.box-footer -->
                </div> <!--/.box.box-default-->
            </form>
        </div> <!--/.col-md-8-->
    </div>
@stop
