@extends('layouts/default')

{{-- Page title --}}
@section('title')
    Paramètres généraux
    @parent
@stop

@section('header_right')
    <a href="{{ route('settings.index') }}" class="btn btn-primary"> Retour</a>
@stop


{{-- Page content --}}
@section('content')

    <form method="POST" autocomplete="off" class="form-horizontal" role="form" id="create-form">
    <!-- CSRF Token -->
    {{csrf_field()}}

    <div class="row">
        <div class="col-sm-10 col-sm-offset-1 col-md-8 col-md-offset-2">


            <div class="panel box box-default">
                <div class="box-header with-border">
                    <h2 class="box-title">
                        <x-icon type="general-settings"/>
                        Paramètres généraux
                    </h2>
                </div>

               <div class="box-body">

                   <div class="col-md-12">

                       <fieldset class="bottom-padded">
                           <legend class="highlight">
                               Portée et périmètre
                           </legend>
                            <!-- Support multi-sociétés -->
                            <div class="form-group {{ $errors->has('full_multiple_companies_support') ? 'error' : '' }}">
                                <div class="col-md-8 col-md-offset-3">
                                    <label class="form-control">
                                        <input type="checkbox" name="full_multiple_companies_support" value="1" @checked(old('full_multiple_companies_support', $setting->full_multiple_companies_support)) aria-label="full_multiple_companies_support" />
                                        Activer le support multi-sociétés
                                    </label>
                                    {!! $errors->first('full_multiple_companies_support', '<span class="alert-msg" aria-hidden="true">:message</span>') !!}
                                    <p class="help-block">
                                        Activez cette option pour permettre aux utilisateurs d'être associés à des sociétés spécifiques. Les utilisateurs ne verront que les équipements, licences, etc. appartenant à leur société.
                                    </p>
                                </div>
                            </div>
                            <!-- /.form-group -->

                            <!-- Scope Locations with Full Multiple Companies Support -->
                            <div class="form-group {{ $errors->has('scope_locations_fmcs') ? 'error' : '' }}">
                                <div class="col-md-8 col-md-offset-3">
                                    <livewire:location-scope-check />
                                </div>
                            </div>
                            <!-- /.form-group -->

                       </fieldset>

                       <fieldset class="bottom-padded">
                           <legend class="highlight">
                               Formats et conventions
                           </legend>

                           <!-- Domaine email -->
                           <div class="form-group {{ $errors->has('email_domain') ? 'error' : '' }}">
                               <div class="col-md-3">
                                   <label for="email_domain">Domaine de l'email</label>
                               </div>
                               <div class="col-md-8">
                                   <input class="form-control" placeholder="exemple.com" name="email_domain" type="text" value="{{ old('email_domain', $setting->email_domain) }}" id="email_domain">
                                   <span class="help-block">Utilisé pour générer des adresses email lors de l'importation d'utilisateurs.</span>
                                   {!! $errors->first('email_domain', '<span class="alert-msg" aria-hidden="true">:message</span>') !!}
                               </div>
                           </div>


                           <!-- Format d'email -->
                           <div class="form-group {{ $errors->has('email_format') ? 'error' : '' }}">
                               <div class="col-md-3">
                                   <label for="email_format">Format d'email</label>
                               </div>
                               <div class="col-md-8">
                                   {!! Form::email_format('email_format', old('email_format', $setting->email_format), 'select2') !!}
                                   {!! $errors->first('email_format', '<span class="alert-msg" aria-hidden="true">:message</span>') !!}
                               </div>
                           </div>

                           <!-- Format de nom d'utilisateur -->
                           <div class="form-group {{ $errors->has('username_format') ? 'error' : '' }}">
                               <div class="col-md-3">
                                   <label for="username_format">Format du nom d'utilisateur</label>
                               </div>
                               <div class="col-md-8">
                                   {!! Form::username_format('username_format', old('username_format', $setting->username_format), 'select2') !!}
                                   {!! $errors->first('username_format', '<span class="alert-msg" aria-hidden="true">:message</span>') !!}

                                   <p class="help-block">
                                       {{ trans('admin/settings/general.username_format_help') }}
                                   </p>
                               </div>
                           </div>

                       </fieldset>


                       <fieldset class="bottom-padded">
                           <legend class="highlight">
                               Profils utilisateurs
                           </legend>
                           <!-- Modification du profil utilisateur -->
                           <div class="form-group">
                               <div class="col-md-8 col-md-offset-3">
                                   <label class="form-control">
                                       <input type="checkbox" value="1" name="profile_edit" {{ (old('profile_edit', $setting->profile_edit)) == '1' ? ' checked="checked"' : '' }} aria-label="profile_edit">
                                       Permettre aux utilisateurs de modifier leur propre profil
                                   </label>
                                   <p class="help-block">Si désactivé, les utilisateurs devront contacter un administrateur pour modifier leur profil.</p>
                               </div>
                           </div>
                       </fieldset>

                       <fieldset class="bottom-padded">
                           <legend class="highlight">
                               CLA (Contrat de Licence Utilisateur)
                           </legend>

                           <!-- Exiger une signature pour acceptation -->
                           <div class="form-group {{ $errors->has('require_accept_signature') ? 'error' : '' }}">
                               <div class="col-md-8 col-md-offset-3">
                                   <label class="form-control">
                                       <input type="checkbox" name="require_accept_signature" value="1" @checked(old('require_accept_signature', $setting->require_accept_signature)) />
                                       Exiger une signature électronique pour l'acceptation du CLA
                                   </label>
                                   {!! $errors->first('require_accept_signature', '<span class="alert-msg" aria-hidden="true">:message</span>') !!}
                                   <p class="help-block">Exiger que les utilisateurs signent électroniquement l'accord de licence pour accepter les équipements.</p>
                               </div>
                           </div>
                           <!-- /.form-group -->

                           <!-- CLA par défaut -->
                           <div class="form-group {{ $errors->has('default_eula_text') ? 'error' : '' }}">
                               <div class="col-md-3">
                                   <label for="default_eula_text">Texte du CLA par défaut</label>
                               </div>
                               <div class="col-md-8">
                                   <x-input.textarea
                                           name="default_eula_text"
                                           :value="old('default_eula_text', $setting->default_eula_text)"
                                           placeholder="Entrez le texte du contrat de licence par défaut..."
                                   />
                                   {!! $errors->first('default_eula_text', '<span class="alert-msg" aria-hidden="true">:message</span>') !!}
                                   <p class="help-block">Ce texte sera affiché lors de la vérification des équipements. Laissez vide pour ne pas afficher de CLA.</p>
                                   <p class="help-block">Le formatage Markdown est supporté pour la mise en forme du texte.</p>
                               </div>
                           </div>

                       </fieldset>

                       <fieldset class="bottom-padded">
                           <legend class="highlight">Affichage général</legend>

                           <!-- Taille des miniatures -->
                           <div class="form-group {{ $errors->has('thumbnail_max_h') ? 'error' : '' }}">
                               <div class="col-md-3">
                                   <label for="thumbnail_max_h">Hauteur maximale des miniatures (en pixels)</label>
                               </div>
                               <div class="col-md-8">
                                   <input class="form-control" style="max-width: 100px;" placeholder="50" maxlength="3" name="thumbnail_max_h" type="number" value="{{ old('thumbnail_max_h', ($setting->thumbnail_max_h ?? '25')) }}" id="thumbnail_max_h">
                                   <p class="help-block">Définit la hauteur maximale des miniatures d'images dans les listes.</p>
                                   {!! $errors->first('thumbnail_max_h', '<span class="alert-msg" aria-hidden="true">:message</span>') !!}
                               </div>
                           </div>

                           <!-- Préférences de la liste des modèles -->
                           <div class="form-group {{ $errors->has('show_in_model_list') ? 'error' : '' }}">
                               <div class="col-md-3">
                                   <strong>Colonnes à afficher dans la liste des modèles</strong>
                               </div>
                               <div class="col-md-8">
                                   <label class="form-control">
                                       <input type="checkbox" name="show_in_model_list[]" value="image" @checked(old('show_in_model_list', $snipeSettings->modellistCheckedValue('image')))/>
                                       Image
                                   </label>
                                   <label class="form-control">
                                       <input type="checkbox" name="show_in_model_list[]" value="category" @checked(old('show_in_model_list', $snipeSettings->modellistCheckedValue('category')))/>
                                       Catégorie
                                   </label>
                                   <label class="form-control">
                                       <input type="checkbox" name="show_in_model_list[]" value="manufacturer" @checked(old('show_in_model_list', $snipeSettings->modellistCheckedValue('manufacturer'))) aria-label="show_in_model_list"/>
                                       Fabricant
                                   </label>
                                   <label class="form-control">
                                       <input type="checkbox" name="show_in_model_list[]" value="model_number" @checked(old('show_in_model_list', $snipeSettings->modellistCheckedValue('model_number'))) aria-label="show_in_model_list"/>
                                       Numéro de modèle
                                   </label>
                               </div>
                           </div>

                           <!-- Activation des raccourcis clavier -->
                           <div class="form-group {{ $errors->has('shortcuts_enabled') ? 'error' : '' }}">
                               <div class="col-md-8 col-md-offset-3">
                                   <label class="form-control">
                                       <input type="checkbox" name="shortcuts_enabled" value="1" {{ old('shortcuts_enabled', $setting->shortcuts_enabled) ? 'checked' : '' }}>
                                       Activer les raccourcis clavier
                                   </label>
                                   {!! $errors->first('shortcuts_enabled', '<span class="alert-msg" aria-hidden="true">:message</span>') !!}
                                   <p class="help-block">Active les raccourcis clavier pour une navigation plus rapide. Appuyez sur <kbd>?</kbd> pour voir la liste des raccourcis disponibles.</p>
                               </div>
                           </div>

                           <!-- Afficher les éléments archivés dans les listes -->
                           <div class="form-group {{ $errors->has('show_archived_in_list') ? 'error' : '' }}">
                               <div class="col-md-8 col-md-offset-3">
                                   <label class="form-control">
                                       <input type="checkbox" name="show_archived_in_list" value="1" @checked(old('show_archived_in_list', $setting->show_archived_in_list)) aria-label="show_archived_in_list" />
                                       Afficher les éléments archivés dans les listes
                                   </label>
                                   {!! $errors->first('show_archived_in_list', '<span class="alert-msg" aria-hidden="true">:message</span>') !!}
                                   <p class="help-block">Affiche les éléments marqués comme archivés dans les résultats de recherche et les listes.</p>
                               </div>
                           </div>

                           <!-- Afficher les actifs assignés -->
                           <div class="form-group {{ $errors->has('show_assigned_assets') ? 'error' : '' }}">
                               <div class="col-md-8 col-md-offset-3">
                                   <label class="form-control">
                                       <input type="checkbox" name="show_assigned_assets" value="1" @checked(old('show_assigned_assets', $setting->show_assigned_assets)) />
                                       Afficher les équipements déjà assignés
                                   </label>
                                   <p class="help-block">Affiche les équipements déjà assignés dans les menus déroulants de sélection d'équipements.</p>
                                   {!! $errors->first('show_assigned_assets', '<span class="alert-msg">:message</span>') !!}
                               </div>
                           </div>

                       </fieldset>


                       <fieldset class="bottom-padded">
                           <legend class="highlight">
                               Configuration des emails
                           </legend>

                           <!-- Test d'envoi d'email -->
                           <div class="form-group">
                               <div class="col-md-3">
                                   <label for="login_note">Tester l'envoi d'emails</label>
                               </div>
                               <div class="col-md-8" id="mailtestrow">
                                   <a class="btn btn-default btn-sm pull-left" id="mailtest" style="margin-right: 10px;">
                                       Envoyer un email de test</a>
                                   <span id="mailtesticon"></span>
                                   <span id="mailtestresult"></span>
                                   <span id="mailteststatus"></span>
                               </div>
                               <div class="col-md-8 col-md-offset-3">
                                   <div id="mailteststatus-error" class="text-danger"></div>
                               </div>
                               <div class="col-md-8 col-md-offset-3">
                                   <div class="help-block">
                                       <p>Un email de test sera envoyé à l'adresse de réponse par défaut : {{ config('mail.reply_to.address') }}</p>
                                   </div>
                               </div>
                           </div>

                           <!-- Afficher les images dans les emails -->
                           <div class="form-group {{ $errors->has('show_images_in_email') ? 'error' : '' }}">
                               <div class="col-md-8 col-md-offset-3">
                                   <label class="form-control">
                                       <input type="checkbox" name="show_images_in_email" value="1" @checked(old('show_images_in_email', $setting->show_images_in_email)) />
                                       Afficher les images dans les emails
                                       {!! $errors->first('show_images_in_email', '<span class="alert-msg" aria-hidden="true">:message</span>') !!}
                                   </label>
                                   <p class="help-block">Activez cette option pour afficher automatiquement les images dans les emails (par défaut, les images sont masquées pour des raisons de sécurité).</p>
                               </div>
                           </div>

                       </fieldset>


                       <fieldset name="checkin-preferences" class="bottom-padded">
                           <legend class="highlight">
                               Préférences de gestion des équipements
                           </legend>

                           <!-- Exiger des notes lors du check-in/check-out -->
                           <div class="form-group">
                               <div class="col-md-8 col-md-offset-3">
                                   <label class="form-control">
                                       <input type="checkbox" value="1" name="require_checkinout_notes" {{ (old('require_checkinout_notes', $setting->require_checkinout_notes)) == '1' ? ' checked="checked"' : '' }} aria-label="require_checkinout_notes">
                                       Exiger des notes lors du check-in/check-out
                                   </label>
                                   <p class="help-block">Oblige les utilisateurs à saisir une note expliquant la raison du check-in ou du check-out d'un équipement.</p>
                               </div>
                           </div>


                       </fieldset>



                       <fieldset name="dashboard" class="bottom-padded">
                           <legend class="highlight">
                               Tableau de bord et page de connexion
                           </legend>

                           <!-- Message de connexion -->
                           <div class="form-group {{ $errors->has('login_note') ? 'error' : '' }}">
                               <div class="col-md-3">
                                   <label for="login_note">Message de bienvenue sur la page de connexion</label>
                               </div>
                               <div class="col-md-8">
                                   @if (config('app.lock_passwords'))
                                       <textarea class="form-control disabled" name="login_note" placeholder="Saisissez un message à afficher sur la page de connexion..." rows="2" aria-label="login_note" readonly>{{ old('login_note', $setting->login_note) }}</textarea>
                                       {!! $errors->first('login_note', '<span class="alert-msg" aria-hidden="true">:message</span>') !!}
                                       <p class="text-warning"><i class="fas fa-lock"></i> Fonctionnalité désactivée</p>
                                   @else
                                       <textarea class="form-control" name="login_note" aria-label="login_note" placeholder="Saisissez un message à afficher sur la page de connexion..." rows="2">{{ old('login_note', $setting->login_note) }}</textarea>
                                       {!! $errors->first('login_note', '<span class="alert-msg" aria-hidden="true">:message</span>') !!}
                                   @endif
                                   <p class="help-block">Ce message s'affichera sur la page de connexion. Le formatage Markdown est supporté.</p>
                               </div>
                           </div>

                           <!-- Type de graphique du tableau de bord -->
                           <div class="form-group {{ $errors->has('dash_chart_type') ? 'error' : '' }}">
                               <div class="col-md-3">
                                   <label for="show_in_model_list">Type de graphique à secteurs</label>
                               </div>
                               <div class="col-md-8">
                                   <x-input.select
                                       name="dash_chart_type"
                                       :options="['name' => 'Nom du statut', 'type' => 'Type de statut']"
                                       :selected="old('dash_chart_type', $setting->dash_chart_type)"
                                       style="width: 80%"
                                   />
                                   <p class="help-block">Définit comment les données sont regroupées dans le graphique du tableau de bord.</p>
                               </div>
                           </div>

                           <!-- Message du tableau de bord -->
                           <div class="form-group {{ $errors->has('dashboard_message') ? 'error' : '' }}">
                               <div class="col-md-3">
                                   <label for="dashboard_message">Message du tableau de bord</label>
                               </div>
                               <div class="col-md-8">
                                   @if (config('app.lock_passwords'))
                                       <textarea class="form-control disabled" name="login_note" placeholder="Saisissez un message à afficher en haut du tableau de bord..." rows="2" aria-label="dashboard_message" readonly>{{ old('dashboard_message', $setting->login_note) }}</textarea>
                                       {!! $errors->first('dashboard_message', '<span class="alert-msg" aria-hidden="true">:message</span>') !!}
                                       <p class="text-warning"><i class="fas fa-lock"></i> Fonctionnalité désactivée</p>
                                   @else
                                       <textarea class="form-control" aria-label="dashboard_message" name="dashboard_message" rows="2">{{ old('login_note', $setting->dashboard_message) }}</textarea>
                                       {!! $errors->first('dashboard_message', '<span class="alert-msg" aria-hidden="true">:message</span>') !!}
                                   @endif
                                   <p class="help-block">
                                       Ce message s'affichera en haut du tableau de bord. Idéal pour les annonces importantes.
                                       <br>Le formatage Markdown est supporté pour la mise en forme du texte.
                                   </p>
                               </div>
                           </div>
                       </fieldset>


                       <fieldset class="bottom-padded">
                           <legend class="highlight">
                               Divers
                           </legend>

                           <!-- Lien vers la politique de confidentialité -->
                           <div class="form-group {{ $errors->has('privacy_policy_link') ? 'error' : '' }}">
                               <div class="col-md-3">
                                   <label for="privacy_policy_link">Lien vers la politique de confidentialité</label>
                               </div>
                               <div class="col-md-8">
                                   @if (config('app.lock_passwords'))
                                       <input class="form-control disabled" disabled="disabled" name="privacy_policy_link" type="text" id="privacy_policy_link" value="{{ old('privacy_policy_link', $setting->privacy_policy_link) }}">
                                   @else
                                       <input class="form-control" name="privacy_policy_link" type="text" id="privacy_policy_link" value="{{ old('privacy_policy_link', $setting->privacy_policy_link) }}" placeholder="https://exemple.com/politique-de-confidentialite">
                                   @endif

                                   <span class="help-block">URL complète vers votre politique de confidentialité. Ce lien sera affiché dans le pied de page de l'application.</span>
                                   {!! $errors->first('privacy_policy_link', '<span class="alert-msg" aria-hidden="true">:message</span>') !!}

                                   @if (config('app.lock_passwords')===true)
                                       <p class="text-warning"><i class="fas fa-lock"></i> Fonctionnalité désactivée</p>
                                   @endif
                               </div>
                           </div>
                           
                               <!-- Depreciation method -->
                               <div class="form-group {{ $errors->has('depreciation_method') ? 'error' : '' }}">
                                   <div class="col-md-3">
                                       <label for="depreciation_method">{{ trans('admin/depreciations/general.depreciation_method') }}</label>
                                   </div>
                                   <div class="col-md-8">
                                       <x-input.select
                                           name="depreciation_method"
                                           id="depreciation_method"
                                           :options="[
                                               'default' => 'Amortissement linéaire standard', 
                                               'half_1' => 'Demi-année (1ère année complète)', 
                                               'half_2' => 'Demi-année (1ère année réduite)'
                                           ]"
                                           :selected="old('depreciation_method', $setting->depreciation_method)"
                                           style="width: 80%"
                                       />
                                   </div>
                               </div>
                               <!-- /.form-group -->

                               <!-- unique serial -->
                               <div class="form-group">
                                   <div class="col-md-8 col-md-offset-3">
                                       <label class="form-control">
                                           <input type="checkbox" name="unique_serial" value="1" @checked(old('unique_serial', $setting->unique_serial)) />
                                           Numéros de série uniques requis
                                           {!! $errors->first('unique_serial', '<span class="alert-msg" aria-hidden="true">:message</span>') !!}
                                       </label>

                                       <p class="help-block">
                                           Si activé, chaque numéro de série devra être unique dans le système. Cette option est recommandée pour une meilleure traçabilité des actifs.
                                       </p>
                                   </div>
                               </div>

                           <!-- Manager View -->
                           <div class="form-group {{ $errors->has('manager_view_enabled') ? 'error' : '' }}">
                               <div class="col-md-3">
                                   <strong>Vue gestionnaire</strong>
                               </div>
                               <div class="col-md-8">
                                   <label class="form-control">
                                       <input type="checkbox" value="1" name="manager_view_enabled" {{ (old('manager_view_enabled', $setting->manager_view_enabled)) == '1' ? ' checked="checked"' : '' }} aria-label="manager_view_enabled">
                                       Activer la vue gestionnaire
                                   </label>
                                   <p class="help-block">
                                       Permet aux responsables d'accéder à un tableau de bord simplifié avec une vue d'ensemble de leurs équipements et demandes en attente.
                                   </p>
                                   {!! $errors->first('manager_view_enabled', '<span class="alert-msg" aria-hidden="true">:message</span>') !!}
                               </div>
                           </div>
                           <!-- /.form-group -->

                       </fieldset>


                   </div> <!--/.box-body-->
            </div> <!--/.box-body-->
            <div class="box-footer">
                <div class="text-left col-md-6">
                    <a class="btn btn-link text-left" href="{{ route('settings.index') }}">Annuler</a>
                </div>
                <div class="text-right col-md-6">
                    <button type="submit" class="btn btn-primary"><x-icon type="checkmark" /> Enregistrer</button>
                </div>

            </div>
            </div>

        </div> <!-- /box -->
    </div> <!-- /.col-md-8-->


    </form>

@stop

@section('moar_scripts')
    <!-- bootstrap color picker -->
    <script nonce="{{ csrf_token() }}">
        //color picker with addon
        $(".header-color").colorpicker();
        // toggle the disabled state of asset id prefix
        $('#auto_increment_assets').on('ifChecked', function(){
            $('#auto_increment_prefix').prop('disabled', false).focus();
        }).on('ifUnchecked', function(){
            $('#auto_increment_prefix').prop('disabled', true);
        });


        // Test Mail
        $("#mailtest").click(function(){
            $("#mailtestrow").removeClass('text-success');
            $("#mailtestrow").removeClass('text-danger');
            $("#mailtesticon").html('');
            $("#mailteststatus").html('');
            $('#mailteststatus-error').html('');
            $("#mailtesticon").html('<i class="fas fa-spinner spin"></i> Envoi du test en cours...');
            $.ajax({
                url: '{{ route('api.settings.mailtest') }}',
                type: 'POST',
                headers: {
                    "X-Requested-With": 'XMLHttpRequest',
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
                },
                data: {},
                dataType: 'json',

                success: function (data) {
                    console.dir(data);
                    $("#mailtesticon").html('');
                    $("#mailteststatus").html('');
                    $('#mailteststatus-error').html('');
                    $("#mailteststatus").removeClass('text-danger');
                    $("#mailteststatus").addClass('text-success');
                    if (data.message) {
                        $("#mailteststatus").html('<i class="fas fa-check text-success"></i> ' + data.message);
                    } else {
                        $("#mailteststatus").html('<i class="fas fa-check text-success"></i> {{ trans('admin/settings/message.mail.success') }}');
                    }
                },

                error: function (data) {

                    $("#mailtesticon").html('');
                    $("#mailteststatus").html('');
                    $('#mailteststatus-error').html('');
                    $("#mailteststatus").removeClass('text-success');
                    $("#mailteststatus").addClass('text-danger');
                    $("#mailtesticon").html('<i class="fas fa-exclamation-triangle text-danger"></i>');
                    $('#mailteststatus').html('{{ trans('admin/settings/message.mail.error') }}');
                    if (data.responseJSON) {
                        if (data.responseJSON.messages) {
                            $('#mailteststatus-error').html('Error: ' + data.responseJSON.messages);
                        } else {
                            $('#mailteststatus-error').html('{{ trans('admin/settings/message.mail.additional') }}');
                        }
                    } else {
                        console.dir(data);
                    }

                }


            });
        });

    </script>
@stop
