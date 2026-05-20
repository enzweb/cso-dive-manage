@extends('layouts/default')

{{-- Page title --}}
@section('title')
    Associer un équipement
    @parent
@stop

{{-- Page content --}}
@section('content')

    <style>

        .input-group {
            padding-left: 0px !important;
        }
    </style>

    <div class="row">
        <!-- left column -->
        <div class="col-md-7">
            <div class="box box-default">
                <form class="form-horizontal" method="post" action="" autocomplete="off">
                    <div class="box-header with-border">
                        <h2 class="box-title">Numéro d'inventaire : {{ $asset->asset_tag }}</h2>
                    </div>
                    <div class="box-body">
                        {{csrf_field()}}
                        @if ($asset->company && $asset->company->name)
                            <div class="form-group">
                                <label for="company" class="col-md-3 control-label">
                                    Utilisateur
                                </label>
                                <div class="col-md-8">
                                    <p class="form-control-static" style="padding-top: 7px;">
                                        {{ $asset->company->name }}
                                    </p>
                                </div>
                            </div>
                        @endif

                        <!-- AssetModel name -->
                        <div class="form-group">
                            <label for="model" class="col-md-3 control-label">
                                Modèle
                            </label>
                            <div class="col-md-8">
                                <p class="form-control-static" style="padding-top: 7px;">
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
                            <label for="name" class="col-md-3 control-label">
                                Nom
                            </label>

                            <div class="col-md-8">
                                <input class="form-control" type="text" name="name" id="name"
                                       value="{{ old('name', $asset->name) }}" tabindex="1">
                                {!! $errors->first('name', '<span class="alert-msg" aria-hidden="true"><i class="fas fa-times" aria-hidden="true"></i> :message</span>') !!}
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="form-group {{ $errors->has('status_id') ? 'error' : '' }}">
                            <label for="status_id" class="col-md-3 control-label">
                                Statut
                            </label>
                            <div class="col-md-7 required">
                                <x-input.select
                                    name="status_id"
                                    :options="$statusLabel_list"
                                    :selected="$asset->status_id"
                                    style="width: 100%;"
                                    aria-label="status_id"
                                />
                                {!! $errors->first('status_id', '<span class="alert-msg" aria-hidden="true"><i class="fas fa-times" aria-hidden="true"></i> :message</span>') !!}
                            </div>
                        </div>

                        @include ('partials.forms.checkout-selector', ['user_select' => 'true','asset_select' => 'true', 'location_select' => 'true'])

                        @include ('partials.forms.edit.user-select', ['translated_name' => 'Utilisateur', 'fieldname' => 'assigned_user'])

                        <!-- We have to pass unselect here so that we don't default to the asset that's being checked out. We want that asset to be pre-selected everywhere else. -->
                        @include ('partials.forms.edit.asset-select', ['translated_name' => 'Actif', 'fieldname' => 'assigned_asset', 'unselect' => 'true', 'style' => 'display:none;'])

                        @include ('partials.forms.edit.location-select', ['translated_name' => 'Emplacement', 'fieldname' => 'assigned_location', 'style' => 'display:none;'])



                        <!-- Checkout/Checkin Date -->
                        <div class="form-group {{ $errors->has('checkout_at') ? 'error' : '' }}">
                            <label for="checkout_at" class="col-md-3 control-label">
                                Date d'association
                            </label>
                            <div class="col-md-8">

                                <x-input.datepicker
                                        name="checkout_at"
                                        end_date="0d"
                                        col_size_class="col-md-7"
                                        :value="old('expected_checkin', date('Y-m-d'))"
                                        placeholder="{{ trans('general.select_date') }}"
                                        required="{{ Helper::checkIfRequired($item, 'checkout_at') }}"
                                />
                                {!! $errors->first('checkout_at', '<span class="alert-msg" aria-hidden="true"><i class="fas fa-times" aria-hidden="true"></i> :message</span>') !!}
                            </div>
                        </div>

                        <!-- Expected Checkin Date -->
                        <div class="form-group {{ $errors->has('expected_checkin') ? 'error' : '' }}">
                            <label for="expected_checkin" class="col-md-3 control-label">
                                Date de retour prévue
                            </label>

                            <div class="col-md-8">
                                <x-input.datepicker
                                        name="expected_checkin"
                                        :value="old('expected_checkin', $item->expected_checkin)"
                                        placeholder="{{ trans('general.select_date') }}"
                                        required="{{ Helper::checkIfRequired($item, 'expected_checkin') }}"
                                />
                                {!! $errors->first('expected_checkin', '<span class="alert-msg" aria-hidden="true"><i class="fas fa-times" aria-hidden="true"></i> :message</span>') !!}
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
                                'show_custom_fields_type' => 'checkout'
                        ])



                        @if ($asset->requireAcceptance() || $asset->getEula() || ($snipeSettings->webhook_endpoint!=''))
                            <div class="form-group notification-callout">
                                <div class="col-md-8 col-md-offset-3">
                                    <div class="callout callout-info">

                                        @if ($asset->requireAcceptance())
                                            <x-icon type="email" />
                                            {{ trans('admin/categories/general.required_acceptance') }}
                                            <br>
                                        @endif

                                        @if ($asset->getEula())
                                            <x-icon type="email" />
                                            {{ trans('admin/categories/general.required_eula') }}
                                            <br>
                                        @endif

                                        @if ($snipeSettings->webhook_endpoint!='')
                                            <i class="fab fa-slack" aria-hidden="true"></i>
                                            {{ trans('general.webhook_msg_note') }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif

                    </div> <!--/.box-body-->

                    <x-redirect_submit_options
                            index_route="hardware.index"
                            button_label="Valider l'association"
                            :disabled_select="!$asset->model"
                            :options="[
                                'index' => 'Voir la liste des équipements',
                                'item' => 'Voir la fiche de l\'équipement',
                                'target' => 'Voir la fiche du destinataire',

                               ]"
                    />

                </form>
            </div>
        </div> <!--/.col-md-7-->

        <!-- right column -->
        <div class="col-md-5" id="current_assets_box" style="display:none;">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h2 class="box-title">{{ 'Équipements assignés' }}</h2>
                </div>
                <div class="box-body">
                    <div id="current_assets_content">
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('moar_scripts')
    @include('partials/assets-assigned')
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

            function getStatusSelect() {
                return $('select[name="status_id"]');
            }

            function ensureDefectOption($select) {
                const $el = $select && $select.length ? $select : getStatusSelect();
                if (!$el.length) return;
                if ($el.find('option[data-defect="1"]').length === 0) {
                    $el.append('<option value="defect_trigger" data-defect="1">Signaler un défaut…</option>');
                    try { $el.trigger('change.select2'); } catch (e) {}
                }
            }

            function openDefectModal() {
                $('#createDefectModal').modal ? $('#createDefectModal').modal('show') : $('#createDefectModal').show();
            }

            function bindHandlers() {
                const $statusSelect = getStatusSelect();
                if (!$statusSelect.length) return;
                // Avoid double-binding
                if ($statusSelect.data('defect-bound')) return;
                $statusSelect.data('defect-bound', true);

                let prevVal = $statusSelect.val();
                $statusSelect.on('focus.defect', function(){ prevVal = $(this).val(); ensureDefectOption($statusSelect); });
                $statusSelect.on('select2:open.defect', function(){ ensureDefectOption($statusSelect); });
                $statusSelect.on('change.defect', function(){
                    const $opt = $(this).find(':selected');
                    if ($opt.data('defect') === 1) {
                        $(this).val(prevVal).trigger('change');
                        openDefectModal();
                    }
                });
            }

            // Initial attempts
            ensureDefectOption();
            bindHandlers();
            setTimeout(function(){ ensureDefectOption(); bindHandlers(); }, 300);

            // Re-ensure after any ajax activity
            $(document).on('ajaxComplete', function(){ ensureDefectOption(); bindHandlers(); });

            // Observe DOM changes around the select's container
            const observer = new MutationObserver(function(){ ensureDefectOption(); bindHandlers(); });
            observer.observe(document.body, { childList: true, subtree: true });

            // Callback globale utilisée par le modal pour éviter le reload par défaut
            window.defectCreatedCallback = function(){
                const $statusSelect = getStatusSelect();
                if (!$statusSelect.length) return;
                // chercher option par texte
                const $opt = $statusSelect.find('option').filter(function(){
                    return ($(this).text()||'').toLowerCase().indexOf('en attente') !== -1;
                }).first();
                if ($opt.length) {
                    $statusSelect.val($opt.val());
                    try { $statusSelect.trigger('change.select2'); } catch(e) {}
                    $statusSelect.trigger('change');
                }
                // Fermer la modale locale puis tenter de fermer un éventuel parent modal
                try { $('#createDefectModal').modal('hide'); } catch(e) {}
                try { if (window.parent && window.parent.$) { window.parent.$('.modal.in, .modal.show').modal('hide'); } } catch(e) {}
                // Rediriger la fenêtre top (utile si la page est chargée dans un modal/iframe)
                setTimeout(function(){
                    try { window.top.location.href = "{{ route('hardware.show', $asset->id) }}"; }
                    catch(e) { window.location.href = "{{ route('hardware.show', $asset->id) }}"; }
                }, 100);
            };

        })();
        </script>
    @endif
@stop
