<?php
use Carbon\Carbon;
?>
@extends('layouts/default')

{{-- Page title --}}
@section('title')
Détails de la maintenance : {{ $assetMaintenance->title }}
@parent
@stop

{{-- Page content --}}
@section('content')
  <div class="row">
    <div class="col-md-9">

      <div class="box box-default">
        <div class="box-body">
          <div class="row-new-striped">
            <div class="row">

                <div class="col-md-3">
                  Type de maintenance
                </div>
                <div class="col-md-9">
                  {{ $assetMaintenance->asset_maintenance_type }}
                </div>

            </div> <!-- /row -->

            <div class="row">
              <div class="col-md-3">
                Actif
              </div>
              <div class="col-md-9">
                <a href="{{ route('hardware.show', $assetMaintenance->asset_id) }}">
                  {{ $assetMaintenance->asset->present()->fullName }}
                </a>
              </div>
            </div> <!-- /row -->

            @if ($assetMaintenance->asset->model)
              <div class="row">
                <div class="col-md-3">
                  Modèle d'actif
                </div>
                <div class="col-md-9">
                  <a href="{{ route('models.show', $assetMaintenance->asset->model_id) }}">
                    {{ $assetMaintenance->asset->model->name }}
                  </a>
                </div>
              </div> <!-- /row -->
            @endif

            @if ($assetMaintenance->asset->company)
              <div class="row">
                <div class="col-md-3">
                  Société
                </div>
                <div class="col-md-9">
                  <a href="{{ route('companies.show', $assetMaintenance->asset->company_id) }}">
                    {{ $assetMaintenance->asset->company->name }}
                  </a>
                </div>
              </div> <!-- /row -->
            @endif


            @if ($assetMaintenance->supplier)
            <div class="row">
              <div class="col-md-3">
                Fournisseur
              </div>
              <div class="col-md-9">
                <a href="{{ route('suppliers.show', $assetMaintenance->supplier_id) }}">
                  {{ $assetMaintenance->supplier->name }}
                </a>
              </div>
            </div> <!-- /row -->
            @endif

            <div class="row">
              <div class="col-md-3">
                Date de début
              </div>
              <div class="col-md-9">
                {{ Helper::getFormattedDateObject($assetMaintenance->start_date, 'date', false) }}
              </div>
            </div> <!-- /row -->

            <div class="row">
              <div class="col-md-3">
                Date d'achèvement
              </div>
              <div class="col-md-9">
                @if ($assetMaintenance->completion_date)
                  {{ Helper::getFormattedDateObject($assetMaintenance->completion_date, 'date', false) }}
                @else
                  Non terminé
                @endif
              </div>
            </div> <!-- /row -->

            <div class="row">
              <div class="col-md-3">
                Durée de la maintenance
              </div>
              <div class="col-md-9">
                {{ $assetMaintenance->asset_maintenance_time }}
              </div>
            </div> <!-- /row -->

            @if ($assetMaintenance->cost > 0)
            <div class="row">
              <div class="col-md-3">
                Coût
              </div>
              <div class="col-md-9">
                {{ \App\Models\Setting::getSettings()->default_currency .' '. Helper::formatCurrencyOutput($assetMaintenance->cost) }}
              </div>
            </div> <!-- /row -->
            @endif

            <div class="row">
              <div class="col-md-3">
                Sous garantie
              </div>
              <div class="col-md-9">
                {{ $assetMaintenance->is_warranty ? 'Oui' : 'Non' }}
              </div>
            </div> <!-- /row -->

            @if ($assetMaintenance->notes)
            <div class="row">
              <div class="col-md-3">
                Notes
              </div>
              <div class="col-md-9">
                {!! nl2br(Helper::parseEscapedMarkedownInline($assetMaintenance->notes)) !!}
              </div>
            </div> <!-- /row -->
            @endif


          </div><!-- /row-new-striped -->
      </div><!-- /box-body -->
    </div><!-- /box -->

    </div> <!-- col-md-9  end -->
    <div class="col-md-3">

      @if ($assetMaintenance->image!='')
        <div class="col-md-12 text-center" style="padding-bottom: 17px;">
          <img src="{{ Storage::disk('public')->url(app('asset_maintenances_path').e($assetMaintenance->image)) }}" class="img-responsive img-thumbnail" style="width:100%" alt="{{ $assetMaintenance->name }}">
        </div>
      @endif

      <div class="col-md-12">

        <ul class="list-unstyled" style="line-height: 22px; padding-bottom: 20px;">

          @if ($assetMaintenance->notes)
            <li>
              <strong>Notes</strong>:
              {!! nl2br(Helper::parseEscapedMarkedownInline($assetMaintenance->notes)) !!}
            </li>
          @endif

          @if ($assetMaintenance->address!='')
            <li>{{ $assetMaintenance->address }}</li>
          @endif
          @if ($assetMaintenance->address2!='')
            <li>{{ $assetMaintenance->address2 }}</li>
          @endif
          @if (($assetMaintenance->city!='') || ($assetMaintenance->state!='') || ($assetMaintenance->zip!=''))
            <li>{{ $assetMaintenance->city }} {{ $assetMaintenance->state }} {{ $assetMaintenance->zip }}</li>
          @endif
          @if ($assetMaintenance->manager)
            <li>Responsable: {!! $assetMaintenance->manager->present()->nameUrl() !!}</li>
          @endif
          @if ($assetMaintenance->company)
            <li>Société: {!! $assetMaintenance->company->present()->nameUrl() !!}</li>
          @endif
          @if ($assetMaintenance->parent)
            <li>Parent: {!! $assetMaintenance->parent->present()->nameUrl() !!}</li>
          @endif
          @if ($assetMaintenance->ldap_ou)
            <li>OU LDAP: {{ $assetMaintenance->ldap_ou }}</li>
          @endif


          @if ((($assetMaintenance->address!='') && ($assetMaintenance->city!='')) || ($assetMaintenance->state!='') || ($assetMaintenance->country!=''))
            <li>
              <a href="https://maps.google.com/?q={{ urlencode($assetMaintenance->address.','. $assetMaintenance->city.','.$assetMaintenance->state.','.$assetMaintenance->country.','.$assetMaintenance->zip) }}" target="_blank">
                <i class="fa-brands fa-google" aria-hidden="true"></i> Ouvrir dans Google Maps
                <x-icon type="external-link"/>
              </a>
            </li>
            <li>
              <a href="https://maps.apple.com/?q={{ urlencode($assetMaintenance->address.','. $assetMaintenance->city.','.$assetMaintenance->state.','.$assetMaintenance->country.','.$assetMaintenance->zip) }}" target="_blank">
                <i class="fa-brands fa-apple" aria-hidden="true" style="font-size: 18px"></i> Ouvrir dans Apple Plans
                <x-icon type="external-link"/></a>
            </li>
          @endif

        </ul>
      </div>

      @can('update', $assetMaintenance)
        <div class="col-md-12">
          <a href="{{ route('maintenances.edit', [$assetMaintenance->id]) }}" style="width: 100%;" class="btn btn-sm btn-warning btn-social">
            <x-icon type="edit" />
            Mettre à jour
          </a>
        </div>
      @endcan
    </div>

    </div> <!-- row  end -->

@stop
