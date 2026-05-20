@extends('layouts/default')

{{-- Page title --}}
@section('title')
    Administration
@parent
@stop

@section('header_right')



  <!-- search filter box -->
  <div class="pull-right">


    <form onsubmit="return false;" role="search" aria-label="Admin Options" id="setting-search">
      <div class="btn-group">
        <input id="searchinput" name="search" type="search" class="search form-control" placeholder="Filtrer par mot-clé" aria-label="keyword search">
        <span id="searchclear" class="fas fa-times" aria-hidden="true"></span>
        <button type="submit" disabled style="display: none" aria-hidden="true"></button>
      </div>
    </form>




  </div>
  <!--/ search filter box -->
@stop


{{-- Page content --}}
@section('content')



  <style>
    #searchinput {
      width: 200px;
    }
    #searchclear {
      position: absolute;
      right: 5px;
      top: 0;
      bottom: 0;
      height: 14px;
      margin: auto;
      font-size: 14px;
      cursor: pointer;
      color: #ccc;
    }
  </style>

  <div class="row">
    <!-- search filter list -->
    <div class="list clearfix">

        <div class="col-md-4 col-lg-3 col-sm-6 col-xl-1">
          <div class="admin box box-default">
            <div class="box-body text-center">
              <h5>
              <a href="{{ route('settings.branding.index') }}" class="settings_button">
                <x-icon type="branding" class="fa-4x"/>
                <br><br>
                <span class="name">Marque</span>
                <span class="keywords" aria-hidden="true" style="display:none">{{ trans('admin/settings/general.keywords.brand') }}</span>
              </a>
              </h5>
              <p class="index-block">Personnalisez le logo, le nom du site et d'autres éléments de marque</p>
            </div>
          </div>
        </div>


        <div class="col-md-4 col-lg-3 col-sm-6 col-xl-1">
          <div class="admin box box-default">
            <div class="box-body text-center">
              <h5>
                <a href="{{ route('settings.general.index') }}" class="settings_button">
                  <x-icon type="general-settings" class="fa-4x"/>
                  <br><br>
                  <span class="name">Paramètres généraux</span>
                  <span class="keywords" aria-hidden="true" style="display:none">{{ trans('admin/settings/general.keywords.general_settings') }}</span>
                </a>
              </h5>
              <p class="index-block">Configurez les paramètres généraux de l'application</p>
            </div>
          </div>
        </div>


        <div class="col-md-4 col-lg-3 col-sm-6 col-xl-1">
          <div class="admin box box-default">
            <div class="box-body text-center">
              <h5>
                <a href="{{ route('settings.security.index') }}" class="settings_button">
                  <x-icon type="locked" class="fa-4x"/>
                  <br><br>
                  <span class="name">Sécurité</span>
                  <span class="keywords" aria-hidden="true" style="display:none">{{ trans('admin/settings/general.keywords.security') }}</span>
                </a>
              </h5>
              <p class="index-block">Paramètres de sécurité et de mot de passe</p>
            </div>
          </div>
        </div>

        <div class="col-md-4 col-lg-3 col-sm-6 col-xl-1">
          <div class="admin box box-default">
            <div class="box-body text-center">
              <h5>
                <a href="{{ route('groups.index') }}" class="settings_button">
                  <x-icon type="groups" class="fa-4x"/>
                  <br><br>
                  <span class="name">Groupes</span>
                  <span class="keywords" aria-hidden="true" style="display:none"> {{ trans('admin/settings/general.keywords.groups') }}</span>
                  </a>
              </h5>
              <p class="index-block">Gérez les groupes d'utilisateurs et les autorisations</p>
            </div>
          </div>
        </div>


        <div class="col-md-4 col-lg-3 col-sm-6 col-xl-1">
          <div class="admin box box-default">
            <div class="box-body text-center">
              <h5>
                <a href="{{ route('settings.localization.index') }}" class="settings_button">
                  <x-icon type="globe-us" class="fa-4x"/>
                  <br><br>
                  <span class="name">Localisation</span>
                  <span class="keywords" aria-hidden="true" style="display:none"> {{ trans('admin/settings/general.keywords.localization') }}</span>
                </a>
              </h5>
              <p class="index-block">Paramètres de langue et de fuseau horaire</p>

            </div>
          </div>
        </div>


        <div class="col-md-4 col-lg-3 col-sm-6 col-xl-1">
          <div class="admin box box-default">
            <div class="box-body text-center">
              <h5>
                <a href="{{ route('settings.alerts.index') }}" class="settings_button">
                  <x-icon type="bell" class="fa-4x"/>
                  <br><br>
                  <span class="name">Notifications</span>
                  <span class="keywords" aria-hidden="true" style="display:none"> {{ trans('admin/settings/general.keywords.notifications') }}</span>

                </a>
              </h5>
              <p class="index-block">Configurez les alertes et les notifications</p>
            </div>
          </div>
        </div>

        <div class="col-md-4 col-lg-3 col-sm-6 col-xl-1">
          <div class="admin box box-default">
            <div class="box-body text-center">
              <h5>
                <a href="{{ route('settings.slack.index') }}" class="settings_button">
                  <x-icon type="hashtag" class="fa-4x"/>
                  <br><br>
                  <span class="name">Intégrations</span>
                </a>
              </h5>
              <p class="index-block">Intégrez avec des services tiers via des webhooks</p>
            </div>
          </div>
        </div>

        <div class="col-md-4 col-lg-3 col-sm-6 col-xl-1">
          <div class="admin box box-default">
            <div class="box-body text-center">
              <h5>
                <a href="{{ route('settings.asset_tags.index') }}" class="settings_button">
                  <x-icon type="asset-tags" class="fa-4x"/>
                  <br><br>
                  <span class="name">Étiquettes d'équipements</span>
                </a>
              </h5>
              <p class="index-block">Personnalisez le format des numéros d'inventaire</p>
            </div>
          </div>
        </div>

        <div class="col-md-4 col-lg-3 col-sm-6 col-xl-1">
          <div class="admin box box-default">
            <div class="box-body text-center">
              <h5>
                <a href="{{ route('settings.labels.index') }}" class="settings_button">
                  <x-icon type="labels" class="fa-4x"/>
                  <br><br>
                  <span class="name">Étiquettes</span>
                  <span class="keywords" aria-hidden="true" style="display:none"> {{ trans('admin/settings/general.keywords.labels') }}</span>
                </a>
              </h5>
              <p class="index-block">Générez et personnalisez les étiquettes pour les équipements, les licences, etc.</p>
            </div>
          </div>
        </div>


        <div class="col-md-4 col-lg-3 col-sm-6 col-xl-1">
          <div class="admin box box-default">
            <div class="box-body text-center">
              <h5>
                <a href="{{ route('settings.ldap.index') }}" class="settings_button">
                  <x-icon type="ldap" class="fa-4x"/>
                  <br><br>
                  <span class="name">LDAP</span>
                </a>
              </h5>
              <p class="index-block">Configuration de l'authentification LDAP/Active Directory</p>
            </div>
          </div>
        </div>

      <div class="col-md-4 col-lg-3 col-sm-6 col-xl-1">
        <div class="admin box box-default">
          <div class="box-body text-center">
            <h5>
              <a href="{{ route('settings.google.index') }}" class="settings_button">
                <x-icon type="google" class="fa-4x"/>
                <br><br>
                <span class="name">Google</span>
              </a>
            </h5>
            <p class="index-block">Configuration de la connexion avec Google</p>
          </div>
        </div>
      </div>

      <div class="col-md-4 col-lg-3 col-sm-6 col-xl-1">
        <div class="admin box box-default">
          <div class="box-body text-center">
            <h5>
              <a href="{{ route('settings.saml.index') }}" class="settings_button">
                <x-icon type="saml" class="fa-4x"/>
                <br><br>
                <span class="name">SAML</span>
              </a>
            </h5>
            <p class="index-block">Configuration de l'authentification SAML</p>
          </div>
        </div>
      </div>

        <div class="col-md-4 col-lg-3 col-sm-6 col-xl-1">
          <div class="admin box box-default">
            <div class="box-body text-center">
              <h5>
                <a href="{{ route('settings.backups.index') }}" class="settings_button">
                  <x-icon type="backups" class="fa-4x"/>
                  <br><br>
                  <span class="name">Sauvegardes</span>
                </a>
              </h5>
              <p class="index-block">Sauvegardez et restaurez votre base de données</p>
            </div>
          </div>
        </div>


      <div class="col-md-4 col-lg-3 col-sm-6 col-xl-1">
        <div class="admin box box-default">
          <div class="box-body text-center">
            <h5>
              <a href="{{ route('settings.logins.index') }}" class="settings_button">
                <x-icon type="logins" class="fa-4x"/>
                <br><br>
                <span class="name">Connexion</span>
              </a>
            </h5>
            <p class="index-block">Historique et paramètres de connexion</p>
          </div>
        </div>
      </div>

        <div class="col-md-4 col-lg-3 col-sm-6 col-xl-1">
          <div class="admin box box-default">
            <div class="box-body text-center">
              <h5>
              <a href="{{ route('settings.oauth.index') }}" class="settings_button">
                <x-icon type="oauth" class="fa-4x"/>
                <br><br>
                <span class="name">OAuth</span>
              </a>
              </h5>
              <p class="index-block">Configuration des fournisseurs OAuth</p>
            </div>
          </div>
        </div>

        @if (config('app.debug')=== true)
          <div class="col-md-4 col-lg-3 col-sm-6 col-xl-1">
            <div class="admin box box-default">
              <div class="box-body text-center">
                <h5>
                  <a href="{{ route('settings.phpinfo.index') }}" class="settings_button">
                    <i class="fab fa-php fa-4x" aria-hidden="true"></i>
                    <br><br>
                    <span class="name">Informations PHP</span>
                    <span class="keywords" aria-hidden="true" style="display:none">{{ trans('admin/settings/general.keywords.php_overview') }}</span>
                  </a>
                </h5>
                <p class="index-block">Affiche les informations de configuration PHP</p>
              </div>
            </div>
          </div>
        @endif


    <div class="col-md-4 col-lg-3 col-sm-6 col-xl-1">
      <div class="admin box box-danger">
        <div class="box-body text-center">
          <h5>
            <a href="{{ route('settings.purge.index') }}" class="link-danger">
              <i class="fas fa-trash fa-4x" aria-hidden="true"></i>
              <br><br>
              <span class="name">Purger</span>
              <span class="keywords" aria-hidden="true" style="display:none">{{ trans('admin/settings/general.keywords.purge') }}</span>
            </a>
          </h5>
          <p class="index-block">Supprime définitivement les enregistrements marqués comme supprimés</p>
        </div>
      </div>
    </div>
  </div>
</div>




<div class="row">
  <div class="col-md-12">
    <div class="box box-default">
      <div class="box-header">
        <h2 class="box-title">Système</h2>
      </div>
      <div class="box-body">
        <div class="col-md-12" style="margin-right:4px;">
        <div class="row row-new-striped" style="line-height: 23px;">

          <!-- row -->
          <div class="row">
            <div class="col-md-2" style="padding-top: 3px; padding-bottom: 3px;">
              <strong>Version de Snipe-IT :</strong>
            </div>
            <div class="col-md-4" style="padding-top: 3px; padding-bottom: 3px;">
              {{ config('version.app_version') }}  build {{ config('version.build_version') }} ({{ config('version.hash_version') }})
            </div>

            <div class="col-md-2" style="padding-top: 3px; padding-bottom: 3px;">
              <strong>Licence :</strong>
            </div>
            <div class="col-md-4" style="padding-top: 3px; padding-bottom: 3px;">
              <a href="https://www.gnu.org/licenses/agpl-3.0.en.html" rel="noopener">AGPL3</a>
           </div>
          </div>
          <!-- / row -->

          <!-- row -->
          <div class="row">
            <div class="col-md-2" style="padding-top: 3px; padding-bottom: 3px;">
              <strong>PHP :</strong>
            </div>
            <div class="col-md-4" style="padding-top: 3px; padding-bottom: 3px;">
              {{ phpversion() }}
            </div>

            <div class="col-md-2" style="padding-top: 3px; padding-bottom: 3px;">
              <strong>Laravel :</strong>
            </div>
            <div class="col-md-4" style="padding-top: 3px; padding-bottom: 3px;">
              {{ $snipeSettings->lar_ver() }}
            </div>
          </div>

          <!-- row -->
          <div class="row">
              <div class="col-md-2" style="padding-top: 3px; padding-bottom: 3px;">
                <strong>Fuseau horaire :</strong>
              </div>
              <div class="col-md-4" style="padding-top: 3px; padding-bottom: 3px;">
                {{ config('app.timezone') }}
              </div>

              <div class="col-md-2" style="padding-top: 3px; padding-bottom: 3px;">
                <strong>Pilote de base de données :</strong>
              </div>
              <div class="col-md-4" style="padding-top: 3px; padding-bottom: 3px;">
                {{ config('database.default') }}
              </div>
          </div>

          <!-- row -->
          <div class="row">
            <div class="col-md-2" style="padding-top: 3px; padding-bottom: 3px;">
              <strong>Expéditeur des e-mails :</strong>
            </div>
            <div class="col-md-4" style="padding-top: 3px; padding-bottom: 3px;">
              {{ config('mail.from.name') }}
              <code>&lt;{{ config('mail.from.address') }}&gt;</code>
            </div>

            <div class="col-md-2" style="padding-top: 3px; padding-bottom: 3px;">
              <strong>Répondre à :</strong>
            </div>
            <div class="col-md-4" style="padding-top: 3px; padding-bottom: 3px;">
              {{ config('mail.reply_to.name') }}
              <code>&lt;{{ config('mail.reply_to.address') }}&gt;</code>
            </div>
          </div>

          <!-- row -->
          <div class="row">
            <div class="col-md-2" style="padding-top: 3px; padding-bottom: 3px;">
              <strong>Stockage des tables :</strong>
            </div>
            <div class="col-md-4" style="padding-top: 3px; padding-bottom: 3px;">
              {{ config('session.bs_table_storage') }}
            </div>
            <div class="col-md-2">
            </div>
            <div class="col-md-4">
            </div>
          </div>
        </div>
        </div>
          </div>
          <!--/ row -->
        </div>
      </div> <!-- /box-body-->
    </div> <!--/box-default-->






  @section('moar_scripts')
<script nonce="{{ csrf_token() }}">



  var options = {
    valueNames: [ 'name', 'keywords', 'summary', 'index-block']
  };

  var settingList = new List('setting-list', options);

  $("#searchclear").click(function(){
    $("#searchinput").val('');
    settingList.search();
  });



</script>
  @endsection

@stop


