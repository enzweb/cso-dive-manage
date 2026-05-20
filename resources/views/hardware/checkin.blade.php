@extends('layouts/default')

{{-- Page title --}}
@section('title')
    Enregistrer un retour d'équipement
    @parent
@stop
@section('moar_scripts')
@php
    $user = auth()->user();
    $hasDefectCreate = $user && method_exists($user, 'hasAccess') ? (bool) $user->hasAccess('defects.create') : false;
    $canAnyAssetAction = $user && (
        $user->can('update', $asset) ||
        $user->can('checkin', $asset) ||
        $user->can('checkout', $asset) ||
        $user->can('audit', $asset)
    );
@endphp
@if ($hasDefectCreate || $canAnyAssetAction)
@include ('modals.add-defect', ['id' => $asset->id])
<script>
    (function() {
        const assetId = {{ (int) $asset->id }};
        const $statusSelect = $('#modal-statuslabel_types');

        function ensureDefectOption() {
            if ($statusSelect.find('option[data-defect="1"]').length === 0) {
                $statusSelect.append('<option value="defect_trigger" data-defect="1">Signaler un défaut…</option>');
                // Si Select2 est utilisé, forcer le rafraîchissement de l'UI
                try { $statusSelect.trigger('change.select2'); } catch(e) {}
            }
        }

        function openDefectModal() {
            $('#createDefectModal').modal ? $('#createDefectModal').modal('show') : $('#createDefectModal').show();
        }

        let prevVal = $statusSelect.val();
        $statusSelect.on('focus', function(){ prevVal = $(this).val(); });
        $statusSelect.on('change', function(){
            const $opt = $(this).find(':selected');
            if ($opt.data('defect') === 1) {
                $(this).val(prevVal).trigger('change');
                openDefectModal();
            }
        });

        ensureDefectOption();

        // Callback globale (préférée) utilisée par le modal pour éviter le reload par défaut
        window.defectCreatedCallback = function(){
            if (!$statusSelect.length) return;
            const $opt = $statusSelect.find('option').filter(function(){
                return ($(this).text()||'').toLowerCase().indexOf('en attente') !== -1;
            }).first();
            if ($opt.length) {
                $statusSelect.val($opt.val());
                try { $statusSelect.trigger('change.select2'); } catch(e) {}
                $statusSelect.trigger('change');
            }
            // Fermer la modale et soumettre le formulaire de check-in pour que l'actif soit bien 'rentré'
            try { $('#createDefectModal').modal('hide'); } catch(e) {}
            try { if (window.parent && window.parent.$) { window.parent.$('.modal.in, .modal.show').modal('hide'); } } catch(e) {}

            // Soumettre le formulaire de check-in (le plus proche du select de statut)
            const $form = $statusSelect.closest('form');
            if ($form.length) {
                // Empêcher double-soumission éventuelle
                if (!$form.data('submitting')) {
                    $form.data('submitting', true);
                    // Optionnel: désactiver le bouton de soumission s'il existe
                    try { $form.find('button[type="submit"], input[type="submit"]').prop('disabled', true); } catch(e) {}
                    $form.trigger('submit');
                }
            }
        };
        
        // Fallback si la callback n'est pas appelée: écouter l'événement
        window.addEventListener('defect:created', function(){
            if (typeof window.defectCreatedCallback === 'function') { window.defectCreatedCallback(); }
        });

    })();
</script>
@endif
@stop

{{-- Page content --}}
@section('content')
    <style>

        .input-group {
            padding-left: 0px !important;
        }
    </style>


    <div class="row"><!-- .row -->
        <!-- left column -->
        <div class="col-md-7 col-sm-11 col-xs-12 col-md-offset-2">
            <div class="box box-default"><!-- .box-default -->
                <div class="box-header with-border"><!-- .box-header -->
                    <h2 class="box-title">
                        Numéro d'inventaire :
                        {{ $asset->asset_tag }}
                    </h2>
                </div><!-- /.box-header -->

                <div class="box-body"><!-- .box-body -->
                    <div class="col-md-12"><!-- .col-md-12 -->

                        @if ($backto == 'user')
                            <form class="form-horizontal" method="post"
                                  action="{{ route('hardware.checkin.store', array('assetId'=> $asset->id, 'backto'=>'user')) }}"
                                  autocomplete="off">
                                @else
                                    <form class="form-horizontal" method="post"
                                          action="{{ route('hardware.checkin.store', array('assetId'=> $asset->id)) }}"
                                          autocomplete="off">
                                        @endif
                                        {{csrf_field()}}

                                        <!-- AssetModel name -->
                                        <div class="form-group">
                                            <label for="model" class="col-sm-3 control-label">
                                                Modèle
                                            </label>
                                            <div class="col-md-8">

                                                <p class="form-control-static">
                                                    @if (($asset->model) && ($asset->model->name))
                                                        {{ $asset->model->name }}
                                                    @else
                                                        <span class="text-danger text-bold">
                                                          <x-icon type="warning" />
                                                          Modèle invalide
                                                        </span>
                                                        Ce matériel a un modèle invalide. Veuillez le corriger.
                                                        <a href="{{ route('hardware.edit', $asset->id) }}">
                                                            <strong>Modifier</strong>
                                                        </a>
                                                    @endif
                                                </p>

                                            </div>
                                        </div>

                                        <!-- Asset Name -->
                                        <div class="form-group {{ $errors->has('name') ? 'error' : '' }}">
                                            <label for="name" class="col-sm-3 control-label">
                                                Nom
                                            </label>
                                            <div class="col-md-8">
                                                <input class="form-control" type="text" name="name" aria-label="name"
                                                       id="name" value="{{ old('name', $asset->name) }}"/>
                                                {!! $errors->first('name', '<span class="alert-msg" aria-hidden="true"><i class="fas fa-times" aria-hidden="true"></i> :message</span>') !!}
                                            </div>
                                        </div>

                                        <!-- Status -->
                                        <div class="form-group {{ $errors->has('status_id') ? 'error' : '' }}">
                                            <label for="status_id" class="col-sm-3 control-label">
                                                Statut
                                            </label>
                                            <div class="col-md-8 required">
                                                <x-input.select
                                                    name="status_id"
                                                    id="modal-statuslabel_types"
                                                    :options="$statusLabel_list"
                                                    style="width: 100%"
                                                    aria-label="status_id"
                                                />
                                                {!! $errors->first('status_id', '<span class="alert-msg" aria-hidden="true"><i class="fas fa-times" aria-hidden="true"></i> :message</span>') !!}
                                            </div>
                                        </div>

                                        <x-input.location-select
                                            label="Emplacement"
                                            name="location_id"
                                            :help_text="($asset->defaultLoc) ? 'L\'emplacement par défaut est ' . $asset->defaultLoc->name . '. Voulez-vous utiliser un emplacement différent ?' : null"
                                            :selected="old('location_id')"
                                        />

                                        <!-- Update actual location  -->
                                        <div class="form-group">
                                            <div class="col-md-9 col-md-offset-3">
                                                <label class="form-control">
                                                    <input name="update_default_location" type="radio" value="1" checked="checked" aria-label="update_default_location" />
                                                    Mettre à jour l'emplacement par défaut de l'équipement
                                                </label>
                                                <label class="form-control">
                                                    <input name="update_default_location" type="radio" value="0" aria-label="update_default_location" />
                                                    Mettre à jour uniquement l'emplacement actuel
                                                </label>
                                            </div>
                                        </div> <!--/form-group-->

                                        <!-- Checkout/Checkin Date -->
                                        <div class="form-group{{ $errors->has('checkin_at') ? ' has-error' : '' }}">
                                            <label for="checkin_at" class="col-sm-3 col-xs-12 col-sm-12 control-label">
                                                Date de retour
                                            </label>

                                            <div class="col-md-8 col-xs-12 col-sm-12">
                                                <div class="input-group col-xl-5 col-lg-5 col-md-7 col-sm-9 col-xs-12 required">
                                                    <div class="input-group date" data-provide="datepicker"
                                                         data-date-format="yyyy-mm-dd" data-autoclose="true">
                                                        <input type="text" class="form-control"
                                                               placeholder="Sélectionner une date"
                                                               name="checkin_at" id="checkin_at"
                                                               value="{{ old('checkin_at', date('Y-m-d')) }}">
                                                        <span class="input-group-addon">
                                                            <x-icon type="calendar" />
                                                        </span>
                                                    </div>
                                                    {!! $errors->first('checkin_at', '<span class="alert-msg" aria-hidden="true"><i class="fas fa-times" aria-hidden="true"></i> :message</span>') !!}
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Note -->
                                        <div class="form-group {{ $errors->has('note') ? 'error' : '' }}">
                                            <label for="note" class="col-md-3 control-label">
                                                Notes
                                            </label>
                                            <div class="col-md-8">
                                                <textarea class="col-md-6 form-control" id="note" @required($snipeSettings->require_checkinout_notes)
                                                name="note">{{ old('note', $asset->note) }}</textarea>
                                                {!! $errors->first('note', '<span class="alert-msg" aria-hidden="true"><i class="fas fa-times" aria-hidden="true"></i> :message</span>') !!}
                                            </div>
                                        </div>


                                        <!-- Custom fields -->
                                        @include("models/custom_fields_form", [
                                                'model' => $asset->model,
                                                'show_custom_fields_type' => 'checkin'
                                        ])


                    </div> <!--/.box-body-->
                </div> <!--/.box-body-->

                <x-redirect_submit_options
                        index_route="hardware.index"
                        button_label="Enregistrer le retour"
                        :disabled_select="!$asset->model"
                        :options="[
                                'index' => 'Retourner à la liste des équipements',
                                'item' => 'Voir les détails de cet équipement',
                                'target' => $target_option,
                               ]"
                />
                </form>

            </div>
        </div>
    </div>

@stop
