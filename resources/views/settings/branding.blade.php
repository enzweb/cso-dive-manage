@extends('layouts/default')

{{-- Page title --}}
@section('title')
    Personnalisation de la marque
    @parent
@stop

@section('header_right')
    <a href="{{ route('settings.index') }}" class="btn btn-primary"> Retour</a>
@stop


{{-- Page content --}}
@section('content')

    <style>
        .checkbox label {
            padding-right: 40px;
        }
    </style>


    <form
        method="POST"
        action="{{ route('settings.branding.save') }}"
        accept-charset="UTF-8"
        autocomplete="off"
        class="form-horizontal"
        role="form"
        id="create-form"
        enctype="multipart/form-data"
        novalidate="novalidate"
    >
    <!-- CSRF Token -->
    {{csrf_field()}}

    <div class="row">
        <div class="col-sm-10 col-sm-offset-1 col-md-8 col-md-offset-2">


            <div class="panel box box-default">
                <div class="box-header with-border">
                    <h2 class="box-title">
                        <x-icon type="branding"/>
                         Marque
                    </h2>
                </div>
                <div class="box-body">


                    <div class="col-md-12">

                        <fieldset name="logo-preferences" class="bottom-padded">
                            <legend class="highlight">
                                {{ trans('admin/settings/general.legends.logos') }}
                            </legend>

                            <!-- Site name -->
                            <div class="form-group {{ $errors->has('site_name') ? 'error' : '' }}">

                                <div class="col-md-3">
                                    <label for="site_name">Nom du site</label>
                                </div>
                                <div class="col-md-7 required">
                                    @if (config('app.lock_passwords')===true)
                                        <input class="form-control" disabled="disabled" placeholder="Snipe-IT Asset Management" name="site_name" type="text" value="{{ old('site_name', $setting->site_name) }}" id="site_name">
                                        <p class="text-warning">
                                            <x-icon type="locked" />
                                            {{ trans('general.feature_disabled') }}</p>
                                    @else
                                        <input class="form-control" placeholder="Snipe-IT Asset Management" required="required" name="site_name" type="text" value="{{ old('site_name', $setting->site_name) }}" id="site_name">
                                    @endif
                                    {!! $errors->first('site_name', '<span class="alert-msg" aria-hidden="true">:message</span>') !!}
                                </div>
                            </div>

                            @php
                                $optionTypes = trans('admin/settings/general.logo_option_types');
                            @endphp

                            <!-- Branding -->
                            <div class="form-group {{ $errors->has('brand') ? 'error' : '' }}">
                                <div class="col-md-3">
                                    <label for="brand">Style de la marque web</label>
                                </div>
                                <div class="col-md-9">
                                    <x-input.select
                                        name="brand"
                                        id="brand"
                                        :options="[
                                            '1' => 'Texte uniquement',
                                            '2' => 'Logo uniquement',
                                            '3' => 'Logo et texte',
                                        ]"
                                        :selected="old('brand', $setting->brand)"
                                        class="form-control"
                                        style="width: 150px"
                                    />
                                    {!! $errors->first('brand', '<span class="alert-msg" aria-hidden="true">:message</span>') !!}
                                </div>
                            </div>

                            <!-- Logo -->
                        @include('partials/forms/edit/uploadLogo', [
                            "logoVariable" => "logo",
                            "logoId" => "uploadLogo",
                            "logoLabel" => "Logo du site",
                            "logoClearVariable" => "clear_logo",
                            "helpBlock" => "Les logos doivent être des fichiers .png ou .jpg, .gif, .svg, .webp ou .avif d'une taille inférieure à 10 Mo.",
                        ])

                        <!-- Email Logo -->
                        @include('partials/forms/edit/uploadLogo', [
                            "logoVariable" => "email_logo",
                            "logoId" => "uploadEmailLogo",
                            "logoLabel" => "Logo pour les emails",
                            "logoClearVariable" => "clear_email_logo",
                            "helpBlock" => "Les images doivent être des fichiers .png ou .jpg, .gif, .svg, .webp ou .avif d'une taille inférieure à 10 Mo.",
                        ])

                        <!-- Label Logo -->
                        @include('partials/forms/edit/uploadLogo', [
                            "logoVariable" => "label_logo",
                            "logoId" => "uploadLabelLogo",
                            "logoLabel" => "Logo pour les étiquettes",
                            "logoClearVariable" => "clear_label_logo",
                            "helpBlock" => "Les images doivent être des fichiers .png ou .jpg, .gif, .svg, .webp ou .avif d'une taille inférieure à 10 Mo.",
                        ])

                        <!-- PDF Logo -->
                        @include('partials/forms/edit/uploadLogo', [
                            "logoVariable" => "acceptance_pdf_logo",
                            "logoId" => "acceptancePdfEmailLogo",
                            "logoLabel" => "Logo pour les PDF d'acceptation",
                            "logoClearVariable" => "clear_acceptance_pdf_logo",
                            "helpBlock" => "Les images doivent être des fichiers .png ou .jpg, .gif, .svg, .webp ou .avif d'une taille inférieure à 10 Mo.",
                        ])

                        <!-- Favicon -->
                        @include('partials/forms/edit/uploadLogo', [
                            "logoVariable" => "favicon",
                            "logoId" => "uploadFavicon",
                            "logoLabel" => "Favicon",
                            "logoClearVariable" => "clear_favicon",
                            "helpBlock" => "Taille recommandée : 16x16 ou 32x32 pixels. Formats acceptés : .ico, .png, .gif, .jpg, .svg",
                            "allowedTypes" => "image/x-icon,image/gif,image/jpeg,image/png,image/svg,image/svg+xml,image/vnd.microsoft.icon",
                            "maxSize" => 20000
                        ])

                        <!-- Default Avatar -->
                        @include('partials/forms/edit/uploadLogo', [
                            "logoVariable" => "default_avatar",
                            "logoId" => "defaultAvatar",
                            "logoLabel" => "Avatar par défaut",
                            "logoClearVariable" => "clear_default_avatar",
                            "logoPath" => "avatars/",
                            "helpBlock" => "Cette image sera affichée pour les utilisateurs qui n'ont pas téléchargé d'avatar. Les images doivent être des fichiers .png ou .jpg, .gif, .svg, .webp ou .avif d'une taille inférieure à 10 Mo.",
                        ])

                            @if (($setting->default_avatar == '') || (($setting->default_avatar == 'default.png') && (Storage::disk('public')->missing('default.png'))))
                            <!-- Restore Default Avatar -->
                            <div class="form-group">

                                <div class="col-md-9 col-md-offset-3">
                                    <label class="form-control">
                                        <input type="checkbox" name="restore_default_avatar" value="1" @checked(old('restore_default_avatar', $setting->restore_default_avatar)) />
                                        <span>{!! trans('admin/settings/general.restore_default_avatar', ['default_avatar'=> Storage::disk('public')->url('default.png')]) !!}</span>
                                    </label>
                                    <p class="help-block">
                                        {{ trans('admin/settings/general.restore_default_avatar_help') }}
                                    </p>
                                </div>
                            </div>
                            @endif

                            <!-- Chargement des images distantes -->
                            <div class="form-group {{ $errors->has('load_remote') ? 'error' : '' }}">
                                <div class="col-md-3">
                                    <strong>Charger les images distantes</strong>
                                </div>
                                <div class="col-md-9">
                                    <label class="form-control">
                                        <input type="checkbox" name="load_remote" value="1" @checked(old('load_remote', $setting->load_remote)) />
                                        Oui
                                        {!! $errors->first('load_remote', '<span class="alert-msg" aria-hidden="true">:message</span>') !!}
                                    </label>

                                    <p class="help-block">
                                        Permet le chargement des images distantes (Gravatar, etc.) depuis des serveurs externes. Si désactivé, seules les images téléversées localement seront affichées.
                                    </p>

                                </div>
                            </div>


                            <!-- Inclure le logo dans les impressions -->
                            <div class="form-group">
                                <div class="col-md-3">
                                    <strong>Inclure le logo dans les impressions</strong>
                                </div>
                                <div class="col-md-9">
                                    <label class="form-control">
                                        <input type="checkbox" name="logo_print_assets" value="1" @checked(old('logo_print_assets', $setting->logo_print_assets)) aria-label="logo_print_assets"/>
                                        Inclure le logo du site dans les impressions et les exports PDF des actifs
                                    </label>
                                </div>
                            </div>


                            <!-- Afficher les URLs dans les emails -->
                            <div class="form-group">
                                <div class="col-md-3">
                                    <strong>Afficher les liens dans les emails</strong>
                                </div>
                                <div class="col-md-9">
                                    <label class="form-control">
                                        <input type="checkbox" name="show_url_in_emails" value="1" @checked(old('show_url_in_emails', $setting->show_url_in_emails)) aria-label="show_url_in_emails" />
                                        Oui
                                    </label>
                                    <p class="help-block">Affiche les liens cliquables complets dans les emails au lieu de les cacher derrière un texte. Utile pour les clients de messagerie qui ne prennent pas en charge correctement les liens HTML.</p>
                                </div>
                            </div>
                        </fieldset>
                        <!-- colors and skins -->

                        <fieldset name="color-preferences" class="bottom-padded">
                            <legend class="highlight">
                                {{ trans('admin/settings/general.legends.colors') }}
                            </legend>

                            <!-- Header color -->
                            <div class="form-group {{ $errors->has('header_color') ? 'error' : '' }}">
                                <div class="col-md-3">
                                    <label for="header_color">Couleur de l'en-tête</label>
                                </div>
                                <div class="col-md-5 col-xs-5 col-sm-3 col-md-4 col-lg-3 col-xl-3">
                                    <div class="input-group header-color">
                                        <input class="form-control" placeholder="#FF0000" aria-label="header_color" name="header_color" type="text" id="header_color" value="{{ old('header_color', ($setting->header_color ?? '#3c8dbc')) }}">
                                        <div class="input-group-addon">
                                            <i class="fa-solid fa-square" style="color: {{ old('header_color', ($setting->header_color ?? '#3c8dbc')) }}"></i>
                                        </div>
                                    </div><!-- /.input group -->
                                    {!! $errors->first('header_color', '<span class="alert-msg" aria-hidden="true">:message</span>') !!}
                                </div>
                            </div>

                            <!-- Skin -->
                            <div class="form-group {{ $errors->has('skin') ? 'error' : '' }}">
                                <div class="col-md-3">
                                    <label for="skin">Thème</label>
                                </div>
                                <div class="col-md-9">
                                    <x-input.skin name="skin" :selected="old('skin', $setting->skin)" />
                                    {!! $errors->first('skin', '<span class="alert-msg" aria-hidden="true">:message</span>') !!}
                                </div>
                            </div>

                            <!-- Custom css -->
                            <div class="form-group {{ $errors->has('custom_css') ? 'error' : '' }}">
                                <div class="col-md-3">
                                    <label for="custom_css">CSS personnalisé</label>
                                </div>
                                <div class="col-md-9">
                                    @if (config('app.lock_passwords')===true)
                                        <x-input.textarea
                                            name="custom_css"
                                            :value="old('custom_css', $setting->custom_css)"
                                            placeholder="{{ trans('admin/settings/general.custom_css_placeholder') }}"
                                            aria-label="custom_css"
                                            disabled
                                        />
                                        {!! $errors->first('custom_css', '<span class="alert-msg" aria-hidden="true">:message</span>') !!}
                                        <p class="text-warning"><i class="fas fa-lock"></i> Fonctionnalité désactivée</p>
                                    @else
                                        <x-input.textarea
                                            name="custom_css"
                                            :value="old('custom_css', $setting->custom_css)"
                                            placeholder="Ajoutez des règles CSS personnalisées"
                                            aria-label="custom_css"
                                        />
                                        {!! $errors->first('custom_css', '<span class="alert-msg" aria-hidden="true">:message</span>') !!}
                                    @endif
                                    <p class="help-block">Ajoutez des règles CSS personnalisées qui seront chargées sur chaque page, ce qui vous permet de personnaliser facilement les couleurs, les polices et d'autres aspects de l'interface.</p>
                                </div>
                            </div>

                            <!-- Allow User Skin -->
                            <div class="form-group">
                                <div class="col-md-9 col-md-offset-3">
                                    <label class="form-control">
                                        <input type="checkbox" name="allow_user_skin" value="1" @checked(old('allow_user_skin', $setting->allow_user_skin))/>
                                        Permettre aux utilisateurs de choisir leur propre thème
                                    </label>
                                    <p class="help-block">Si activé, les utilisateurs pourront choisir leur propre thème dans leurs paramètres de profil.</p>
                                </div>
                            </div>

                        </fieldset>


                            <!-- colors and skins -->

                            <fieldset name="footer-preferences" class="bottom-padded">
                                <legend class="highlight">
                                    Pied de page
                                </legend>

                                <!-- Support Footer -->
                                <div class="form-group {{ $errors->has('support_footer') ? 'error' : '' }}">
                                    <div class="col-md-3">
                                        <label for="support_footer">Lien de support dans le pied de page</label>
                                    </div>
                                    <div class="col-md-9">
                                        @if (config('app.lock_passwords')===true)
                                            <x-input.select
                                                name="support_footer"
                                                id="support_footer"
                                                :options="['on' => 'Activé', 'off' => 'Désactivé', 'admin' => 'Administrateurs uniquement']"
                                                :selected="old('support_footer', $setting->support_footer)"
                                                disabled
                                                class="form-control disabled"
                                                style="width: 150px"
                                            />
                                            <p class="text-warning"><i class="fas fa-lock"></i> Fonctionnalité désactivée</p>
                                        @else
                                            <x-input.select
                                                name="support_footer"
                                                id="support_footer"
                                                :options="['on' => 'Activé', 'off' => 'Désactivé', 'admin' => 'Administrateurs uniquement']"
                                                :selected="old('support_footer', $setting->support_footer)"
                                                class="form-control"
                                                style="width: 150px"
                                            />
                                        @endif


                                        {!! $errors->first('support_footer', '<span class="alert-msg" aria-hidden="true">:message</span>') !!}
                                    </div>
                                </div>


                                <!-- Version Footer -->
                                <div class="form-group {{ $errors->has('version_footer') ? 'error' : '' }}">
                                    <div class="col-md-3">
                                        <label for="version_footer">Version dans le pied de page</label>
                                    </div>
                                    <div class="col-md-9">
                                        @if (config('app.lock_passwords')===true)
                                            <x-input.select
                                                name="version_footer"
                                                id="version_footer"
                                                :options="['on' => 'Activé', 'off' => 'Désactivé', 'admin' => 'Administrateurs uniquement']"
                                                :selected="old('version_footer', $setting->version_footer)"
                                                disabled
                                                class="form-control disabled"
                                                style="width: 150px"
                                            />
                                            <p class="text-warning"><i class="fas fa-lock"></i> Fonctionnalité désactivée</p>
                                        @else
                                            <x-input.select
                                                name="version_footer"
                                                id="version_footer"
                                                :options="['on' => 'Activé', 'off' => 'Désactivé', 'admin' => 'Administrateurs uniquement']"
                                                :selected="old('version_footer', $setting->version_footer)"
                                                class="form-control"
                                                style="width: 150px"
                                            />
                                        @endif

                                        <p class="help-block">Affiche la version de l'application dans le pied de page.</p>
                                        {!! $errors->first('version_footer', '<span class="alert-msg" aria-hidden="true">:message</span>') !!}
                                    </div>
                                </div>

                                <!-- Additional footer -->
                                <div class="form-group {{ $errors->has('footer_text') ? 'error' : '' }}">
                                    <div class="col-md-3">
                                        <label for="footer_text">Texte personnalisé du pied de page</label>
                                    </div>
                                    <div class="col-md-9">
                                        @if (config('app.lock_passwords')===true)
                                            <x-input.textarea
                                                name="footer_text"
                                                :value="old('footer_text', $setting->footer_text)"
                                                rows="4"
                                                aria-labelledby="footer_text"
                                                placeholder="Saisissez le texte à afficher dans le pied de page"
                                                disabled
                                            />
                                            <p class="text-warning"><i class="fas fa-lock"></i> Fonctionnalité désactivée</p>
                                        @else
                                            <x-input.textarea
                                                name="footer_text"
                                                :value="old('footer_text', $setting->footer_text)"
                                                rows="4"
                                                placeholder="Saisissez le texte à afficher dans le pied de page"
                                            />
                                        @endif
                                        <p class="help-block">Ce texte sera affiché dans le pied de page de chaque page. Le HTML est autorisé.</p>
                                        {!! $errors->first('footer_text', '<span class="alert-msg" aria-hidden="true">:message</span>') !!}

                                    </div>
                                </div>
                            </fieldset>



                    </div>

                </div> <!--/.box-body-->
                <div class="box-footer">
                    <div class="text-left col-md-6">
                        <a class="btn btn-link text-left" href="{{ route('settings.index') }}">{{ trans('button.cancel') }}</a>
                    </div>
                    <div class="text-right col-md-6">
                        <button type="submit" class="btn btn-primary"><x-icon type="checkmark" /> {{ trans('general.save') }}</button>
                    </div>

                </div>
            </div> <!-- /box -->
        </div> <!-- /.col-md-8-->
    </div> <!-- /.row-->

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
    </script>
@stop
